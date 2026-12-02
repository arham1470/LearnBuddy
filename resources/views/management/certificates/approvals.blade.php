<x-layouts.public title="Certificate Approvals - NCIIT CAMPUS" description="Review and approve student certificate requests for your courses.">
    <section class="min-h-[calc(100vh-140px)] py-8 sm:py-12 px-4 sm:px-6 lg:px-8 bg-neutral-50/60">
        <div class="max-w-7xl mx-auto space-y-8">
            <!-- Breadcrumbs -->
            <div class="flex items-center gap-2 text-xs text-neutral-500">
                <a href="{{ route('home') }}" class="hover:text-lb-orange">Home</a>
                <i class="fas fa-chevron-right text-[10px]" aria-hidden="true"></i>
                <a href="{{ route('management.courses.index') }}" class="hover:text-lb-orange">Management</a>
                <i class="fas fa-chevron-right text-[10px]" aria-hidden="true"></i>
                <span class="text-neutral-800 font-semibold">Certificate Approvals</span>
            </div>

            <!-- Page Header -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-100 text-lb-orange text-xs font-semibold tracking-wide uppercase mb-2">
                        <i class="fas fa-award text-xs" aria-hidden="true"></i> Instructor Sign-Off
                    </div>
                    <h1 class="text-3xl font-extrabold text-lb-black tracking-tight">Certificate Approvals</h1>
                    <p class="text-sm text-neutral-600 mt-1">
                        Review students who have completed your courses and approve or return their certificate requests.
                    </p>
                </div>

                <a
                    href="{{ route('management.courses.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full border border-neutral-300 bg-white text-xs font-semibold text-neutral-700 hover:bg-neutral-50 transition shadow-sm self-start md:self-auto"
                >
                    <i class="fas fa-arrow-left text-xs" aria-hidden="true"></i>
                    <span>Back to Courses</span>
                </a>
            </div>

            <!-- Status Flash Alerts -->
            @if (session('status'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-start gap-3" role="status">
                    <i class="fas fa-check-circle text-emerald-500 mt-0.5 shrink-0" aria-hidden="true"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- KPI Stats Summary -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <a href="{{ route('management.certificates.approvals', ['status' => 'pending']) }}" class="p-5 rounded-3xl bg-white border {{ $statusFilter === 'pending' ? 'border-amber-400 ring-2 ring-amber-100' : 'border-neutral-200/80' }} shadow-xs flex items-center justify-between transition">
                    <div>
                        <p class="text-xs font-bold text-neutral-500 uppercase tracking-wider">Pending Approval</p>
                        <p class="text-2xl font-black text-amber-600 mt-1">{{ number_format($stats['pending_count']) }}</p>
                        <p class="text-[11px] text-neutral-400 mt-0.5">Awaiting instructor review</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                        <i class="fas fa-user-clock" aria-hidden="true"></i>
                    </div>
                </a>

                <a href="{{ route('management.certificates.approvals', ['status' => 'approved']) }}" class="p-5 rounded-3xl bg-white border {{ $statusFilter === 'approved' ? 'border-emerald-400 ring-2 ring-emerald-100' : 'border-neutral-200/80' }} shadow-xs flex items-center justify-between transition">
                    <div>
                        <p class="text-xs font-bold text-neutral-500 uppercase tracking-wider">Approved & Issued</p>
                        <p class="text-2xl font-black text-emerald-600 mt-1">{{ number_format($stats['approved_count']) }}</p>
                        <p class="text-[11px] text-neutral-400 mt-0.5">Official certificates issued</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                        <i class="fas fa-certificate" aria-hidden="true"></i>
                    </div>
                </a>

                <a href="{{ route('management.certificates.approvals', ['status' => 'rejected']) }}" class="p-5 rounded-3xl bg-white border {{ $statusFilter === 'rejected' ? 'border-rose-400 ring-2 ring-rose-100' : 'border-neutral-200/80' }} shadow-xs flex items-center justify-between transition">
                    <div>
                        <p class="text-xs font-bold text-neutral-500 uppercase tracking-wider">Returned</p>
                        <p class="text-2xl font-black text-rose-600 mt-1">{{ number_format($stats['rejected_count']) }}</p>
                        <p class="text-[11px] text-neutral-400 mt-0.5">Returned with feedback</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl shrink-0">
                        <i class="fas fa-undo" aria-hidden="true"></i>
                    </div>
                </a>
            </div>

            <!-- Search & Filter Toolbar -->
            <div class="bg-white rounded-3xl border border-neutral-200/80 shadow-sm p-4 sm:p-5">
                <form method="GET" action="{{ route('management.certificates.approvals') }}" class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-neutral-400">
                            <i class="fas fa-search text-xs" aria-hidden="true"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search by student name, email, or course title..."
                            class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-neutral-200 text-xs sm:text-sm focus:border-lb-orange focus:ring-2 focus:ring-orange-100 outline-none"
                        >
                    </div>
                    <select
                        name="status"
                        class="px-4 py-2.5 rounded-xl border border-neutral-200 text-xs sm:text-sm bg-white focus:border-lb-orange focus:ring-2 focus:ring-orange-100 outline-none"
                    >
                        <option value="pending" @selected($statusFilter === 'pending')>Pending</option>
                        <option value="approved" @selected($statusFilter === 'approved')>Approved</option>
                        <option value="rejected" @selected($statusFilter === 'rejected')>Returned</option>
                        <option value="all" @selected($statusFilter === 'all')>All Statuses</option>
                    </select>
                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-xl bg-lb-black text-white text-xs sm:text-sm font-bold hover:bg-neutral-800 transition cursor-pointer"
                    >
                        Filter
                    </button>
                </form>
            </div>

            <!-- Requests Table -->
            <div class="bg-white rounded-3xl border border-neutral-200/80 shadow-sm overflow-hidden">
                @if ($requests->isEmpty())
                    <div class="p-12 text-center space-y-2">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-neutral-100 text-neutral-400 flex items-center justify-center text-2xl">
                            <i class="fas fa-award" aria-hidden="true"></i>
                        </div>
                        <h3 class="text-base font-bold text-neutral-900">No Certificate Requests Found</h3>
                        <p class="text-xs text-neutral-500">
                            There are no {{ $statusFilter === 'all' ? '' : $statusFilter }} certificate requests matching your filter.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-neutral-100 bg-neutral-50/70 text-[11px] font-bold uppercase tracking-wider text-neutral-500">
                                    <th class="p-4">Student</th>
                                    <th class="p-4">Course</th>
                                    <th class="p-4">Requested</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-100 text-xs sm:text-sm">
                                @foreach ($requests as $req)
                                    <tr class="hover:bg-neutral-50/60 transition" x-data="{ rejectOpen: false }">
                                        <td class="p-4">
                                            <div class="font-bold text-neutral-900">{{ $req->user->name }}</div>
                                            <div class="text-xs text-neutral-500">{{ $req->user->email }}</div>
                                        </td>
                                        <td class="p-4">
                                            <div class="font-semibold text-neutral-900">{{ $req->course->title }}</div>
                                            <div class="text-[11px] text-neutral-500">Enrollment: {{ $req->enrollment->enrollment_code }}</div>
                                        </td>
                                        <td class="p-4 text-xs text-neutral-600">
                                            {{ ($req->requested_at ?? $req->created_at)->format('d M Y, h:i A') }}
                                        </td>
                                        <td class="p-4">
                                            @if ($req->isPending())
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Pending
                                                </span>
                                            @elseif ($req->isApproved())
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Approved
                                                </span>
                                                @if ($req->reviewer)
                                                    <div class="text-[11px] text-neutral-400 mt-1">by {{ $req->reviewer->name }}</div>
                                                @endif
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-100 text-rose-800 text-[11px] font-bold">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Returned
                                                </span>
                                                @if ($req->rejection_reason)
                                                    <div class="text-[11px] text-rose-700 mt-1 max-w-xs">{{ $req->rejection_reason }}</div>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="p-4 text-right">
                                            @if ($req->isPending())
                                                <div class="inline-flex items-center gap-2 justify-end">
                                                    <form action="{{ route('management.certificates.approve', $req) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button
                                                            type="submit"
                                                            class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition cursor-pointer"
                                                        >
                                                            <i class="fas fa-check mr-1" aria-hidden="true"></i> Approve
                                                        </button>
                                                    </form>
                                                    <button
                                                        type="button"
                                                        @click="rejectOpen = !rejectOpen"
                                                        class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition cursor-pointer"
                                                    >
                                                        <i class="fas fa-times mr-1" aria-hidden="true"></i> Return
                                                    </button>
                                                </div>

                                                <div x-show="rejectOpen" x-cloak class="mt-3 text-left">
                                                    <form action="{{ route('management.certificates.reject', $req) }}" method="POST" class="flex flex-col sm:flex-row gap-2">
                                                        @csrf
                                                        <input
                                                            type="text"
                                                            name="rejection_reason"
                                                            required
                                                            maxlength="500"
                                                            placeholder="Reason for returning (e.g. pending lab verification)..."
                                                            class="flex-1 px-3 py-2 rounded-xl border border-rose-200 text-xs focus:border-rose-400 outline-none"
                                                        >
                                                        <button
                                                            type="submit"
                                                            class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition cursor-pointer whitespace-nowrap"
                                                        >
                                                            Confirm Return
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-xs text-neutral-400">Reviewed {{ $req->reviewed_at?->diffForHumans() }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($requests->hasPages())
                        <div class="p-4 border-t border-neutral-100">
                            {{ $requests->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </section>
</x-layouts.public>
