<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Enums\BookingStatus;
use App\Enums\InvoiceStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Invoice;
use App\Support\Money;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $statusCounts = Booking::query()
            ->whereIn('status', [
                BookingStatus::Requested->value,
                BookingStatus::CustomerArrived->value,
                BookingStatus::InProgress->value,
                BookingStatus::CompletedReady->value,
            ])
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $stats = [
            'requested' => (int) ($statusCounts[BookingStatus::Requested->value] ?? 0),
            'in_progress' => (int) ($statusCounts[BookingStatus::InProgress->value] ?? 0),
            'ready' => (int) ($statusCounts[BookingStatus::CompletedReady->value] ?? 0),
            'today' => Booking::whereDate('created_at', today(config('business.timezone')))->count(),
        ];

        $revenueMonth = null;
        if ($user->isAdmin()) {
            $revenueMonth = Money::of((int) Invoice::where('status', InvoiceStatus::Paid)
                ->whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('total_minor'));
        }

        // Latest bookings needing attention.
        $queue = Booking::query()
            ->whereIn('status', [BookingStatus::Requested->value, BookingStatus::Approved->value, BookingStatus::InProgress->value])
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        return view('staff-portal.dashboard', [
            'metaTitle' => 'Dashboard',
            'user' => $user,
            'stats' => $stats,
            'revenueMonth' => $revenueMonth,
            'queue' => $queue,
        ]);
    }
}
