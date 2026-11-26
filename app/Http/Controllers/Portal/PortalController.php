<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\ApplicantDocument;
use App\Models\BankAccount;
use App\Models\DocumentType;
use App\Models\Major;
use App\Models\Payment;
use App\Models\PpdbQuota;
use App\Models\PpdbTrack;
use App\Services\PaymentService;
use App\Services\PpdbService;
use App\Support\Opt;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Portal calon peserta didik: formulir, dokumen, pembayaran, cetak bukti, dan hasil seleksi. */
class PortalController extends Controller
{
    public function __construct(private PpdbService $ppdb, private PaymentService $payments) {}

    private function me(Request $request): Applicant
    {
        return Applicant::with(['track', 'major', 'major2', 'batch', 'year', 'student'])->where('user_id', $request->user()->id)->firstOrFail();
    }

    public function home(Request $request)
    {
        $a = $this->me($request);
        $docs = $this->ppdb->documentStatus($a);
        $reg = $a->payments()->with('type')->get();

        // langkah-langkah progres
        $public = $a->publicStatus();
        $steps = [
            ['Isi Formulir', $a->completeness() >= 100 || $a->status !== 'draft', 'file-pen-line'],
            ['Unggah Dokumen', $docs['missing']->isEmpty(), 'upload'],
            ['Kirim Pendaftaran', ! in_array($a->status, ['draft']), 'send'],
            ['Pembayaran', $this->payments->isApplicantPaid($a, 'registration') && $a->status !== 'draft', 'wallet'],
            ['Verifikasi Panitia', in_array($public, ['verified', 'accepted', 'waitlist', 'declined', 'enrolled']), 'clipboard-check'],
            ['Pengumuman', in_array($public, ['accepted', 'waitlist', 'declined', 'enrolled']), 'megaphone'],
            ['Daftar Ulang', $a->status === 'enrolled', 'graduation-cap'],
        ];

        return view('portal.home', [
            'a' => $a, 'docs' => $docs, 'payments' => $reg, 'steps' => $steps, 'public' => $public,
            'history' => $a->histories()->limit(8)->get(), 'missingFields' => $this->ppdb->missingFields($a),
            'reregInvoice' => $a->payments()->whereHas('type', fn ($q) => $q->where('kind', 'reregistration'))->first(),
        ]);
    }

    // ------------------------------------------------------------------ formulir

    public function form(Request $request)
    {
        $a = $this->me($request);
        $tracks = PpdbTrack::where('is_active', true)->orderBy('sort_order')->get();
        $quota = PpdbQuota::where('academic_year_id', $a->academic_year_id)->get();
        $taken = Applicant::where('academic_year_id', $a->academic_year_id)->whereIn('status', Applicant::SEAT_STATUSES)->selectRaw('major_id, track_id, count(*) c')->groupBy('major_id', 'track_id')->get();
        $seats = [];
        foreach ($quota as $q) {
            $seats[$q->track_id][$q->major_id] = max(0, $q->quota - (int) ($taken->first(fn ($t) => $t->major_id == $q->major_id && $t->track_id == $q->track_id)->c ?? 0));
        }

        return view('portal.form', [
            'a' => $a, 'tracks' => $tracks, 'majors' => Major::where('is_active', true)->orderBy('name')->get(), 'seats' => $seats,
            'religions' => Opt::religions(), 'editable' => $a->isEditable(), 'incomes' => Opt::same(Applicant::INCOMES), 'levels' => Applicant::LEVELS,
        ]);
    }

