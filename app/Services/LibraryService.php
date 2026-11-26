<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/** Peminjaman buku: stok dikunci per transaksi agar tidak pernah negatif. */
class LibraryService
{
    public function borrow(int $bookId, string $type, int $borrowerId, ?string $loanDate = null, ?string $notes = null): Loan
    {
        return DB::transaction(function () use ($bookId, $type, $borrowerId, $loanDate, $notes) {
            $book = Book::lockForUpdate()->findOrFail($bookId);
            if (! $book->is_active) {
                throw new \DomainException('Buku ini tidak aktif di katalog.');
            }
            if ($book->available <= 0) {
                throw new \DomainException("Stok buku \"{$book->title}\" sedang habis dipinjam.");
            }

            $column = $type === 'teacher' ? 'teacher_id' : 'student_id';
            $max = (int) setting('library_max_items', 3);
            $active = Loan::where($column, $borrowerId)->where('status', 'borrowed')->lockForUpdate()->get();
            if ($active->count() >= $max) {
                throw new \DomainException("Peminjam sudah mencapai batas {$max} buku yang sedang dipinjam.");
            }
            if ($active->contains('book_id', $book->id)) {
                throw new \DomainException('Peminjam sudah meminjam judul yang sama dan belum mengembalikannya.');
            }
            if ($active->contains(fn (Loan $l) => $l->isOverdue())) {
                throw new \DomainException('Peminjam memiliki buku yang terlambat dikembalikan. Selesaikan terlebih dahulu.');
            }

            $date = $loanDate ? Carbon::parse($loanDate) : today();
            $loan = Loan::create([
                'loan_no' => doc_number('PJM', 'ym'), 'book_id' => $book->id, 'borrower_type' => $type === 'teacher' ? 'teacher' : 'student',
                $column => $borrowerId, 'loan_date' => $date, 'due_date' => $date->copy()->addDays((int) setting('library_loan_days', 7)),
                'status' => 'borrowed', 'notes' => $notes, 'created_by' => auth()->id(),
            ]);
            $book->decrement('available');

            return $loan;
        });
    }

    public function return(Loan $loan, bool $lost = false): Loan
    {
        return DB::transaction(function () use ($loan, $lost) {
            $l = Loan::lockForUpdate()->findOrFail($loan->id);
            if ($l->status !== 'borrowed') {
                throw new \DomainException('Peminjaman ini sudah selesai.');
            }
            $book = Book::lockForUpdate()->findOrFail($l->book_id);
            $today = today();
            $late = max(0, (int) $l->due_date->diffInDays($today, false));
            $fine = $late * (float) setting('library_fine_per_day', 1000);
            $l->update(['returned_at' => $today, 'status' => $lost ? 'lost' : 'returned', 'fine' => $fine, 'fine_paid' => $fine <= 0]);
            if ($lost) {
                // buku hilang: stok total berkurang satu, ketersediaan tidak bertambah
                $book->update(['stock' => max(0, $book->stock - 1)]);
            } else {
                $book->update(['available' => min($book->stock, $book->available + 1)]);
            }

            return $l;
        });
    }

    public function renew(Loan $loan): Loan
    {
        return DB::transaction(function () use ($loan) {
            $l = Loan::lockForUpdate()->findOrFail($loan->id);
            if ($l->status !== 'borrowed') {
                throw new \DomainException('Hanya pinjaman aktif yang dapat diperpanjang.');
            }
            if ($l->isOverdue()) {
                throw new \DomainException('Pinjaman yang sudah terlambat tidak dapat diperpanjang. Kembalikan dan bayar denda.');
            }
            $max = (int) setting('library_max_renew', 2);
            if ($l->renew_count >= $max) {
                throw new \DomainException("Batas perpanjangan ({$max}x) sudah tercapai.");
            }
            $l->update(['due_date' => $l->due_date->copy()->addDays((int) setting('library_loan_days', 7)), 'renew_count' => $l->renew_count + 1]);

            return $l;
        });
    }
}
