<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\DocumentType;
use App\Models\Major;
use App\Models\PpdbBatch;
use App\Models\PpdbQuota;
use App\Models\PpdbTrack;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

/** Halaman publik PPDB: informasi, pembuatan akun pendaftar, dan cek hasil seleksi. */
class PpdbPublicController extends Controller
{
    public function info()
    {
        $batches = PpdbBatch::with('year')->where('is_active', true)->orderBy('start_date')->get();
        $open = $batches->first(fn ($b) => $b->isOpen());
        $year = $open?->year ?? $batches->first()?->year;

        $quotas = $year ? PpdbQuota::with(['major', 'track'])->where('academic_year_id', $year->id)->get() : collect();
        $taken = $year ? Applicant::where('academic_year_id', $year->id)->whereIn('status', Applicant::SEAT_STATUSES)->selectRaw('major_id, track_id, count(*) c')->groupBy('major_id', 'track_id')->get() : collect();
        $byMajor = Major::where('is_active', true)->orderBy('name')->get()->map(function ($m) use ($quotas, $taken) {
            $q = $quotas->where('major_id', $m->id)->sum('quota');
            $t = $taken->where('major_id', $m->id)->sum('c');

            return ['major' => $m, 'quota' => $q, 'left' => max(0, $q - $t)];
        });

        return view('site.ppdb-info', [
            'batches' => $batches, 'open' => $open, 'year' => $year, 'tracks' => PpdbTrack::where('is_active', true)->orderBy('sort_order')->get(),
            'documents' => DocumentType::where('is_active', true)->with('track')->orderBy('sort_order')->get(), 'byMajor' => $byMajor,
            'banks' => \App\Models\BankAccount::where('is_active', true)->get(),
        ]);
    }

    public function registerForm()
    {
        $open = PpdbBatch::openBatch();

        return view('site.ppdb-register', ['open' => $open, 'next' => PpdbBatch::where('is_active', true)->where('start_date', '>', today())->orderBy('start_date')->first()]);
    }

    public function register(Request $request)
    {
        $batch = PpdbBatch::openBatch();
        if (! $batch) {
            throw new \DomainException('Pendaftaran PPDB sedang tidak dibuka.');
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'password' => ['required', 'confirmed', Password::min(6)],
            'agree' => ['accepted'],
        ], ['agree.accepted' => 'Anda harus menyetujui pernyataan kebenaran data.', 'phone.regex' => 'Format nomor HP tidak valid.'], ['name' => 'nama lengkap', 'phone' => 'nomor HP', 'password' => 'kata sandi']);

        $user = DB::transaction(function () use ($data, $batch) {
            $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'], 'role' => 'pendaftar', 'password' => $data['password'], 'is_active' => true]);
            Applicant::create([
                'user_id' => $user->id, 'academic_year_id' => $batch->academic_year_id, 'batch_id' => $batch->id, 'status' => 'draft',
                'full_name' => $data['name'], 'phone' => $data['phone'], 'email' => $data['email'], 'achievement_level' => 'none',
            ]);

            return $user;
        });
        Auth::login($user);
        $request->session()->regenerate();
        notify($user, 'Selamat datang di PPDB '.setting('school_name'), 'Lengkapi formulir dan unggah dokumen persyaratan untuk mengirim pendaftaran.', route('portal.form'), 'party-popper', 'emerald');

        return redirect()->route('portal.home')->with('success', 'Akun berhasil dibuat. Silakan lengkapi formulir pendaftaran.');
    }

    public function resultForm()
    {
        return view('site.ppdb-result', ['result' => null]);
    }

    public function resultCheck(Request $request)
    {
        $data = $request->validate([
            'registration_no' => ['required', 'string', 'max:30'],
            'birth_date' => ['required', 'date'],
        ], [], ['registration_no' => 'nomor pendaftaran', 'birth_date' => 'tanggal lahir']);

        $a = Applicant::with(['track', 'major', 'batch'])->where('registration_no', strtoupper(trim($data['registration_no'])))->whereDate('birth_date', $data['birth_date'])->first();
        if (! $a) {
            return back()->withInput()->withErrors(['registration_no' => 'Nomor pendaftaran dan tanggal lahir tidak cocok. Periksa kembali.']);
        }

        return view('site.ppdb-result', ['result' => $a, 'announced' => (bool) $a->batch?->is_announced]);
    }
}
