<?php

namespace App\Services;

use App\Models\InvoiceCounter;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InvoiceNumberService
{
    public function nextFor(string|CarbonInterface $invoiceDate): string
    {
        $date = $invoiceDate instanceof CarbonInterface
            ? $invoiceDate
            : Carbon::parse($invoiceDate);
        $year = (int) $date->format('Y');

        return DB::transaction(function () use ($year): string {
            $timestamp = now();
            DB::table('invoice_counters')->insertOrIgnore([
                'year' => $year,
                'last_number' => 0,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);

            $counter = InvoiceCounter::query()
                ->whereKey($year)
                ->lockForUpdate()
                ->firstOrFail();
            $nextNumber = $counter->last_number + 1;

            if ($nextNumber > 9_999_999) {
                throw new RuntimeException("Invoice numbering capacity reached for {$year}.");
            }

            $counter->last_number = $nextNumber;
            $counter->save();

            return \sprintf('INV-%02d/%07d', $year % 100, $nextNumber);
        });
    }
}
