<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderLog;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;

class ArenaController extends Controller
{
    /**
     * Display the Talentopia Arena gaming catalog.
     */
    public function index(): View
    {
        $services = Service::query()
            ->where('pillar', 'arena')
            ->where('is_active', true)
            ->orderByDesc('is_slot_open')
            ->orderBy('category')
            ->get();

        $groupedServices = $services->groupBy('category');

        $categories = $services->pluck('category')->unique()->values();

        return view('arena.index', compact('services', 'groupedServices', 'categories'));
    }

    /**
     * Store a new Arena order with encrypted game credentials.
     * Supports guest checkout without login.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:500'],
            'urgency_level' => ['required', 'in:reguler,express,kilat'],
            'addons' => ['nullable', 'array'],
            'addons.*' => ['in:hero_request,mabar_vip,express_queue'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_whatsapp' => ['required', 'string', 'min:9', 'max:25', 'regex:/^[0-9+\-\s]+$/'],
            'login_method' => ['required', 'string', 'max:100'],
            'game_email_or_id' => ['required', 'string', 'max:255'],
            'game_password' => ['required_if:login_method,Email/Password,Moonton,Riot,Steam,Epic Games,VNG', 'nullable', 'string', 'max:255'],
            'game_server' => ['nullable', 'string', 'max:100'],
            'game_notes' => ['nullable', 'string', 'max:1000'],
            'brief_text' => ['nullable', 'string', 'max:2000'],
        ], [
            'service_id.required' => 'Silakan pilih game atau paket layanan Arena.',
            'service_id.exists' => 'Layanan yang dipilih tidak ditemukan.',
            'quantity.required' => 'Jumlah bintang/tier/win wajib diisi.',
            'quantity.min' => 'Jumlah minimal adalah 1.',
            'urgency_level.required' => 'Pilihan kecepatan pengerjaan wajib dipilih.',
            'customer_name.required' => 'Nama klien wajib diisi.',
            'customer_whatsapp.required' => 'Nomor WhatsApp klien wajib diisi.',
            'customer_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
            'login_method.required' => 'Metode login akun game wajib dipilih.',
            'game_email_or_id.required' => 'Email, username, atau ID akun game wajib diisi.',
        ]);

        $service = Service::findOrFail($validated['service_id']);

        if (! $service->is_slot_open) {
            return back()->with('error', 'Maaf, slot booster untuk "'.$service->name.'" sedang penuh. Hubungi admin untuk info jadwal slot berikutnya.');
        }

        // ── Pricing calculation ──────────────────────────────────────────────
        $urgencyMultiplier = match ($validated['urgency_level']) {
            'express' => 1.30,
            'kilat' => 1.60,
            default => 1.00,
        };

        $addons = $validated['addons'] ?? [];
        $baseSubtotal = (float) $service->base_price * $validated['quantity'] * $urgencyMultiplier;

        $addonsPercent = (in_array('hero_request', $addons) ? 0.20 : 0)
            + (in_array('mabar_vip', $addons) ? 0.30 : 0)
            + (in_array('express_queue', $addons) ? 0.20 : 0);

        $totalPrice = $baseSubtotal * (1 + $addonsPercent);
        $workerPayout = $totalPrice * 0.75;
        $platformFee = $totalPrice * 0.25;
        $communityFee = 0;

        // ── Invoice code ─────────────────────────────────────────────────────
        $invoiceCode = Order::generateInvoiceCode('arena');

        // ── Encrypt game credentials ──────────────────────────────────────────
        $gameCreds = [
            'login_method' => $validated['login_method'],
            'email_or_username' => $validated['game_email_or_id'],
            'password' => $validated['game_password'] ?? null,
            'server' => $validated['game_server'] ?? null,
        ];

        // ── Persist order ─────────────────────────────────────────────────────
        $order = Order::create([
            'invoice_code' => $invoiceCode,
            'customer_id' => Auth::id(),
            'customer_name' => $validated['customer_name'],
            'customer_whatsapp' => $validated['customer_whatsapp'],
            'service_id' => $service->id,
            'pillar' => 'arena',
            'quantity' => $validated['quantity'],
            'urgency_level' => $validated['urgency_level'],
            'total_price' => $totalPrice,
            'worker_payout' => $workerPayout,
            'platform_fee' => $platformFee,
            'community_fee' => $communityFee,
            'deadline' => null,
            'status' => 'pending_payment',
            'payment_status' => 'unpaid',
        ]);

        // encrypted_game_creds uses 'encrypted:array' cast, Eloquent auto-encrypts on save
        OrderDetail::create([
            'order_id' => $order->id,
            'brief_text' => $validated['brief_text'] ?? null,
            'encrypted_game_creds' => $gameCreds,
            'addons_json' => $addons ?: null,
            'revision_notes' => $validated['game_notes'] ?? null,
        ]);

        OrderLog::create([
            'order_id' => $order->id,
            'updated_by' => null,
            'status_label' => 'Order Arena Diterima Sistem',
            'notes' => 'Invoice '.$invoiceCode.' dibuat. Kredensial akun game telah dienkripsi. Selesaikan pembayaran untuk antri ke booster.',
        ]);

        return redirect()
            ->route('checkout.show', $invoiceCode)
            ->with('success', 'Order Arena berhasil! Selesaikan pembayaran escrow untuk memulai proses boost.');
    }
}
