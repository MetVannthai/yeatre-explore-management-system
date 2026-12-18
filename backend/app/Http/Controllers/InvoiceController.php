<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Setting;
use App\Services\InvoiceCalculationService;
use App\Services\InvoiceNumberService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InvoiceController extends Controller
{
    private const DEFAULT_POLICY = <<<'POLICY'
» ជូនដំណឹងមុនច្រើនជាង ៧ ថ្ងៃ៖ សងប្រាក់កក់ ១០០%
Notice more than 7 days: 100% deposit refund
» ជូនដំណឹងតិចជាង ៧ ថ្ងៃ៖ សងប្រាក់កក់ ៥០%
Notice less than 7 days: 50% deposit refund
» ជូនដំណឹងតិចជាង ៣ ថ្ងៃ៖ មិនសងប្រាក់វិញ
Notice less than 3 days: no refund
» មិនមកប្រើសេវា៖ មិនសងប្រាក់វិញ
No-show or unused service: no refund
» ការលុបចោលទាំងអស់មានថ្លៃគ្រប់គ្រង ១០%
Every cancellation has a 10% Management Fee
POLICY;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Invoice::class);
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:unpaid,partial,paid,cancelled'],
            'invoice_from' => ['nullable', 'date'],
            'invoice_to' => ['nullable', 'date'],
            'trip_from' => ['nullable', 'date'],
            'trip_to' => ['nullable', 'date'],
        ]);

        $query = Invoice::query()
            ->with('customer')
            ->latest('invoice_date')
            ->latest('id');

        if ($search = trim((string) ($filters['search'] ?? ''))) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('invoice_no', 'like', "%{$search}%")
                    ->orWhere('customer_name_snapshot', 'like', "%{$search}%")
                    ->orWhere('customer_phone_snapshot', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search): void {
                        $customerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        foreach ([
            'status' => 'status',
            'invoice_from' => 'invoice_date',
            'invoice_to' => 'invoice_date',
            'trip_from' => 'trip_date',
            'trip_to' => 'trip_date',
        ] as $filter => $column) {
            $value = $filters[$filter] ?? null;
            if (! \is_string($value) || $value === '') {
                continue;
            }

            if (str_ends_with($filter, '_from')) {
                $query->whereDate($column, '>=', $value);
            } elseif (str_ends_with($filter, '_to')) {
                $query->whereDate($column, '<=', $value);
            } else {
                $query->where($column, $value);
            }
        }

        return view('invoices.index', [
            'invoices' => $query->paginate(10)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Invoice::class);

        return $this->editorView();
    }

    public function store(
        StoreInvoiceRequest $request,
        InvoiceCalculationService $calculator,
        InvoiceNumberService $invoiceNumbers,
    ) {
        $data = $request->validated();
        $calculated = $calculator->calculate(
            $data['items'],
            $data['discount_percent'] ?? '0',
            $data['deposit'],
        );

        $invoice = DB::transaction(function () use ($data, $calculated, $invoiceNumbers): Invoice {
            $phone = trim((string) ($data['phone'] ?? ''));
            $customer = $phone === ''
                ? null
                : Customer::withTrashed()
                    ->where('phone', $phone)
                    ->lockForUpdate()
                    ->first();

            if (! $customer) {
                $customer = new Customer;
            } elseif ($customer->trashed()) {
                $customer->restore();
            }

            $customer->fill([
                'name' => trim($data['customer_name']),
                'phone' => $phone !== '' ? $phone : null,
                'address' => trim($data['address']),
            ])->save();

            $invoice = $customer->invoices()->create([
                'invoice_no' => $invoiceNumbers->nextFor($data['invoice_date']),
                'customer_name_snapshot' => trim($data['customer_name']),
                'customer_phone_snapshot' => $phone !== '' ? $phone : null,
                'customer_address_snapshot' => trim($data['address']),
                'invoice_date' => $data['invoice_date'],
                'trip_date' => $data['trip_date'],
                'subtotal' => $calculated['subtotal'],
                'discount_percent' => $calculated['discount_percent'],
                'discount_amount' => $calculated['discount_amount'],
                'total_price' => $calculated['total_price'],
                'deposit' => $calculated['deposit'],
                'balance_due' => $calculated['balance_due'],
                'status' => $calculated['status'],
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $invoice->items()->createMany($calculated['items']);

            return $invoice;
        });

        $this->saveCompanyImages($request);

        $message = "Invoice {$invoice->invoice_no} saved successfully.";
        if ($request->expectsJson()) {
            return response()->json([
                'invoice_no' => $invoice->invoice_no,
                'message' => $message,
                'print' => $request->input('submit_action') === 'print',
            ]);
        }

        $query = $request->input('submit_action') === 'print'
            ? ['print' => 1]
            : [];

        return redirect()
            ->route('invoices.show', array_merge(['invoice' => $invoice], $query))
            ->with('status', $message);
    }

    public function show(Invoice $invoice): View
    {
        $this->authorize('view', $invoice);

        $invoice->load(['customer', 'items', 'payments', 'creator']);

        return $this->editorView($invoice);
    }

    public function edit(Invoice $invoice): View
    {
        $this->authorize('update', $invoice);
        $invoice->load(['customer', 'items']);

        return $this->editorView($invoice, true);
    }

    public function update(
        StoreInvoiceRequest $request,
        Invoice $invoice,
        InvoiceCalculationService $calculator,
    ) {
        $this->authorize('update', $invoice);
        $data = $request->validated();
        $calculated = $calculator->calculate(
            $data['items'],
            $data['discount_percent'] ?? '0',
            $data['deposit'],
        );

        $updatedInvoice = DB::transaction(function () use ($invoice, $data, $calculated): Invoice {
            $lockedInvoice = Invoice::query()
                ->where('id', $invoice->getKey())
                ->lockForUpdate()
                ->first();

            if (! $lockedInvoice) {
                abort(404);
            }

            if ($lockedInvoice->getAttribute('status') === 'cancelled') {
                throw ValidationException::withMessages([
                    'deposit' => 'Cancelled invoices cannot be updated.',
                ]);
            }

            $phone = trim((string) ($data['phone'] ?? ''));
            $customer = $phone === ''
                ? Customer::withTrashed()
                    ->where('id', $lockedInvoice->getAttribute('customer_id'))
                    ->lockForUpdate()
                    ->first()
                : Customer::withTrashed()
                    ->where('phone', $phone)
                    ->lockForUpdate()
                    ->first();

            if (! $customer) {
                $customer = new Customer;
            } elseif ($customer->trashed()) {
                $customer->restore();
            }

            $customer->fill([
                'name' => trim($data['customer_name']),
                'phone' => $phone !== '' ? $phone : null,
                'address' => trim($data['address']),
            ])->save();

            $lockedInvoice->fill([
                'customer_id' => $customer->getKey(),
                'customer_name_snapshot' => trim($data['customer_name']),
                'customer_phone_snapshot' => $phone !== '' ? $phone : null,
                'customer_address_snapshot' => trim($data['address']),
                'invoice_date' => $data['invoice_date'],
                'trip_date' => $data['trip_date'],
                'subtotal' => $calculated['subtotal'],
                'discount_percent' => $calculated['discount_percent'],
                'discount_amount' => $calculated['discount_amount'],
                'total_price' => $calculated['total_price'],
                'deposit' => $calculated['deposit'],
                'balance_due' => $calculated['balance_due'],
                'status' => $calculated['status'],
                'notes' => $data['notes'] ?? null,
            ])->save();

            $lockedInvoice->items()->delete();
            $lockedInvoice->items()->createMany($calculated['items']);

            return $lockedInvoice;
        });

        $this->saveCompanyImages($request);

        $message = "Invoice {$updatedInvoice->invoice_no} updated successfully.";
        if ($request->expectsJson()) {
            return response()->json([
                'invoice_no' => $updatedInvoice->invoice_no,
                'message' => $message,
                'print' => false,
            ]);
        }

        return redirect()
            ->route('invoices.show', $updatedInvoice)
            ->with('status', $message);
    }

    public function destroy(Invoice $invoice)
    {
        $this->authorize('delete', $invoice);
        $invoice->delete();
        $invoiceNumber = (string) $invoice->getAttribute('invoice_no');

        return redirect()
            ->route('invoices.index')
            ->with('status', "Invoice {$invoiceNumber} moved to deleted history.");
    }

    private function editorView(?Invoice $invoice = null, bool $isEditing = false): View
    {
        $settings = Setting::query()->pluck('value', 'key')->all();

        return view('invoices.create', [
            'invoice' => $invoice,
            'isEditing' => $isEditing,
            'settings' => $settings,
            'defaultPolicy' => $settings['default_cancellation_policy'] ?? self::DEFAULT_POLICY,
        ]);
    }

    private function saveCompanyImages(StoreInvoiceRequest $request): void
    {
        $imageFields = [
            'logo_image' => 'company_logo',
            'seller_signature_image' => 'seller_signature_image',
        ];

        foreach ($imageFields as $field => $settingKey) {
            if ($request->hasFile($field)) {
                $path = $request->file($field)->store('company', 'public');
                $this->replaceSettingImage($settingKey, $path);
            }
        }

        $cropData = $request->input('khqr_crop_data');
        if (\is_string($cropData) && $cropData !== '') {
            $encodedImage = substr($cropData, \strlen('data:image/png;base64,'));
            $image = base64_decode($encodedImage, true);
            if ($image === false) {
                throw ValidationException::withMessages([
                    'khqr_crop_data' => 'The KHQR crop could not be decoded. Please crop it again.',
                ]);
            }

            $path = 'company/'.Str::uuid().'.png';
            Storage::disk('public')->put($path, $image);
            $this->replaceSettingImage('khqr_image', $path);
        } elseif ($request->hasFile('khqr_image')) {
            $path = $request->file('khqr_image')->store('company', 'public');
            $this->replaceSettingImage('khqr_image', $path);
        }
    }

    private function replaceSettingImage(string $key, string $path): void
    {
        $setting = Setting::query()->firstOrNew(['key' => $key]);
        $oldPath = $setting->getAttribute('value');
        $setting->setAttribute('value', $path);
        $setting->save();

        if (\is_string($oldPath) && $oldPath !== $path) {
            Storage::disk('public')->delete($oldPath);
        }
    }
}