    public function save(Request $request)
    {
        $a = $this->me($request);
        abort_unless($a->isEditable(), 403, 'Formulir sudah dikirim dan tidak dapat diubah.');

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'nisn' => ['nullable', 'digits_between:8,12'], 'nik' => ['nullable', 'digits:16'],
            'gender' => ['nullable', 'in:L,P'], 'birth_place' => ['nullable', 'string', 'max:80'], 'birth_date' => ['nullable', 'date', 'before:today'],
            'religion' => ['nullable', Rule::in(Opt::religions())],
            'address' => ['nullable', 'string', 'max:300'], 'village' => ['nullable', 'string', 'max:80'], 'district' => ['nullable', 'string', 'max:80'],
            'city' => ['nullable', 'string', 'max:80'], 'postal_code' => ['nullable', 'string', 'max:10'], 'distance_km' => ['nullable', 'numeric', 'min:0', 'max:999'],
            'phone' => ['nullable', 'string', 'max:30'],
            'school_origin' => ['nullable', 'string', 'max:150'], 'school_npsn' => ['nullable', 'string', 'max:20'],
            'school_grad_year' => ['nullable', 'integer', 'min:2000', 'max:'.(date('Y') + 1)], 'avg_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'achievement_title' => ['nullable', 'string', 'max:150'], 'achievement_level' => ['nullable', Rule::in(array_keys(Applicant::LEVELS))],
            'father_name' => ['nullable', 'string', 'max:120'], 'father_job' => ['nullable', 'string', 'max:80'],
            'mother_name' => ['nullable', 'string', 'max:120'], 'mother_job' => ['nullable', 'string', 'max:80'],
            'guardian_name' => ['nullable', 'string', 'max:120'], 'parent_phone' => ['nullable', 'string', 'max:30'], 'parent_income' => ['nullable', Rule::in(Applicant::INCOMES)],
            'track_id' => ['nullable', 'exists:ppdb_tracks,id'], 'major_id' => ['nullable', 'exists:majors,id'], 'major2_id' => ['nullable', 'different:major_id', 'exists:majors,id'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [], [
            'full_name' => 'nama lengkap', 'nisn' => 'NISN', 'nik' => 'NIK', 'birth_date' => 'tanggal lahir', 'avg_score' => 'nilai rata-rata', 'major2_id' => 'pilihan jurusan kedua',
            'school_grad_year' => 'tahun lulus', 'parent_phone' => 'HP orang tua', 'distance_km' => 'jarak',
        ]);

        unset($data['photo']);
        if ($request->hasFile('photo')) {
            delete_upload($a->photo);
            $data['photo'] = upload_image($request->file('photo'), 'applicants');
        }
        $data['achievement_level'] = $data['achievement_level'] ?? 'none';
        $a->fill($data);
        $a->final_score = $a->computeScore();
        $a->save();
        if ($request->user()->name !== $a->full_name) {
            $request->user()->update(['name' => $a->full_name]);
        }

        return back()->with('success', 'Formulir disimpan sebagai draft.');
    }

    public function submit(Request $request)
    {
        $a = $this->ppdb->submit($this->me($request));

        return redirect()->route('portal.home')->with('success', "Pendaftaran berhasil dikirim. Nomor pendaftaran Anda: {$a->registration_no}.");
    }

    public function withdraw(Request $request)
    {
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:300']]);
        $this->ppdb->withdraw($this->me($request), $data['reason'] ?? null);

        return redirect()->route('portal.home')->with('success', 'Pendaftaran Anda telah diundurkan.');
    }

    // ------------------------------------------------------------------ dokumen

    public function documents(Request $request)
    {
        $a = $this->me($request);

        return view('portal.documents', ['a' => $a, 'docs' => $this->ppdb->documentStatus($a), 'editable' => $a->isEditable()]);
    }

    public function uploadDocument(Request $request, int $type)
    {
        $a = $this->me($request);
        abort_unless($a->isEditable(), 403, 'Dokumen tidak dapat diubah setelah pendaftaran dikirim.');
        $dt = DocumentType::forTrack($a->track_id)->findOrFail($type);
        $request->validate(['file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072']], [
            'file.required' => 'Pilih berkas terlebih dahulu.', 'file.mimes' => 'Format berkas harus JPG, PNG, atau PDF.', 'file.max' => 'Ukuran berkas maksimal 3 MB.',
        ]);

