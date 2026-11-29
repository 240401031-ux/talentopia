<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Display the simulated escrow payment page for a given invoice.
     */
    public function show(string $invoiceCode): View|RedirectResponse
    {
        $order = Order::query()
            ->with(['service', 'detail'])
            ->where('invoice_code', $invoiceCode)
            ->firstOrFail();

        if ($order->payment_status !== 'unpaid') {
            return redirect()
                ->route('track.show', $invoiceCode)
                ->with('success', 'Pembayaran untuk invoice ini sudah dikonfirmasi sebelumnya.');
        }

        $paymentMethods = [
            'qris' => ['name' => 'QRIS (Semua E-Wallet & M-Banking)', 'icon' => 'qr', 'code' => null],
            'va_bca' => ['name' => 'Virtual Account BCA', 'icon' => 'bank', 'code' => '8201 0812 7500 1001'],
            'va_bri' => ['name' => 'Virtual Account BRI', 'icon' => 'bank', 'code' => '0088 0812 7500 1001'],
            'va_mandiri' => ['name' => 'Virtual Account Mandiri', 'icon' => 'bank', 'code' => '8950 0812 7500 1001'],
            'ew_dana' => ['name' => 'DANA', 'icon' => 'ewallet', 'code' => '0812-7500-1001'],
            'ew_ovo' => ['name' => 'OVO', 'icon' => 'ewallet', 'code' => '0812-7500-1001'],
        ];

        return view('checkout.show', compact('order', 'paymentMethods'));
    }

    /**
     * Simulate successful payment: update order to paid_escrow / open_board,
     * write an order log, and redirect to the public tracking page.
     */
    public function confirm(Request $request, string $invoiceCode): RedirectResponse
    {
        $request->validate([
            'payment_method' => ['required', 'in:qris,va_bca,va_bri,va_mandiri,ew_dana,ew_ovo'],
        ], [
            'payment_method.required' => 'Silakan pilih metode pembayaran terlebih dahulu.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        $order = Order::query()
            ->where('invoice_code', $invoiceCode)
            ->firstOrFail();

        if ($order->payment_status !== 'unpaid') {
            return redirect()
                ->route('track.show', $invoiceCode)
                ->with('success', 'Invoice ini sudah dibayar sebelumnya.');
        }

        $methodNames = [
            'qris' => 'QRIS',
            'va_bca' => 'Virtual Account BCA',
            'va_bri' => 'Virtual Account BRI',
            'va_mandiri' => 'Virtual Account Mandiri',
            'ew_dana' => 'DANA',
            'ew_ovo' => 'OVO',
        ];

        $order->update([
            'status' => 'open_board',
            'payment_status' => 'paid_escrow',
        ]);

        OrderLog::create([
            'order_id' => $order->id,
            'updated_by' => null,
            'status_label' => 'Pembayaran Escrow Terkonfirmasi',
            'notes' => 'Pembayaran via '.$methodNames[$request->payment_method].' sebesar Rp'.number_format((float) $order->total_price, 0, ',', '.').' berhasil diverifikasi. Dana disimpan di rekening escrow Talentopia. Order masuk ke talent board Skylabyu.',
        ]);

        return redirect()
            ->route('track.show', $invoiceCode)
            ->with('success', 'Pembayaran berhasil! Order '.$invoiceCode.' sudah masuk ke talent board. Pantau progres di halaman ini.');
    }
}
