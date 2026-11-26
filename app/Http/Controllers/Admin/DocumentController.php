<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\IssuedDocument;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Cetak dokumen resmi (surat keterangan bernomor otomatis & kartu pelajar) + register dokumen terbit. */
class DocumentController extends Controller
{
    public const TYPES = [
        'active' => ['Surat Keterangan Siswa Aktif', 'student', 'KET', 'file-text'],
        'graduate' => ['Surat Keterangan Lulus', 'student', 'SKL', 'award'],
        'teacher' => ['Surat Keterangan Mengajar', 'teacher', 'SKM', 'briefcase-business'],
        'summon' => ['Surat Panggilan Orang Tua', 'student', 'PGL', 'mail'],
    ];

    private function roman(int $m): string
    {
        return ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][$m];
    }

    public function index(Request $request)
    {
        $items = IssuedDocument::with(['student', 'teacher', 'issuer'])->latest('id')->paginate(12)->withQueryString();

        return view('documents.index', [
            'types' => self::TYPES, 'items' => $items,
            'students' => Student::whereIn('status', ['active', 'graduated'])->orderBy('name')->limit(2000)->get(['id', 'name', 'nis', 'status']),
            'teachers' => Teacher::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'classrooms' => Classroom::where('is_active', true)->orderByDesc('academic_year_id')->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function issue(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:'.implode(',', array_keys(self::TYPES))],
            'student_id' => ['required_if:type,active,graduate,summon', 'nullable', 'exists:students,id'],
            'teacher_id' => ['required_if:type,teacher', 'nullable', 'exists:teachers,id'],
            'issued_at' => ['required', 'date'],
            'purpose' => ['nullable', 'string', 'max:200'],
        ], [], ['student_id' => 'siswa', 'teacher_id' => 'guru', 'issued_at' => 'tanggal surat']);
        [$label, , $code] = self::TYPES[$data['type']];

        if ($data['type'] === 'graduate') {
            abort_unless(Student::findOrFail($data['student_id'])->status === 'graduated', 422, 'Surat Keterangan Lulus hanya untuk siswa berstatus Lulus.');
        }
        if ($data['type'] === 'active') {
            abort_unless(Student::findOrFail($data['student_id'])->status === 'active', 422, 'Surat Keterangan Aktif hanya untuk siswa berstatus Aktif.');
        }

        $doc = DB::transaction(function () use ($data, $label, $code, $request) {
            $year = date('Y', strtotime($data['issued_at']));
            $month = (int) date('n', strtotime($data['issued_at']));
            $seq = next_seq("DOC-{$code}-{$year}");
            $abbr = collect(preg_split('/\s+/', setting('school_name')))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

            return IssuedDocument::create([
                'number' => sprintf('421.3/%03d/%s/%s/%s/%d', $seq, $code, $abbr, $this->roman($month), $year),
                'type' => $data['type'], 'title' => $label.(($data['purpose'] ?? null) ? ' — '.$data['purpose'] : ''),
                'student_id' => $data['student_id'] ?? null, 'teacher_id' => $data['teacher_id'] ?? null,
                'issued_at' => $data['issued_at'], 'issued_by' => $request->user()->id,
            ]);
        });
        activity('create', "Menerbitkan dokumen {$doc->number}");

        return redirect()->route('documents.print', $doc->id);
    }

    public function print(int $id)
    {
        $doc = IssuedDocument::with(['student.classroom', 'student.major', 'teacher'])->findOrFail($id);

        return view('documents.letter', ['doc' => $doc, 'purpose' => str_contains($doc->title, ' — ') ? explode(' — ', $doc->title, 2)[1] : null]);
    }

    public function studentCard(int $student)
    {
        return view('documents.cards', ['students' => collect([Student::with(['classroom', 'major'])->findOrFail($student)])]);
    }

    public function classCards(Request $request)
    {
        $data = $request->validate(['classroom_id' => ['required', 'exists:classrooms,id']]);
        $students = Student::with(['classroom', 'major'])->where('classroom_id', $data['classroom_id'])->where('status', 'active')->orderBy('name')->get();
        abort_if($students->isEmpty(), 404, 'Kelas tidak memiliki siswa aktif.');

        return view('documents.cards', ['students' => $students]);
    }
}
