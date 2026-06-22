<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use App\Support\Csv;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Streams a customer CSV export (spec §44). Super-admin only, rate-limited and
 * audited. Streamed row-by-row so large customer bases never exhaust memory;
 * every cell is sanitised against CSV/formula injection.
 */
class CustomerExportController extends Controller
{
    public function __invoke(Request $request, AuditLogger $audit): StreamedResponse
    {
        $count = User::where('role', UserRole::Customer)->count();

        $audit->record('customers.export', $request->user(), ['rows' => $count]);

        $filename = 'customers-'.now()->format('Ymd-His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-store, no-cache',
        ];

        return response()->streamDownload(function (): void {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM so Excel renders Sinhala/Tamil names correctly.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Name', 'Email', 'Phone', 'Registered', 'Bookings', 'Marketing consent']);

            User::where('role', UserRole::Customer)
                ->withCount('bookings')
                ->orderBy('id')
                ->chunk(500, function ($customers) use ($out): void {
                    foreach ($customers as $customer) {
                        fputcsv($out, [
                            Csv::safe($customer->name),
                            Csv::safe($customer->email),
                            Csv::safe($customer->phone_display),
                            Csv::safe(optional($customer->created_at)->format('Y-m-d')),
                            Csv::safe((string) $customer->bookings_count),
                            Csv::safe($customer->marketingConsent() ? 'Yes' : 'No'),
                        ]);
                    }
                });

            fclose($out);
        }, $filename, $headers);
    }
}
