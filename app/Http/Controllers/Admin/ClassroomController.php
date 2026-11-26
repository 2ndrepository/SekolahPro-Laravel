<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\AcademicYear;
use App\Models\Alumnus;
use App\Models\Classroom;
use App\Models\Major;
use App\Models\Student;
use App\Models\Teacher;
use App\Support\Opt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ClassroomController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Classroom::class, 'route' => 'classrooms', 'perm' => 'classes', 'show' => true, 'showView' => 'classrooms.show',
            'title' => 'Data Kelas', 'singular' => 'kelas', 'icon' => 'school', 'width' => 'max-w-xl',
            'subtitle' => 'Rombongan belajar per tahun ajaran. Buka detail kelas untuk menaikkan kelas atau meluluskan siswa.',
            'search' => ['name', 'room', 'homeroom.name'], 'with' => ['year', 'major', 'homeroom'], 'withCount' => ['activeStudents'],
            'orderBy' => ['academic_year_id', 'desc'],
            'guard' => ['students' => 'data siswa (pindahkan siswanya terlebih dahulu)'],
            'filters' => [
                ['name' => 'academic_year_id', 'label' => 'Semua Tahun Ajaran', 'relation' => [AcademicYear::class, 'name'], 'order' => 'name'],
                ['name' => 'grade', 'label' => 'Semua Tingkat', 'options' => Opt::grades()],
                ['name' => 'major_id', 'label' => 'Semua Jurusan', 'relation' => [Major::class, 'name']],
            ],
            'columns' => [
                ['key' => 'name', 'label' => 'Kelas', 'type' => 'title', 'sub' => fn ($r) => $r->year?->name.' · Ruang '.($r->room ?: '-')],
                ['key' => 'major', 'label' => 'Jurusan', 'value' => fn ($r) => $r->major?->name],
                ['key' => 'homeroom', 'label' => 'Wali Kelas', 'value' => fn ($r) => $r->homeroom?->name],
                ['key' => 'students', 'label' => 'Siswa', 'value' => fn ($r) => $r->active_students_count.' / '.$r->capacity],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool'],
            ],
            'export' => true,
            'fields' => [
                ['name' => 'academic_year_id', 'label' => 'Tahun Ajaran', 'type' => 'select', 'relation' => [AcademicYear::class, 'name'], 'order' => 'name', 'required' => true, 'default' => (string) AcademicYear::current()?->id],
                ['name' => 'name', 'label' => 'Nama Kelas', 'type' => 'text', 'required' => true, 'placeholder' => 'X MIPA 1', 'rules' => 'required|string|max:50'],
                ['name' => 'grade', 'label' => 'Tingkat', 'type' => 'select', 'options' => Opt::grades(), 'required' => true, 'default' => '10'],
                ['name' => 'major_id', 'label' => 'Jurusan', 'type' => 'select', 'relation' => [Major::class, 'name'], 'empty' => '— Umum / belum ada —'],
                ['name' => 'homeroom_teacher_id', 'label' => 'Wali Kelas', 'type' => 'select', 'relation' => [Teacher::class, 'name'], 'scope' => fn ($q) => $q->where('is_active', true), 'empty' => '— Belum ditentukan —'],
                ['name' => 'capacity', 'label' => 'Kapasitas', 'type' => 'number', 'required' => true, 'default' => 36, 'min' => 1],
                ['name' => 'room', 'label' => 'Ruang', 'type' => 'text'],
                ['name' => 'is_active', 'label' => 'Kelas aktif', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }

    protected function prepare(array &$data, Request $request, ?Model $model): void
    {
        $exists = Classroom::where('academic_year_id', $data['academic_year_id'])->where('name', $data['name'])
            ->when($model, fn ($q) => $q->where('id', '!=', $model->id))->exists();
        if ($exists) {
            throw ValidationException::withMessages(['name' => 'Nama kelas ini sudah ada pada tahun ajaran tersebut.']);
        }
        if ($model && (int) $data['capacity'] < $model->activeStudents()->count()) {
            throw ValidationException::withMessages(['capacity' => 'Kapasitas tidak boleh lebih kecil dari jumlah siswa aktif ('.$model->activeStudents()->count().').']);
        }
    }

    protected function showData(Model $model): array
    {
        return [
            'students' => $model->students()->orderBy('name')->get(),
            'targets' => Classroom::where('id', '!=', $model->id)->where('is_active', true)->with('year')->orderByDesc('academic_year_id')->orderBy('name')->get(),
        ];
    }

    /** Naikkan siswa terpilih ke kelas lain (kapasitas dicek, dalam satu transaksi). */
    public function promote(Request $request, int $id)
    {
        $source = Classroom::findOrFail($id);
        $data = $request->validate([
            'target_id' => ['required', 'exists:classrooms,id'],
            'students' => ['required', 'array', 'min:1'],
            'students.*' => ['integer'],
        ], ['students.required' => 'Pilih minimal satu siswa.'], ['target_id' => 'kelas tujuan']);

        DB::transaction(function () use ($source, $data) {
            $target = Classroom::lockForUpdate()->findOrFail($data['target_id']);
            $ids = $source->students()->whereIn('id', $data['students'])->where('status', 'active')->pluck('id');
            $free = $target->capacity - $target->activeStudents()->count();
            if ($ids->count() > $free) {
                throw ValidationException::withMessages(['target_id' => "Kelas {$target->name} hanya tersisa {$free} kursi, sedangkan {$ids->count()} siswa dipilih."]);
            }
            Student::whereIn('id', $ids)->update(['classroom_id' => $target->id, 'major_id' => $target->major_id ?? DB::raw('major_id')]);
            activity('update', "Menaikkan {$ids->count()} siswa dari {$source->name} ke {$target->name}", $target);
        });

        return back()->with('success', 'Siswa terpilih berhasil dipindahkan/dinaikkan kelas.');
    }

    /** Luluskan siswa terpilih (kelas XII): status lulus + masuk data alumni. */
    public function graduate(Request $request, int $id)
    {
        $class = Classroom::with('year')->findOrFail($id);
        abort_unless((int) $class->grade === 12, 422, 'Kelulusan hanya untuk kelas XII.');
        $data = $request->validate(['students' => ['required', 'array', 'min:1'], 'students.*' => ['integer'], 'graduation_year' => ['required', 'digits:4']], ['students.required' => 'Pilih minimal satu siswa.']);

        $count = DB::transaction(function () use ($class, $data) {
            $students = $class->students()->whereIn('id', $data['students'])->where('status', 'active')->lockForUpdate()->get();
            foreach ($students as $s) {
                $s->update(['status' => 'graduated']);
                Alumnus::firstOrCreate(['student_id' => $s->id], [
                    'nis' => $s->nis, 'nisn' => $s->nisn, 'name' => $s->name, 'gender' => $s->gender, 'graduation_year' => $data['graduation_year'],
                    'major_id' => $s->major_id, 'phone' => $s->phone, 'email' => $s->email, 'address' => $s->address, 'photo' => $s->photo, 'activity_type' => 'kuliah',
                ]);
            }

            return $students->count();
        });

        return back()->with('success', "{$count} siswa dinyatakan lulus dan dicatat sebagai alumni tahun {$data['graduation_year']}.");
    }
}
