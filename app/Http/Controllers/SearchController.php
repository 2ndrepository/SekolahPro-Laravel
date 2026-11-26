<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Archive;
use App\Models\Book;
use App\Models\Complaint;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

/** Pencarian global di panel admin; hasil mengikuti hak akses pengguna. */
class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $u = $request->user();
        $groups = [];
        if (mb_strlen($q) >= 2) {
            $like = "%{$q}%";
            if ($u->can('students.view')) {
                $groups['Siswa'] = ['icon' => 'graduation-cap', 'items' => Student::with('classroom')->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('nis', 'like', $like)->orWhere('nisn', 'like', $like))->limit(8)->get()
                    ->map(fn ($s) => ['title' => $s->name, 'sub' => 'NIS '.$s->nis.' · '.($s->classroom?->name ?? 'tanpa kelas'), 'url' => route('students.show', $s->id)])];
            }
            if ($u->can('teachers.view')) {
                $groups['Guru & Staf'] = ['icon' => 'briefcase-business', 'items' => Teacher::where(fn ($w) => $w->where('name', 'like', $like)->orWhere('nip', 'like', $like)->orWhere('subject', 'like', $like))->limit(8)->get()
                    ->map(fn ($t) => ['title' => $t->name, 'sub' => $t->position.' · '.$t->subject, 'url' => route('teachers.show', $t->id)])];
            }
            if ($u->can('ppdb.view')) {
                $groups['Pendaftar PPDB'] = ['icon' => 'users', 'items' => Applicant::where(fn ($w) => $w->where('full_name', 'like', $like)->orWhere('registration_no', 'like', $like)->orWhere('nisn', 'like', $like))->limit(8)->get()
                    ->map(fn ($a) => ['title' => $a->full_name, 'sub' => ($a->registration_no ?: 'draft').' · '.$a->statusLabel(), 'url' => route('applicants.show', $a->id)])];
            }
            if ($u->can('payments.view')) {
                $groups['Pembayaran'] = ['icon' => 'wallet', 'items' => Payment::with('type')->where(fn ($w) => $w->where('invoice_no', 'like', $like)->orWhere('receipt_no', 'like', $like))->limit(6)->get()
                    ->map(fn ($p) => ['title' => $p->invoice_no, 'sub' => $p->type?->name.' · '.rupiah($p->amount).' · '.$p->statusLabel(), 'url' => route('payments.show', $p->id)])];
            }
            if ($u->can('library.view')) {
                $groups['Buku'] = ['icon' => 'library', 'items' => Book::where(fn ($w) => $w->where('title', 'like', $like)->orWhere('author', 'like', $like)->orWhere('isbn', 'like', $like))->limit(6)->get()
                    ->map(fn ($b) => ['title' => $b->title, 'sub' => $b->author.' · tersedia '.$b->available.'/'.$b->stock, 'url' => route('books.index', ['q' => $b->title])])];
            }
            if ($u->can('archives.view')) {
                $groups['E-Arsip'] = ['icon' => 'archive', 'items' => Archive::where(fn ($w) => $w->where('title', 'like', $like)->orWhere('number', 'like', $like)->orWhere('tags', 'like', $like))->limit(6)->get()
                    ->map(fn ($a) => ['title' => $a->title, 'sub' => $a->number.' · '.$a->kindLabel(), 'url' => route('archives.show', $a->id)])];
            }
            if ($u->can('complaints.view')) {
                $groups['Pengaduan'] = ['icon' => 'message-square-warning', 'items' => Complaint::where(fn ($w) => $w->where('ticket_no', 'like', $like)->orWhere('subject', 'like', $like)->orWhere('name', 'like', $like))->limit(6)->get()
                    ->map(fn ($c) => ['title' => $c->subject, 'sub' => $c->ticket_no.' · '.$c->statusLabel(), 'url' => route('complaints.show', $c->id)])];
            }
        }

        return view('search', ['q' => $q, 'groups' => collect($groups)->filter(fn ($g) => $g['items']->isNotEmpty())]);
    }
}
