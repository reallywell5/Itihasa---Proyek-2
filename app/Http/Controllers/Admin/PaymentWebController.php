<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentWebController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        // 1. Sinkronisasi otomatis transaksi yang sudah melewati batas waktu (expired)
        $expiredTransactions = Transaction::where('payment_status', 'pending')
            ->where('expired_at', '<', now())
            ->with(['booking.promo'])
            ->get();

        foreach ($expiredTransactions as $etx) {
            $etx->update(['payment_status' => 'failed']);
            if ($etx->booking && $etx->booking->status !== 'failed') {
                $etx->booking->update(['status' => 'failed']);
                if ($etx->booking->promo_id && $etx->booking->promo) {
                    $etx->booking->promo->decrement('used_count');
                }
            }
        }

        // 2. Ambil data transaksi pembayaran terbaru untuk tabel admin (Single Source of Truth: transactions)
        $payments = Transaction::with(['booking.user', 'booking.museum'])
            ->when(! $isSuperAdmin, function ($query) use ($user) {
                $query->whereHas('booking', function ($bq) use ($user) {
                    $bq->where('museum_id', $user->museum_id);
                });
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('payment_method', 'like', "%{$search}%")
                        ->orWhere('invoice_code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Transaction $payment)
    {
        $user = Auth::user();

        $payment->load(['booking.user', 'booking.museum']);

        abort_if(! $user->isSuperAdmin() && $payment->booking?->museum_id !== $user->museum_id, 403, 'Anda tidak memiliki akses ke data pembayaran ini.');

        return view('admin.payments.show', compact('payment'));
    }
}
