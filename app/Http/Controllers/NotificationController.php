<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Http\Request;

/** Sistem notifikasi dalam aplikasi + kirim pengumuman massal ke role tertentu. */
class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter');
        $items = AppNotification::where('user_id', $request->user()->id)
            ->when($filter === 'unread', fn ($q) => $q->whereNull('read_at'))
            ->latest('id')->paginate(20)->withQueryString();

        return view('notifications.index', ['items' => $items, 'filter' => $filter, 'unread' => AppNotification::where('user_id', $request->user()->id)->whereNull('read_at')->count()]);
    }

    public function open(Request $request, int $id)
    {
        $n = AppNotification::where('user_id', $request->user()->id)->findOrFail($id);
        if ($n->isUnread()) {
            $n->update(['read_at' => now()]);
        }
        $url = $n->url ?: route('notifications.index');
        // hanya alihkan ke alamat internal aplikasi
        $safe = str_starts_with($url, url('/')) || str_starts_with($url, '/');

        return redirect()->to($safe ? $url : route('notifications.index'));
    }

    public function readAll(Request $request)
    {
        AppNotification::where('user_id', $request->user()->id)->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function destroy(Request $request, int $id)
    {
        AppNotification::where('user_id', $request->user()->id)->findOrFail($id)->delete();

        return back()->with('success', 'Notifikasi dihapus.');
    }

    public function broadcastForm()
    {
        $roles = collect(config('permissions.roles'))->map(fn ($r, $k) => $r + ['count' => User::where('role', $k)->where('is_active', true)->count()]);

        return view('notifications.broadcast', ['roles' => $roles]);
    }

    public function broadcast(Request $request)
    {
        $data = $request->validate([
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['in:'.implode(',', array_keys(config('permissions.roles')))],
            'title' => ['required', 'string', 'max:150'],
            'body' => ['nullable', 'string', 'max:1000'],
            'url' => ['nullable', 'string', 'max:300'],
            'tone' => ['required', 'in:emerald,sky,amber,rose'],
        ], ['roles.required' => 'Pilih minimal satu kelompok penerima.'], ['title' => 'judul', 'body' => 'isi pesan']);

        $ids = User::where('is_active', true)->whereIn('role', $data['roles'])->pluck('id');
        notify($ids, $data['title'], $data['body'] ?? null, $data['url'] ?? null, 'megaphone', $data['tone']);
        activity('other', 'Mengirim pengumuman notifikasi ke '.$ids->count().' pengguna: '.$data['title']);

        return back()->with('success', 'Pengumuman terkirim ke '.$ids->count().' pengguna.');
    }
}
