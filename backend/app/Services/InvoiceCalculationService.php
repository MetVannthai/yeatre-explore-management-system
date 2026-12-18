<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class InvoiceCalculationService
{
    private const MAX_CENTS = 999_999_999_999;

    /**
     * @param  array<int, array{description: string, qty: int|string, unit_price: int|float|string}>  $items
     * @return array{
     *     items: array<int, array{description: string, qty: int, unit_price: string, amount: string}>,
     *     subtotal: string,
     *     discount_percent: string,
     *     discount_amount: string,
     *     total_price: string,
     *     deposit: string,
     *     balance_due: string,
     *     status: string
     * }
     */
    public function calculate(
        array $items,
        int|float|string $discountPercent,
        int|float|string $deposit,
    ): array {
        $calculatedItems = [];
        $subtotalCents = 0;

        foreach ($items as $item) {
            $qty = (int) $item['qty'];
            $unitPriceCents = $this->toCents($item['unit_price']);
            $amountCents = $qty * $unitPriceCents;
            $subtotalCents += $amountCents;
            if ($subtotalCents > self::MAX_CENTS) {
                throw ValidationException::withMessages([
                    'items' => 'The invoice subtotal exceeds the supported maximum.',
                ]);
            }

            $calculatedItems[] = [
                'description' => trim($item['description']),
                'qty' => $qty,
                'unit_price' => $this->formatCents($unitPriceCents),
                'amount' => $this->formatCents($amountCents),
            ];
        }

        $discountBasisPoints = $this->toScaledInteger($discountPercent, 2);
        $wholeDiscountCents = intdiv($subtotalCents, 10000) * $discountBasisPoints;
        $remainderDiscountCents = intdiv(
            ($subtotalCents % 10000) * $discountBasisPoints + 5000,
            10000,
        );
        $discountCents = $wholeDiscountCents + $remainderDiscountCents;
        $totalCents = max(0, $subtotalCents - $discountCents);
        $depositCents = $this->toCents($deposit);

        if ($depositCents > $totalCents) {
            throw ValidationException::withMessages([
                'deposit' => 'Deposit cannot be greater than the total after discount.',
            ]);
        }

        $balanceCents = $totalCents - $depositCents;

        return [
            'items' => $calculatedItems,
            'subtotal' => $this->formatCents($subtotalCents),
            'discount_percent' => $this->formatCents($discountBasisPoints),
            'discount_amount' => $this->formatCents($discountCents),
            'total_price' => $this->formatCents($totalCents),
            'deposit' => $this->formatCents($depositCents),
            'balance_due' => $this->formatCents($balanceCents),
            'status' => match (true) {
                $balanceCents === 0 => 'paid',
                $depositCents > 0 => 'partial',
                default => 'unpaid',
            },
        ];
    }

    private function toCents(int|float|string $value): int
    {
        return $this->toScaledInteger($value, 2);
    }

    private function toScaledInteger(int|float|string $value, int $scale): int
    {
        $normalized = trim((string) $value);
        if (! preg_match('/^\d+(?:\.\d+)?$/D', $normalized)) {
            throw new InvalidArgumentException('Invoice amounts must be non-negative decimal values.');
        }

        [$whole, $fraction] = array_pad(explode('.', $normalized, 2), 2, '');
        if (\strlen($fraction) > $scale) {
            throw new InvalidArgumentException('Invoice amounts support at most two decimal places.');
        }

        $wholeValue = (int) $whole * 10 ** $scale;
        $fractionValue = (int) str_pad($fraction, $scale, '0');

        return $wholeValue + $fractionValue;
    }

    private function formatCents(int $cents): string
    {
        return \sprintf('%d.%02d', intdiv($cents, 100), $cents % 100);
    }
}
