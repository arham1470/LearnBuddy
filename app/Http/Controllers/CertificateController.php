<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\CertificateRequest;
use App\Models\Course;
use App\Services\Certificates\CertificateService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CertificateController extends Controller
{
    public function __construct(
        protected CertificateService $certificateService
    ) {}

    /**
     * Check course certificate completion eligibility for authenticated student.
     */
    public function eligibility(Course $course): View|JsonResponse
    {
        $user = auth()->user();
        $eligibility = $this->certificateService->checkEligibility($user, $course);
        $certificate = Certificate::where('user_id', $user->id)->where('course_id', $course->id)->first();
        $certificateRequest = CertificateRequest::where('user_id', $user->id)->where('course_id', $course->id)->first();

        if (request()->wantsJson()) {
            return response()->json(array_merge($eligibility, [
                'certificate_request_status' => $certificateRequest?->status,
            ]));
        }

        return view('certificates.eligibility', compact('course', 'eligibility', 'certificate', 'certificateRequest'));
    }

    /**
     * Submit a certificate request for instructor approval upon server-verified course completion.
     */
    public function claim(Request $request, Course $course): RedirectResponse
    {
        $user = auth()->user();

        $existingCertificate = Certificate::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existingCertificate) {
            return redirect()->route('certificates.show', $existingCertificate)
                ->with('success', 'Your official certificate of completion has already been issued.');
        }

        $this->certificateService->requestCertificate($user, $course);

        return redirect()->route('certificates.eligibility', $course)
            ->with('success', 'Your certificate request has been submitted! Your course instructor will review and approve it shortly.');
    }

    /**
     * Display the full printable digital certificate document for the student.
     */
    public function show(Certificate $certificate): View
    {
        Gate::authorize('view', $certificate);

        $certificate->load(['course.category', 'course.instructors', 'user']);

        return view('certificates.show', compact('certificate'));
    }

    /**
     * Public certificate verification page via cryptographic hash.
     *
     * Privacy Policy: Discloses only verified certificate data (name, course, date, grade, status).
     * Never exposes private student email, phone, physical address, or financial records.
     */
    public function verify(string $hash): View
    {
        $certificate = $this->certificateService->verifyByHash($hash);

        return view('certificates.verify', [
            'certificate' => $certificate,
            'lookupQuery' => $hash,
        ]);
    }

    /**
     * Public search lookup by certificate credential code (e.g. LB-CERT-2026-X9Y2).
     */
    public function search(Request $request): View
    {
        $code = (string) $request->query('code', '');
        $certificate = ! empty($code) ? $this->certificateService->verifyByCode($code) : null;

        return view('certificates.verify', [
            'certificate' => $certificate,
            'lookupQuery' => $code,
        ]);
    }
}
