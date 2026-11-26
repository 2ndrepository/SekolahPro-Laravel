<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Applicant;
use App\Models\Major;
use App\Models\PpdbQuota;
use App\Models\PpdbTrack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Manajemen kuota penerimaan: matriks jurusan x jalur per tahun ajaran. */
class QuotaController extends Controller
{
    public function index(Request $request)
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $year = $years->firstWhere('id', (int) $request->query('year')) ?? AcademicYear::forPpdb() ?? $years->first();

        $majors = Major::where('is_active', true)->orderBy('name')->get();
        $tracks = PpdbTrack::where('is_active', true)->orderBy('sort_order')->get();

        $quotas = $year ? PpdbQuota::where('academic_year_id', $year->id)->get()->keyBy(fn ($q) => $q->major_id.'-'.$q->track_id) : collect();
        $taken = $year ? Applicant::where('academic_year_id', $year->id)->whereIn('status', Applicant::SEAT_STATUSES)
            ->selectRaw('major_id, track_id, count(*) as c')->groupBy('major_id', 'track_id')->get()->keyBy(fn ($r) => $r->major_id.'-'.$r->track_id) : collect();
        $candidates = $year ? Applicant::where('academic_year_id', $year->id)->whereIn('status', ['verified', 'accepted', 'waitlist', 'enrolled'])
            ->selectRaw('major_id, track_id, count(*) as c')->groupBy('major_id', 'track_id')->get()->keyBy(fn ($r) => $r->major_id.'-'.$r->track_id) : collect();

        return view('ppdb.quotas', [
            'years' => $years, 'year' => $year, 'majors' => $majors, 'tracks' => $tracks,
            'quotas' => $quotas, 'taken' => $taken, 'candidates' => $candidates,
            'canManage' => auth()->user()->can('ppdb.settings'),
        ]);
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'quota' => ['required', 'array'],
            'quota.*' => ['array'],
            'quota.*.*' => ['nullable', 'integer', 'min:0', 'max:5000'],
        ], [], ['quota.*.*' => 'kuota']);

        $changed = DB::transaction(function () use ($data) {
            $n = 0;
            foreach ($data['quota'] as $majorId => $row) {
                foreach ($row as $trackId => $value) {
                    $value = (int) $value;
                    $q = PpdbQuota::where(['academic_year_id' => $data['academic_year_id'], 'major_id' => $majorId, 'track_id' => $trackId])->lockForUpdate()->first();
                    // Kuota tidak boleh lebih kecil dari kursi yang sudah terisi
                    if ($q && $value < $q->taken()) {
                        $major = Major::find($majorId)?->name;
                        $track = PpdbTrack::find($trackId)?->name;
                        throw ValidationException::withMessages(['quota' => "Kuota {$major} / {$track} tidak boleh di bawah jumlah yang sudah diterima ({$q->taken()})."]);
                    }
                    if (! $q && $value === 0) {
                        continue;
                    }
                    if ($q) {
                        if ($q->quota !== $value) {
                            $q->update(['quota' => $value]);
                            $n++;
                        }
                    } else {
                        PpdbQuota::create(['academic_year_id' => $data['academic_year_id'], 'major_id' => $majorId, 'track_id' => $trackId, 'quota' => $value]);
                        $n++;
                    }
                }
            }

            return $n;
        });

        activity('ppdb', "Memperbarui kuota penerimaan ({$changed} perubahan)");

        return back()->with('success', 'Kuota penerimaan berhasil disimpan.');
    }
}
