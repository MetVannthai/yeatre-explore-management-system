<?php

namespace Tests\Feature;

use App\Services\InvoiceNumberService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceNumberServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_numbers_increment_and_restart_for_each_invoice_year(): void
    {
        $numbers = new InvoiceNumberService;

        $this->assertSame('INV-26/0000001', $numbers->nextFor('2026-12-10'));
        $this->assertSame('INV-26/0000002', $numbers->nextFor('2026-12-11'));
        $this->assertSame('INV-27/0000001', $numbers->nextFor('2027-01-01'));
    }
}
