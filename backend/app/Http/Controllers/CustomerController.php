<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'balance_status' => ['nullable', 'in:has_balance,fully_paid'],
            'min_spent' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'max_spent' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
        ]);
        $minSpent = $filters['min_spent'] ?? null;
        $maxSpent = $filters['max_spent'] ?? null;
        $invalidSpentRange = $minSpent !== null
            && $maxSpent !== null
            && (float) $minSpent > (float) $maxSpent;

        $query = Customer::query()
            ->withCount('invoices')
            ->withSum('invoices', 'total_price')
            ->withSum('invoices', 'balance_due')
            ->latest('id');

        if ($search = trim((string) ($filters['search'] ?? ''))) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (($filters['balance_status'] ?? '') === 'has_balance') {
            $query->whereHas('invoices', fn ($invoices) => $invoices->where('balance_due', '>', 0));
        } elseif (($filters['balance_status'] ?? '') === 'fully_paid') {
            $query->whereHas('invoices', fn ($invoices) => $invoices->where('status', '!=', 'cancelled'))
                ->whereDoesntHave('invoices', fn ($invoices) => $invoices->where('balance_due', '>', 0));
        }

        if (!$invalidSpentRange && $minSpent !== null && (float) $minSpent > 0) {
            $query->whereRaw(
                '(SELECT COALESCE(SUM(i.total_price), 0) FROM invoices AS i WHERE i.customer_id = customers.id AND i.deleted_at IS NULL) >= CAST(? AS DECIMAL(12, 2))',
                [(float) $minSpent],
            );
        }

        if (!$invalidSpentRange && $maxSpent !== null) {
            $query->whereRaw(
                '(SELECT COALESCE(SUM(i.total_price), 0) FROM invoices AS i WHERE i.customer_id = customers.id AND i.deleted_at IS NULL) <= CAST(? AS DECIMAL(12, 2))',
                [(float) $maxSpent],
            );
        }

        return view('customers.index', [
            'customers' => $query->paginate(10)->withQueryString(),
            'search' => $filters['search'] ?? '',
            'balanceStatus' => $filters['balance_status'] ?? '',
            'minSpent' => $minSpent ?? '',
            'maxSpent' => $maxSpent ?? '',
            'invalidSpentRange' => $invalidSpentRange,
        ]);
    }

    public function show(Customer $customer): View
    {
        $customer->load([
            'invoices' => fn ($query) => $query->with('items')->latest('invoice_date'),
        ]);

        return view('customers.show', [
            'customer' => $customer,
            'totalSpent' => $customer->invoices()->sum('total_price'),
            'totalBalance' => $customer->invoices()->sum('balance_due'),
        ]);
    }
}
