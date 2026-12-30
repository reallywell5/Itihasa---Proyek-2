<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\View\View;

class PengunjungController extends Controller
{
    public function index(): View
    {
        $staffMuseumId = auth()->user()->museum_id;

        $transactions = Transaction::with([
            'booking.user',
            'booking.museum',
            'booking.items',
        ])
            ->where(function ($q) {
                $q->whereNotNull('used_at')
                    ->orWhere('scanned_pax', '>', 0);
            })
            ->when($staffMuseumId, function ($query) use ($staffMuseumId) {
                $query->whereHas('booking', function ($bq) use ($staffMuseumId) {
                    $bq->where('museum_id', $staffMuseumId);
                });
            })
            ->latest('updated_at')
            ->get();

        $adultCount = 0;
        $studentCount = 0;
        $childCount = 0;

        foreach ($transactions as $t) {
            foreach ($t->booking?->items ?? [] as $item) {
                $nameLower = strtolower($item->ticket_name);
                if (str_contains($nameLower, 'anak') || str_contains($nameLower, 'child')) {
                    $childCount += (int) $item->quantity;
                } elseif (str_contains($nameLower, 'pelajar') || str_contains($nameLower, 'mahasiswa') || str_contains($nameLower, 'student')) {
                    $studentCount += (int) $item->quantity;
                } else {
                    $adultCount += (int) $item->quantity;
                }
            }
        }

        $totalPaxFromSummary = $adultCount + $studentCount + $childCount;
        $totalPaxFromScans = (int) $transactions->sum('scanned_pax');
        $totalVisitors = max($totalPaxFromSummary, $totalPaxFromScans, $transactions->count());

        $totalTicketsSold = (int) $transactions->sum(function (Transaction $transaction): int {
            $booking = $transaction->booking;
            $itemsQty = $booking ? (int) $booking->items->sum('quantity') : 0;
            if ($itemsQty > 0) {
                return $itemsQty;
            }

            return max((int) ($booking->jumlah_anggota ?? 0), (int) ($transaction->scanned_pax ?? 0), 1);
        });

        return view('petugas.pengunjung', compact(
            'transactions',
            'adultCount',
            'studentCount',
            'childCount',
            'totalVisitors',
            'totalTicketsSold'
        ));
    }
}
