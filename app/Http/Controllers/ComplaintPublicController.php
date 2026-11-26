<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

/** Formulir pengaduan publik + pelacakan tiket. */
class ComplaintPublicController extends Controller
{
    public function form()
    {
        return view('site.complaint-form');
    }

    public function store(Request $request)
    {
        // Honeypot sederhana untuk menahan bot
        if ($request->filled('website')) {
            return redirect()->route('complaint.form');
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'category' => ['required', 'in:'.implode(',', Complaint::CATEGORIES)],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:15', 'max:3000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ], ['message.min' => 'Uraian pengaduan minimal 15 karakter.'], ['name' => 'nama', 'category' => 'kategori', 'subject' => 'judul', 'message' => 'uraian', 'attachment' => 'lampiran']);

        unset($data['attachment']);
        $attachment = null;
        if ($request->hasFile('attachment')) {
            [$attachment] = store_private($request->file('attachment'), 'complaints');
        }
        $c = Complaint::create($data + ['ticket_no' => doc_number('ADU', 'ym'), 'status' => 'new', 'priority' => $data['category'] === 'Perundungan / Keamanan' ? 'high' : 'normal'] + ['attachment' => $attachment]);
        notify_roles(['humas', 'kepsek'], 'Pengaduan baru: '.$c->subject, "{$c->ticket_no} · {$c->name}", route('complaints.show', $c->id), 'message-square-warning', $c->priority === 'high' ? 'rose' : 'sky');

        return redirect()->route('complaint.track', ['ticket' => $c->ticket_no, 'email' => $c->email])->with('created', true);
    }

    public function track(Request $request)
    {
        $c = null;
        if ($request->filled('ticket') && $request->filled('email')) {
            $c = Complaint::with(['replies' => fn ($q) => $q->where('is_internal', false)->with('user')])
                ->where('ticket_no', strtoupper(trim($request->query('ticket'))))->where('email', trim($request->query('email')))->first();
            if (! $c) {
                return view('site.complaint-track', ['c' => null, 'notFound' => true]);
            }
        }

        return view('site.complaint-track', ['c' => $c, 'notFound' => false]);
    }
}
