<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\CertificateRequest;
use App\Services\Certificates\CertificateService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CertificateApprovalController extends Controller
{
    public function __construct(
        protected CertificateService $certificateService
    ) {}

    /**
     * Display certificate approval requests for courses taught by the instructor (or all for admin).
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        $statusFilter = $request->query('status', CertificateRequest::STATUS_PENDING);
        $search = trim((string) $request->query('search', ''));

        $baseQuery = CertificateRequest::query()
            ->with(['user', 'course', 'enrollment', 'reviewer']);

        if (! $user->isAdmin()) {
            $baseQuery->whereHas('course', function ($q) use ($user) {
                $q->where('created_by_user_id', $user->id)
                    ->orWhereHas('instructors', fn ($iq) => $iq->where('users.id', $user->id));
            });
        }

        $stats = [
            'pending_count' => (clone $baseQuery)->where('status', CertificateRequest::STATUS_PENDING)->count(),
            'approved_count' => (clone $baseQuery)->where('status', CertificateRequest::STATUS_APPROVED)->count(),
            'rejected_count' => (clone $baseQuery)->where('status', CertificateRequest::STATUS_REJECTED)->count(),
        ];

        $query = clone $baseQuery;

        if (in_array($statusFilter, [
            CertificateRequest::STATUS_PENDING,
            CertificateRequest::STATUS_APPROVED,
            CertificateRequest::STATUS_REJECTED,
        ], true)) {
            $query->where('status', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                    ->orWhereHas('course', fn ($cq) => $cq->where('title', 'like', "%{$search}%"));
            });
        }

        $requests = $query->orderByDesc('requested_at')->orderByDesc('id')->paginate(15)->withQueryString();

        return view('management.certificates.approvals', compact('requests', 'stats', 'statusFilter', 'search'));
    }

    /**
     * Approve a student's certificate request and issue the certificate.
     */
    public function approve(CertificateRequest $certificateRequest): RedirectResponse
    {
        Gate::authorize('approveForCourse', [Certificate::class, $certificateRequest->course]);

        if ($certificateRequest->isApproved()) {
            return back()->with('status', "Certificate for {$certificateRequest->user->name} is already approved.");
        }

        $this->certificateService->approveRequest($certificateRequest, auth()->user());

        return back()->with('status', "Certificate approved and issued for {$certificateRequest->user->name} ({$certificateRequest->course->title}).");
    }

    /**
     * Reject a student's certificate request with feedback.
     */
    public function reject(Request $request, CertificateRequest $certificateRequest): RedirectResponse
    {
        Gate::authorize('approveForCourse', [Certificate::class, $certificateRequest->course]);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $this->certificateService->rejectRequest($certificateRequest, auth()->user(), $validated['rejection_reason']);

        return back()->with('status', "Certificate request for {$certificateRequest->user->name} was returned with feedback.");
    }
}
