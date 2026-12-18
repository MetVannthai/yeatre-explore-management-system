<?php

namespace Tests\Unit;

use App\Services\InvoiceCalculationService;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class InvoiceCalculationServiceTest extends TestCase
{
    public function test_discount_is_calculated_to_cents_and_balance_uses_deposit(): void
    {
        $result = (new InvoiceCalculationService)->calculate(
            [
                [
                    'description' => 'Tour',
                    'qty' => 3,
                    'unit_price' => '100.00',
                ],
            ],
            '7.50',
            '50.00',
        );

        $this->assertSame('300.00', $result['subtotal']);
        $this->assertSame('7.50', $result['discount_percent']);
        $this->assertSame('22.50', $result['discount_amount']);
        $this->assertSame('277.50', $result['total_price']);
        $this->assertSame('50.00', $result['deposit']);
        $this->assertSame('227.50', $result['balance_due']);
    }

    public function test_deposit_greater_than_total_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        (new InvoiceCalculationService)->calculate(
            [
                [
                    'description' => 'Tour',
                    'qty' => 1,
                    'unit_price' => '100.00',
                ],
            ],
            '0',
            '100.01',
        );
    }
}
