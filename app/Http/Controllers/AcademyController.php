<?php

namespace App\Http\Controllers;

use App\Models\CourseEvent;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AcademyController extends Controller
{
    /**
     * Display the Talentopia Academy catalog with Riau focus.
     */
    public function index(): View
    {
        $coursesEvents = CourseEvent::query()
            ->withCount('enrollments')
            ->orderByDesc('is_open')
            ->orderBy('schedule')
            ->get();

        $userEnrollments = Auth::check()
            ? Enrollment::query()
                ->where('user_id', Auth::id())
                ->get()
                ->keyBy('course_event_id')
            : collect();

        return view('academy.index', compact('coursesEvents', 'userEnrollments'));
    }

    /**
     * Enroll the authenticated user into a course or event.
     */
    public function enroll(CourseEvent $courseEvent): RedirectResponse
    {
        if (! $courseEvent->is_open) {
            return back()->with('error', 'Pendaftaran untuk program ini sudah ditutup.');
        }

        $existing = Enrollment::query()
            ->where('user_id', Auth::id())
            ->where('course_event_id', $courseEvent->id)
            ->first();

        if ($existing) {
            if ($existing->payment_status === 'paid') {
                return back()->with('success', 'Anda sudah terdaftar dan berstatus lunas pada program ini.');
            }

            return redirect()
                ->route('academy.payment', $existing)
                ->with('success', 'Pendaftaran Anda sudah tercatat. Silakan selesaikan konfirmasi pembayaran.');
        }

        if ($courseEvent->enrollments()->count() >= $courseEvent->quota) {
            return back()->with('error', 'Maaf, kuota peserta untuk program ini telah penuh.');
        }

        $isFree = (float) $courseEvent->price <= 0;

        $enrollment = Enrollment::create([
            'user_id' => Auth::id(),
            'course_event_id' => $courseEvent->id,
            'payment_status' => $isFree ? 'paid' : 'pending',
        ]);

        if ($isFree) {
            return redirect()
                ->route('academy.index')
                ->with('success', 'Pendaftaran berhasil! Karena program ini gratis, status kepesertaan Anda langsung aktif (Paid).');
        }

        return redirect()
            ->route('academy.payment', $enrollment)
            ->with('success', 'Pendaftaran berhasil dibuat. Silakan selesaikan konfirmasi pembayaran di bawah ini.');
    }

    /**
     * Display the simulated payment confirmation page for a paid course/event.
     */
    public function payment(Enrollment $enrollment): View|RedirectResponse
    {
        abort_if($enrollment->user_id !== Auth::id(), 403, 'Anda tidak memiliki akses ke pendaftaran ini.');

        $enrollment->load('courseEvent');

        if ($enrollment->payment_status === 'paid') {
            return redirect()
                ->route('academy.index')
                ->with('success', 'Pembayaran untuk program ini sudah terkonfirmasi.');
        }

        return view('academy.payment', compact('enrollment'));
    }

    /**
     * Simulate payment confirmation (QRIS/VA dummy) and mark enrollment as paid.
     */
    public function confirmPayment(Request $request, Enrollment $enrollment): RedirectResponse
    {
        abort_if($enrollment->user_id !== Auth::id(), 403, 'Anda tidak memiliki akses ke pendaftaran ini.');

        $request->validate([
            'payment_method' => ['required', 'in:qris,va_brk,va_bca,va_mandiri'],
        ], [
            'payment_method.required' => 'Silakan pilih metode pembayaran terlebih dahulu.',
            'payment_method.in' => 'Metode pembayaran yang dipilih tidak valid.',
        ]);

        $enrollment->update([
            'payment_status' => 'paid',
        ]);

        return redirect()
            ->route('academy.index')
            ->with('success', 'Pembayaran berhasil dikonfirmasi! Status kepesertaan Anda untuk "'.$enrollment->courseEvent->title.'" kini Paid.');
    }
}
