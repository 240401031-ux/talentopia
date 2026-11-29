<?php

namespace App\Http\Controllers;

use App\Models\B2bInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PartnerController extends Controller
{
    /**
     * Cities and regencies in Riau Province.
     *
     * @return list<string>
     */
    public static function riauCities(): array
    {
        return [
            'Pekanbaru',
            'Kampar',
            'Siak',
            'Dumai',
            'Bengkalis',
            'Pelalawan',
            'Indragiri Hulu',
            'Indragiri Hilir',
            'Rokan Hulu',
            'Rokan Hilir',
            'Kuantan Singingi',
            'Kepulauan Meranti',
        ];
    }

    /**
     * Available B2B SMK partnership programs.
     *
     * @return array<string, string>
     */
    public static function programs(): array
    {
        return [
            'guru_tamu' => 'Guru Tamu Industri',
            'workshop_ukk' => 'Workshop & Uji Kompetensi (UKK)',
            'kurikulum_link_match' => 'Penyelarasan Kurikulum Link & Match',
            'program_pkl' => 'Program Magang / PKL (Skylabyu Junior)',
        ];
    }

    /**
     * Display the B2B SMK Partnership portal page.
     */
    public function index(): View
    {
        return view('partner.index', [
            'riauCities' => self::riauCities(),
            'programs' => self::programs(),
        ]);
    }

    /**
     * Store a new B2B school MoU inquiry with Indonesian validation messages.
     */
    public function store(Request $request): RedirectResponse
    {
        $programs = self::programs();
        $cities = self::riauCities();

        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:255'],
            'city_riau' => ['required', 'string', Rule::in($cities)],
            'pic_name' => ['required', 'string', 'max:255'],
            'pic_whatsapp' => ['required', 'string', 'min:9', 'max:25', 'regex:/^[0-9+\-\s]+$/'],
            'program_type' => ['required', Rule::in(array_keys($programs))],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'school_name.required' => 'Nama sekolah wajib diisi.',
            'school_name.max' => 'Nama sekolah maksimal 255 karakter.',
            'city_riau.required' => 'Kota/Kabupaten di Riau wajib dipilih.',
            'city_riau.in' => 'Silakan pilih Kota/Kabupaten di Riau yang tersedia.',
            'pic_name.required' => 'Nama PIC / Guru penanggung jawab wajib diisi.',
            'pic_whatsapp.required' => 'Nomor WhatsApp PIC wajib diisi.',
            'pic_whatsapp.min' => 'Nomor WhatsApp minimal 9 digit.',
            'pic_whatsapp.regex' => 'Format nomor WhatsApp hanya boleh berisi angka, spasi, tanda + atau -.',
            'program_type.required' => 'Silakan pilih program kemitraan yang diajukan.',
            'program_type.in' => 'Pilihan program kemitraan tidak valid.',
            'message.required' => 'Pesan atau detail kebutuhan kerja sama wajib diisi.',
            'message.min' => 'Pesan minimal terdiri dari 10 karakter agar tim kami dapat memahami kebutuhan sekolah.',
        ]);

        B2bInquiry::create([
            ...$validated,
            'status' => 'new',
        ]);

        $programLabel = $programs[$validated['program_type']];
        $waText = "Halo Tim Kemitraan Talentopia x Skylabyu,\n"
            ."Kami telah mengirimkan pengajuan kerja sama / MoU melalui portal B2B Partner SMK:\n"
            ."- Sekolah: {$validated['school_name']} ({$validated['city_riau']})\n"
            ."- PIC: {$validated['pic_name']} ({$validated['pic_whatsapp']})\n"
            ."- Program: {$programLabel}\n"
            ."- Pesan: {$validated['message']}\n\n"
            .'Mohon tindak lanjut untuk jadwal diskusi lebih lanjut. Terima kasih.';

        $whatsappUrl = 'https://wa.me/6281275001001?text='.rawurlencode($waText);

        return redirect(route('partner.index').'#form-mou')
            ->with('success', 'Pengajuan kerja sama / MoU untuk '.$validated['school_name'].' berhasil dikirim! Tim Kemitraan Talentopia akan segera menghubungi Anda.')
            ->with('b2b_whatsapp_url', $whatsappUrl);
    }
}
