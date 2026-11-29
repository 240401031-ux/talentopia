<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderLog;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AgencyController extends Controller
{
    /**
     * Display the Talentopia Agency service catalog.
     */
    public function index(): View
    {
        $services = Service::query()
            ->where('pillar', 'agency')
            ->where('is_active', true)
            ->orderByDesc('is_slot_open')
            ->orderBy('category')
            ->get();

        $categories = $services->pluck('category')->unique()->values();

        return view('agency.index', compact('services', 'categories'));
    }

    /**
     * Store a new Agency order with dynamic urgency pricing and add-ons.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'urgency_level' => ['required', 'in:reguler,express,kilat'],
            'addons' => ['nullable', 'array'],
            'addons.*' => ['in:plagiarism,explanation'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_whatsapp' => ['required', 'string', 'min:9', 'max:25', 'regex:/^[0-9+\-\s]+$/'],
            'deadline' => ['nullable', 'date', 'after:now'],
            'brief_text' => ['required', 'string', 'min:10', 'max:5000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,docx,doc,zip', 'max:20480'],
        ], [
            'service_id.required' => 'Silakan pilih layanan Agency yang diinginkan.',
            'service_id.exists' => 'Layanan yang dipilih tidak ditemukan.',
            'quantity.required' => 'Jumlah/skala pekerjaan wajib diisi.',
            'quantity.min' => 'Jumlah minimal adalah 1.',
            'urgency_level.required' => 'Tingkat urgensi wajib dipilih.',
            'customer_name.required' => 'Nama klien wajib diisi.',
            'customer_whatsapp.required' => 'Nomor WhatsApp klien wajib diisi.',
            'customer_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
            'deadline.after' => 'Deadline harus setelah waktu sekarang.',
            'brief_text.required' => 'Deskripsi brief/instruksi pekerjaan wajib diisi.',
            'brief_text.min' => 'Brief minimal 10 karakter agar dapat dipahami.',
            'attachment.mimes' => 'File panduan hanya boleh berupa PDF, DOCX, DOC, atau ZIP.',
            'attachment.max' => 'Ukuran file maksimal 20 MB.',
        ]);

        $service = Service::findOrFail($validated['service_id']);

        if (! $service->is_slot_open) {
            return back()->with('error', 'Maaf, slot layanan "'.$service->name.'" saat ini sedang penuh. Coba lagi nanti atau hubungi admin.');
        }

        // ── Pricing calculation ──────────────────────────────────────────────
        $urgencyMultiplier = match ($validated['urgency_level']) {
            'express' => 1.30,
            'kilat' => 1.60,
            default => 1.00,
        };

        $addons = $validated['addons'] ?? [];
        $baseSubtotal = (float) $service->base_price * $validated['quantity'] * $urgencyMultiplier;
        $addonsTotal = (in_array('plagiarism', $addons) ? 15000 : 0)
            + (in_array('explanation', $addons) ? 25000 : 0);

        $totalPrice = $baseSubtotal + $addonsTotal;
        $workerPayout = $totalPrice * 0.65;
        $platformFee = $totalPrice * 0.20;
        $communityFee = $totalPrice * 0.15;

        // ── Invoice code ─────────────────────────────────────────────────────
        $invoiceCode = Order::generateInvoiceCode('agency');

        // ── Handle file upload ───────────────────────────────────────────────
        $attachmentPath = null;
        if ($request->hasFile('attachment') && $request->file('attachment')->isValid()) {
            $attachmentPath = $request->file('attachment')->store(
                'orders/attachments',
                'public'
            );
        }

        // ── Persist order ─────────────────────────────────────────────────────
        $order = Order::create([
            'invoice_code' => $invoiceCode,
            'customer_id' => Auth::id(),
            'customer_name' => $validated['customer_name'],
            'customer_whatsapp' => $validated['customer_whatsapp'],
            'service_id' => $service->id,
            'pillar' => 'agency',
            'quantity' => $validated['quantity'],
            'urgency_level' => $validated['urgency_level'],
            'total_price' => $totalPrice,
            'worker_payout' => $workerPayout,
            'platform_fee' => $platformFee,
            'community_fee' => $communityFee,
            'deadline' => $validated['deadline'] ?? null,
            'status' => 'pending_payment',
            'payment_status' => 'unpaid',
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'brief_text' => $validated['brief_text'],
            'attachment_path' => $attachmentPath,
            'addons_json' => $addons ?: null,
        ]);

        OrderLog::create([
            'order_id' => $order->id,
            'updated_by' => null,
            'status_label' => 'Order Diterima Sistem',
            'notes' => 'Invoice '.$invoiceCode.' berhasil dibuat. Silakan selesaikan pembayaran untuk memasukkan pekerjaan ke job board talent Skylabyu.',
        ]);

        return redirect()
            ->route('checkout.show', $invoiceCode)
            ->with('success', 'Order berhasil dibuat! Selesaikan pembayaran escrow untuk memulai pengerjaan.');
    }
}