        $existing = ApplicantDocument::where(['applicant_id' => $a->id, 'document_type_id' => $dt->id])->first();
        [$path, $orig] = store_private($request->file('file'), 'applicants/'.$a->id);
        if ($existing) {
            delete_private($existing->file);
            $existing->update(['file' => $path, 'original_name' => $orig, 'status' => 'pending', 'note' => null]);
        } else {
            ApplicantDocument::create(['applicant_id' => $a->id, 'document_type_id' => $dt->id, 'file' => $path, 'original_name' => $orig]);
        }
        $this->ppdb->log($a, null, "Dokumen diunggah: {$dt->name}", null, $request->user());

        return back()->with('success', "{$dt->name} berhasil diunggah.");
    }

    public function deleteDocument(Request $request, int $doc)
    {
        $a = $this->me($request);
        abort_unless($a->isEditable(), 403);
        $d = ApplicantDocument::where('applicant_id', $a->id)->findOrFail($doc);
        delete_private($d->file);
        $d->delete();

        return back()->with('success', 'Dokumen dihapus.');
    }

    public function viewDocument(Request $request, int $doc)
    {
        $d = ApplicantDocument::where('applicant_id', $this->me($request)->id)->findOrFail($doc);
        $path = private_path($d->file);
        abort_unless($path, 404);

        return response()->file($path);
    }

    // ------------------------------------------------------------------ pembayaran

    public function payments(Request $request)
    {
        $a = $this->me($request);

        return view('portal.payments', [
            'a' => $a, 'payments' => $a->payments()->with(['type', 'bank'])->latest('id')->get(),
            'banks' => BankAccount::where('is_active', true)->get(),
        ]);
    }

    public function proof(Request $request, int $payment)
    {
        $a = $this->me($request);
        $p = Payment::where('applicant_id', $a->id)->findOrFail($payment);
        $data = $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
            'bank_account_id' => ['required', 'exists:bank_accounts,id'],
            'sender_name' => ['required', 'string', 'max:120'],
            'paid_at' => ['required', 'date', 'before_or_equal:today'],
        ], [], ['proof' => 'bukti transfer', 'bank_account_id' => 'rekening tujuan', 'sender_name' => 'nama pengirim', 'paid_at' => 'tanggal transfer']);
        $this->payments->submitProof($p, $request->file('proof'), $data + ['method' => 'transfer']);

        return back()->with('success', 'Bukti transfer terkirim. Bendahara akan memverifikasi pembayaran Anda.');
    }

    public function receipt(Request $request, int $payment)
    {
        $p = Payment::with(['type', 'applicant', 'bank', 'verifier'])->where('applicant_id', $this->me($request)->id)->findOrFail($payment);
        abort_unless($p->status === 'paid', 404);

        return view('payments.receipt', ['p' => $p]);
    }

    public function proofFile(Request $request, int $payment)
    {
        $p = Payment::where('applicant_id', $this->me($request)->id)->findOrFail($payment);
        $path = private_path($p->proof);
        abort_unless($path, 404);

        return response()->file($path);
    }

    // ------------------------------------------------------------------ cetak

    public function printIndex(Request $request)
    {
        return view('portal.print', ['a' => $this->me($request)]);
    }

    public function printForm(Request $request)
    {
        $a = $this->me($request);
        abort_if($a->status === 'draft', 403, 'Kirim pendaftaran terlebih dahulu untuk mencetak bukti.');

        return view('ppdb.print-form', ['a' => $a->load('documents.type')]);
    }

    public function printCard(Request $request)
    {
        $a = $this->me($request);
        abort_if($a->status === 'draft', 403, 'Kirim pendaftaran terlebih dahulu untuk mencetak kartu.');

        return view('portal.card', ['a' => $a]);
    }

    public function printLetter(Request $request)
    {
        $a = $this->me($request);
        abort_unless(in_array($a->status, ['accepted', 'enrolled'], true) && $a->batch?->is_announced, 403, 'Surat penerimaan hanya untuk pendaftar yang diterima.');

        return view('portal.letter', ['a' => $a]);
    }
}
