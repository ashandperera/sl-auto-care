<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Services\Statistics\StatisticsService;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function index(Request $request, StatisticsService $stats): View
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $to = isset($validated['to']) ? CarbonImmutable::parse($validated['to']) : CarbonImmutable::now();
        $from = isset($validated['from']) ? CarbonImmutable::parse($validated['from']) : $to->subDays(29);

        return view('staff-portal.statistics.index', [
            'noindex' => true,
            'metaTitle' => 'Statistics',
            'summary' => $stats->summary($from, $to),
            'statuses' => BookingStatus::cases(),
        ]);
    }
}
