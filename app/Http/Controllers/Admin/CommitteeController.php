<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\AcademicYear;
use App\Models\Committee;
use App\Models\CommitteeMember;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CommitteeController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Committee::class, 'route' => 'committees', 'perm' => 'committee', 'manage' => 'committee.manage', 'show' => true, 'showView' => 'ppdb.committee',
            'title' => 'Kepanitiaan PPDB', 'singular' => 'kepanitiaan', 'icon' => 'shield-check', 'width' => 'max-w-xl',
            'subtitle' => 'Susunan panitia PPDB per tahun ajaran beserta tugas masing-masing anggota.',
            'search' => ['name', 'sk_number'], 'with' => ['year'], 'withCount' => ['members'], 'orderBy' => ['id', 'desc'], 'export' => false,
            'columns' => [
                ['key' => 'name', 'label' => 'Kepanitiaan', 'type' => 'title', 'sub' => fn ($r) => 'TA '.$r->year?->name],
                ['key' => 'sk_number', 'label' => 'No. SK', 'sub' => fn ($r) => $r->sk_date ? tgl($r->sk_date) : null],
                ['key' => 'members_count', 'label' => 'Anggota', 'type' => 'number'],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'academic_year_id', 'label' => 'Tahun Ajaran', 'type' => 'select', 'relation' => [AcademicYear::class, 'name'], 'order' => 'name', 'required' => true, 'default' => (string) AcademicYear::current()?->id],
                ['name' => 'name', 'label' => 'Nama Kepanitiaan', 'type' => 'text', 'required' => true, 'placeholder' => 'Panitia PPDB 2026/2027', 'rules' => 'required|string|max:150', 'span' => 2],
                ['name' => 'sk_number', 'label' => 'Nomor SK', 'type' => 'text', 'rules' => 'nullable|string|max:80'],
                ['name' => 'sk_date', 'label' => 'Tanggal SK', 'type' => 'date'],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'span' => 2],
                ['name' => 'is_active', 'label' => 'Kepanitiaan aktif', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }

    protected function showData(Model $model): array
    {
        return [
            'members' => $model->members()->with('user')->get(),
            'users' => User::whereIn('role', ['ketua_ppdb', 'panitia', 'bendahara', 'operator', 'kepsek', 'admin'])->where('is_active', true)->orderBy('name')->get(),
            'positions' => Committee::POSITIONS,
        ];
    }

    private function memberData(Request $request): array
    {
        $data = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'name' => ['required_without:user_id', 'nullable', 'string', 'max:120'],
            'position' => ['required', 'in:'.implode(',', Committee::POSITIONS)],
            'phone' => ['nullable', 'string', 'max:30'],
            'duties' => ['nullable', 'string', 'max:300'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [], ['name' => 'nama', 'position' => 'jabatan']);
        if (! empty($data['user_id'])) {
            $u = User::find($data['user_id']);
            $data['name'] = $data['name'] ?: $u->name;
            $data['phone'] = $data['phone'] ?: $u->phone;
        }
        $data['sort_order'] = $data['sort_order'] ?? array_search($data['position'], Committee::POSITIONS);

        return $data;
    }

    public function addMember(Request $request, int $id)
    {
        $committee = Committee::findOrFail($id);
        $committee->members()->create($this->memberData($request));
        activity('create', "Menambah anggota kepanitiaan {$committee->name}", $committee);

        return back()->with('success', 'Anggota panitia ditambahkan.');
    }

    public function updateMember(Request $request, int $id, int $member)
    {
        $m = CommitteeMember::where('committee_id', $id)->findOrFail($member);
        $m->update($this->memberData($request));

        return back()->with('success', 'Anggota panitia diperbarui.');
    }

    public function removeMember(int $id, int $member)
    {
        CommitteeMember::where('committee_id', $id)->findOrFail($member)->delete();

        return back()->with('success', 'Anggota panitia dihapus.');
    }
}
