<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackController extends Controller
{
    /**
     * Display the public order tracking search form.
     */
    public function index(): View
    {
        return view('track.index');
    }

    /**
     * Display the full order tracking timeline for a given invoice code.
     */
    public function show(string $invoiceCode): View|RedirectResponse
    {
        $order = Order::query()
            ->with([
                'service',
                'detail',
                'worker',
                'logs' => fn ($q) => $q->with('updater')->orderBy('created_at'),
            ])
            ->where('invoice_code', $invoiceCode)
            ->first();

        if (! $order) {
            return redirect()
                ->route('track.index')
                ->with('error', 'Invoice "'.$invoiceCode.'" tidak ditemukan. Pastikan kode invoice sudah benar.');
        }

        $statusLabels = [
            'waiting_quote' => ['label' => 'Menunggu Penawaran Harga', 'color' => 'text-amber-600', 'bg' => 'bg-amber-50'],
            'pending_payment' => ['label' => 'Menunggu Pembayaran', 'color' => 'text-orange-600', 'bg' => 'bg-orange-50'],
            'open_board' => ['label' => 'Masuk Job Board Talent', 'color' => 'text-blue-600', 'bg' => 'bg-blue-50'],
            'in_progress' => ['label' => 'Sedang Dikerjakan', 'color' => 'text-indigo-600', 'bg' => 'bg-indigo-50'],
            'qc_review' => ['label' => 'Review Quality Control', 'color' => 'text-purple-600', 'bg' => 'bg-purple-50'],
            'revision' => ['label' => 'Revisi', 'color' => 'text-amber-700', 'bg' => 'bg-amber-50'],
            'completed' => ['label' => 'Selesai', 'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50'],
            'cancelled' => ['label' => 'Dibatalkan', 'color' => 'text-rose-600', 'bg' => 'bg-rose-50'],
        ];

        $paymentLabels = [
            'unpaid' => ['label' => 'Belum Dibayar', 'color' => 'text-rose-600'],
            'paid_escrow' => ['label' => 'Escrow Terkunci', 'color' => 'text-blue-600'],
            'released' => ['label' => 'Dana Diterima Talent', 'color' => 'text-emerald-600'],
            'refunded' => ['label' => 'Dana Dikembalikan', 'color' => 'text-slate-600'],
        ];

        return view('track.show', compact('order', 'statusLabels', 'paymentLabels'));
    }

    /**
     * Handle search form submission from the index page.
     */
    public function search(Request $request): RedirectResponse
    {
        $request->validate([
            'invoice_code' => ['required', 'string', 'max:30'],
        ], [
            'invoice_code.required' => 'Kode invoice wajib diisi untuk melacak pesanan.',
        ]);

        return redirect()->route('track.show', strtoupper(trim($request->invoice_code)));
    }
}
