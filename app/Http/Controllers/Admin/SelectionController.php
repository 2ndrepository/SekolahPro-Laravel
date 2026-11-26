<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Applicant;
use App\Models\PpdbBatch;
use App\Services\PpdbService;
use Illuminate\Http\Request;

/** Seleksi berbasis kuota, penetapan, dan pengumuman hasil PPDB. */
class SelectionController extends Controller
{
    public function __construct(private PpdbService $ppdb) {}

    private function year(Request $request): ?AcademicYear
    {
        $id = $request->input('year', $request->query('year'));

        return ($id ? AcademicYear::find($id) : null) ?? AcademicYear::forPpdb();
    }

    public function index(Request $request)
    {
        $year = $this->year($request);
        $plan = null;
        if ($year && $request->boolean('preview')) {
            $plan = $this->ppdb->plan($year);
        }

        $statusCounts = $year ? Applicant::where('academic_year_id', $year->id)->selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status') : collect();
        $ranking = $year ? Applicant::with(['major', 'track'])->where('academic_year_id', $year->id)
            ->whereIn('status', ['verified', 'accepted', 'waitlist', 'declined', 'enrolled'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('major_id'), fn ($q) => $q->where('major_id', $request->query('major_id')))
            ->when($request->filled('track_id'), fn ($q) => $q->where('track_id', $request->query('track_id')))
            ->orderByRaw('final_score IS NULL')->orderByDesc('final_score')->orderBy('id')->paginate(20)->withQueryString() : null;

        return view('ppdb.selection', [
            'year' => $year, 'years' => AcademicYear::orderByDesc('start_date')->get(), 'plan' => $plan, 'statusCounts' => $statusCounts, 'ranking' => $ranking,
            'batches' => $year ? PpdbBatch::where('academic_year_id', $year->id)->withCount('applicants')->orderBy('start_date')->get() : collect(),
            'majors' => \App\Models\Major::orderBy('name')->pluck('name', 'id'), 'tracks' => \App\Models\PpdbTrack::orderBy('sort_order')->pluck('name', 'id'),
            'canAnnounce' => auth()->user()->can('ppdb.announce'),
        ]);
    }

    public function run(Request $request)
    {
        $year = $this->year($request) ?? abort(404);
        $result = $this->ppdb->runSelection($year, $request->user());

        return redirect()->route('selection.index', ['year' => $year->id])
            ->with('success', "Seleksi selesai: {$result['accepted']} diterima, {$result['waitlist']} cadangan, {$result['declined']} tidak diterima.");
    }

    public function reset(Request $request)
    {
        $year = $this->year($request) ?? abort(404);
        $n = $this->ppdb->resetSelection($year, $request->user());

        return redirect()->route('selection.index', ['year' => $year->id])->with('success', "{$n} hasil seleksi dikembalikan ke status Terverifikasi.");
    }

    public function announce(Request $request, int $batch)
    {
        $publish = $request->boolean('publish');
        $n = $this->ppdb->announce(PpdbBatch::findOrFail($batch), $publish, $request->user());

        return back()->with('success', $publish ? "Hasil seleksi diumumkan. {$n} pendaftar diberi notifikasi." : 'Pengumuman dibatalkan.');
    }
}
