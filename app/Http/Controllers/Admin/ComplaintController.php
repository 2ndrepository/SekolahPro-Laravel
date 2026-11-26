<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $items = Complaint::with('assignee')->withCount('replies')
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('ticket_no', 'like', "%{$q}%")->orWhere('subject', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->when($request->filled('status'), fn ($w) => $w->where('status', $request->query('status')))
            ->when($request->filled('category'), fn ($w) => $w->where('category', $request->query('category')))
            ->when($request->filled('priority'), fn ($w) => $w->where('priority', $request->query('priority')))
            ->orderByRaw("FIELD(status, 'new', 'processing', 'resolved', 'rejected')")->latest('id')
            ->paginate((int) setting('per_page', 15))->withQueryString();

        return view('complaints.index', ['items' => $items, 'q' => $q, 'counts' => Complaint::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status'), 'canManage' => $request->user()->can('complaints.manage')]);
    }

    public function show(int $id)
    {
        $c = Complaint::with(['replies.user', 'assignee'])->findOrFail($id);

        return view('complaints.show', ['c' => $c, 'staff' => User::where('is_active', true)->where('role', '!=', 'pendaftar')->whereIn('role', ['admin', 'humas', 'kepsek', 'operator'])->orderBy('name')->get(), 'canManage' => auth()->user()->can('complaints.manage')]);
    }

    public function reply(Request $request, int $id)
    {
        $c = Complaint::findOrFail($id);
        $data = $request->validate(['message' => ['required', 'string', 'max:3000'], 'is_internal' => ['nullable', 'boolean'], 'status' => ['nullable', 'in:new,processing,resolved,rejected']], [], ['message' => 'tanggapan']);
        $c->replies()->create(['user_id' => $request->user()->id, 'message' => $data['message'], 'is_internal' => $request->boolean('is_internal')]);
        $status = $data['status'] ?? null;
        if (! $status && $c->status === 'new') {
            $status = 'processing';
        }
        if ($status && $status !== $c->status) {
            $c->update(['status' => $status, 'resolved_at' => in_array($status, ['resolved', 'rejected']) ? now() : null]);
        }
        activity('update', "Menanggapi pengaduan {$c->ticket_no}", $c);

        return back()->with('success', $request->boolean('is_internal') ? 'Catatan internal disimpan.' : 'Tanggapan terkirim dan dapat dilihat pelapor melalui halaman lacak tiket.');
    }

    public function update(Request $request, int $id)
    {
        $c = Complaint::findOrFail($id);
        $data = $request->validate([
            'status' => ['required', 'in:new,processing,resolved,rejected'],
            'priority' => ['required', 'in:low,normal,high'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);
        $data['resolved_at'] = in_array($data['status'], ['resolved', 'rejected']) ? ($c->resolved_at ?? now()) : null;
        $c->update($data);
        if ($c->assigned_to && $c->wasChanged('assigned_to')) {
            notify($c->assigned_to, 'Pengaduan ditugaskan kepada Anda', "{$c->ticket_no} · {$c->subject}", route('complaints.show', $c->id), 'message-square-warning', 'amber');
        }

        return back()->with('success', 'Pengaduan diperbarui.');
    }

    public function attachment(int $id)
    {
        $c = Complaint::findOrFail($id);
        $path = private_path($c->attachment);
        abort_unless($path, 404);

        return response()->file($path);
    }

    public function destroy(int $id)
    {
        $c = Complaint::findOrFail($id);
        delete_private($c->attachment);
        $c->delete();

        return redirect()->route('complaints.index')->with('success', 'Pengaduan dihapus.');
    }
}
