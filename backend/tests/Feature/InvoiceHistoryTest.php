<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InvoiceHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_invoice_creation_persists_customer_items_and_server_calculations(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post(route('invoices.store'), $this->invoiceData());

        $invoice = Invoice::query()->with(['customer', 'items'])->firstOrFail();

        $response->assertRedirect(route('invoices.show', $invoice));
        $this->assertMatchesRegularExpression(
            '/^INV-26\/\d{7}$/',
            $invoice->invoice_no,
        );
        $this->assertSame('300.00', $invoice->subtotal);
        $this->assertSame('30.00', $invoice->discount_amount);
        $this->assertSame('270.00', $invoice->total_price);
        $this->assertSame('50.00', $invoice->deposit);
        $this->assertSame('220.00', $invoice->balance_due);
        $this->assertSame('partial', $invoice->status);
        $this->assertSame('Hot Eam', $invoice->customer->name);
        $this->assertSame('012345678', $invoice->customer->getAttribute('phone'));
        $this->assertSame('Phnom Penh', $invoice->customer->getAttribute('address'));
        $this->assertSame('300.00', $invoice->items->first()->amount);
        $this->assertDatabaseCount('customers', 1);
        $this->assertDatabaseCount('invoice_items', 1);

        $this->get(route('invoices.show', $invoice))
            ->assertOk()
            ->assertSee('Hot Eam')
            ->assertSee($invoice->invoice_no)
            ->assertSee(route('invoices.index'), false)
            ->assertSee('Back')
            ->assertSee('Print / Save PDF')
            ->assertSee('<title>Hot Eam - INV-26-0000001</title>', false);

        $this->get(route('invoices.index', ['search' => 'Hot Eam']))
            ->assertOk()
            ->assertSee($invoice->invoice_no)
            ->assertSee(route('invoices.edit', $invoice), false)
            ->assertSee('Update')
            ->assertSee('Delete')
            ->assertDontSee('>Print</a>', false);
        $this->get(route('customers.index'))
            ->assertOk()
            ->assertSee('Hot Eam')
            ->assertSee('012345678')
            ->assertSee('Phnom Penh');
        $this->get(route('customers.show', $invoice->customer))
            ->assertOk()
            ->assertSee('Past invoices')
            ->assertSee('220.00');
    }

    public function test_invoice_can_be_updated_from_prefilled_invoice_form(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('invoices.store'), $this->invoiceData())
            ->assertSessionHasNoErrors();
        $invoice = Invoice::query()->firstOrFail();

        $this->get(route('invoices.edit', $invoice))
            ->assertOk()
            ->assertSee('Update Invoice')
            ->assertSee('value="Hot Eam"', false)
            ->assertSee('value="50.00"', false)
            ->assertSee('name="_method" value="PATCH"', false)
            ->assertDontSee('class="invoice-fields" disabled', false);

        $data = $this->invoiceData();
        $data['customer_name'] = 'Updated Customer';
        $data['address'] = 'Siem Reap';
        $data['trip_date'] = '2026-12-20';
        $data['items'][0]['description'] = 'Updated tour';
        $data['items'][0]['qty'] = 2;
        $data['items'][0]['unit_price'] = '150.00';
        $data['discount_percent'] = '0.00';
        $data['deposit'] = '300.00';
        $data['notes'] = 'Updated notes';

        $invalidData = $data;
        $invalidData['deposit'] = '300.01';
        $this->patch(route('invoices.update', $invoice), $invalidData)
            ->assertSessionHasErrors('deposit');

        $data['_method'] = 'PATCH';
        $this->postJson(route('invoices.update', $invoice), $data)
            ->assertOk()
            ->assertJsonPath('invoice_no', $invoice->getAttribute('invoice_no'))
            ->assertJsonPath('message', "Invoice {$invoice->getAttribute('invoice_no')} updated successfully.");

        $invoice->refresh()->load(['customer', 'items']);
        $this->assertSame('INV-26/0000001', $invoice->getAttribute('invoice_no'));
        $this->assertSame('300.00', $invoice->getAttribute('deposit'));
        $this->assertSame('0.00', $invoice->getAttribute('balance_due'));
        $this->assertSame('paid', $invoice->getAttribute('status'));
        $this->assertSame('Updated Customer', $invoice->getAttribute('customer_name_snapshot'));
        $this->assertSame('Siem Reap', $invoice->getAttribute('customer_address_snapshot'));
        $this->assertSame('Updated Customer', $invoice->customer->name);
        $this->assertSame('Updated tour', $invoice->items->first()->description);
        $this->assertSame('300.00', $invoice->items->first()->amount);

        $this->get(route('invoices.edit', $invoice))
            ->assertOk()
            ->assertSee('value="300.00"', false)
            ->assertSee('Updated Customer');
    }

    public function test_saved_invoice_shows_success_alert_and_disables_another_save(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->followingRedirects()
            ->post(route('invoices.store'), $this->invoiceData());
        $invoice = Invoice::query()->firstOrFail();

        $response->assertOk()
            ->assertSee('save-success-dialog', false)
            ->assertSee('showModal()', false)
            ->assertSee('saved successfully.', false)
            ->assertSee('class="form-history-link"', false)
            ->assertSee('Go to Invoice History')
            ->assertSee('name="submit_action" value="save" disabled', false)
            ->assertSee('class="invoice-fields" disabled', false)
            ->assertDontSee('name="submit_action" value="print"', false);
        $this->assertDatabaseCount('invoices', 1);
    }

    public function test_json_invoice_save_returns_success_without_redirecting(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->postJson(route('invoices.store'), $this->invoiceData());
        $invoice = Invoice::query()->firstOrFail();

        $response->assertOk()
            ->assertJsonPath('invoice_no', $invoice->invoice_no)
            ->assertJsonPath('message', "Invoice {$invoice->invoice_no} saved successfully.")
            ->assertJsonPath('print', false);
        $this->assertDatabaseCount('invoices', 1);
    }

    public function test_json_print_action_marks_invoice_for_printing(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->invoiceData();
        $data['submit_action'] = 'print';

        $this->postJson(route('invoices.store'), $data)
            ->assertOk()
            ->assertJsonPath('print', true);
    }

    public function test_matching_phone_reuses_customer_and_invoice_numbers_increment(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->invoiceData();

        $this->post(route('invoices.store'), $data)->assertSessionHasNoErrors();
        $data['customer_name'] = 'Hot Eam Updated';
        $data['address'] = 'Siem Reap';
        $this->post(route('invoices.store'), $data)->assertSessionHasNoErrors();

        $invoices = Invoice::query()->with('customer')->orderBy('id')->get();

        $this->assertDatabaseCount('customers', 1);
        $this->assertSame('INV-26/0000001', $invoices[0]->invoice_no);
        $this->assertSame('INV-26/0000002', $invoices[1]->invoice_no);
        $this->assertSame('Hot Eam', $invoices[0]->customer_name_snapshot);
        $this->assertSame('Phnom Penh', $invoices[0]->customer_address_snapshot);
        $this->assertSame('Hot Eam Updated', $invoices[1]->customer->name);
    }

    public function test_customer_history_filters_by_balance_status_and_spending_range(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('invoices.store'), $this->invoiceData())
            ->assertSessionHasNoErrors();

        $paidInvoice = $this->invoiceData();
        $paidInvoice['customer_name'] = 'Paid Customer';
        $paidInvoice['phone'] = '098765432';
        $paidInvoice['deposit'] = '270.00';
        $this->post(route('invoices.store'), $paidInvoice)
            ->assertSessionHasNoErrors();

        $this->get(route('customers.index'))
            ->assertOk()
            ->assertSee('2 customers');

        $this->get(route('customers.index', ['balance_status' => 'has_balance']))
            ->assertOk()
            ->assertSee('Hot Eam')
            ->assertDontSee('Paid Customer');

        $this->get(route('customers.index', ['min_spent' => '250']))
            ->assertOk()
            ->assertSee('Hot Eam');

        $this->get(route('customers.index', ['max_spent' => '300']))
            ->assertOk()
            ->assertSee('Hot Eam');

        $this->get(route('customers.index', [
            'balance_status' => 'has_balance',
            'min_spent' => '250',
            'max_spent' => '300',
        ]))
            ->assertOk()
            ->assertSee('Hot Eam')
            ->assertDontSee('Paid Customer');

        $this->get(route('customers.index', [
            'balance_status' => 'fully_paid',
            'min_spent' => '250',
            'max_spent' => '300',
        ]))
            ->assertOk()
            ->assertSee('Paid Customer')
            ->assertDontSee('Hot Eam');

        $this->get(route('customers.index', [
            'min_spent' => '300',
            'max_spent' => '200',
        ]))
            ->assertOk()
            ->assertSee('Minimum total spent cannot exceed maximum total spent.');
    }

    public function test_invoice_and_customer_history_paginate_ten_records_and_keep_search_filters(): void
    {
        $this->actingAs(User::factory()->create());

        for ($index = 1; $index <= 11; $index++) {
            $data = $this->invoiceData();
            $data['customer_name'] = "Pagination Customer {$index}";
            $data['phone'] = \sprintf('012345%04d', $index);

            $this->post(route('invoices.store'), $data)->assertSessionHasNoErrors();
        }

        $this->get(route('invoices.index', ['search' => 'Pagination']))
            ->assertOk()
            ->assertSee('Showing 1–10 of 11')
            ->assertSee('Pagination Customer 11')
            ->assertDontSee('Pagination Customer 1</a>', false)
            ->assertSee('page=2', false);

        $this->get(route('invoices.index', ['search' => 'Pagination', 'page' => 2]))
            ->assertOk()
            ->assertSee('Showing 11–11 of 11')
            ->assertSee('Pagination Customer 1');

        $this->get(route('customers.index', ['search' => 'Pagination']))
            ->assertOk()
            ->assertSee('Showing 1–10 of 11')
            ->assertSee('Pagination Customer 11')
            ->assertDontSee('Pagination Customer 1</a>', false)
            ->assertSee('page=2', false);

        $this->get(route('customers.index', ['search' => 'Pagination', 'page' => 2]))
            ->assertOk()
            ->assertSee('Showing 11–11 of 11')
            ->assertSee('Pagination Customer 1');
    }

    public function test_invoice_history_requires_staff_login(): void
    {
        $this->get(route('invoices.index'))
            ->assertRedirect(route('login'));
    }

    public function test_invoice_create_shortcut_is_available_from_history_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('invoices.index'))
            ->assertOk()
            ->assertSee(route('invoices.create'), false)
            ->assertSee('Create Invoice')
            ->assertSee('YeaTra Explore · Invoice Generator')
            ->assertSee('Invoice history')
            ->assertSee('Customers')
            ->assertSee('Log out')
            ->assertSee('Show user information')
            ->assertSee($user->name)
            ->assertSee($user->username)
            ->assertSee(route('logout'), false)
            ->assertSee(route('profile.edit'), false);
    }

    public function test_cropped_khqr_is_saved_for_later_invoices(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $data = $this->invoiceData();
        $data['khqr_crop_data'] = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/rN8AAAAASUVORK5CYII=';

        $this->post(route('invoices.store'), $data)->assertSessionHasNoErrors();

        $path = Setting::query()->whereKey('khqr_image')->value('value');
        $this->assertIsString($path);
        Storage::disk('public')->assertExists($path);
    }

    private function invoiceData(): array
    {
        return [
            'customer_name' => 'Hot Eam',
            'phone' => '012345678',
            'address' => 'Phnom Penh',
            'invoice_date' => '2026-12-10',
            'trip_date' => '2026-12-15',
            'items' => [
                [
                    'description' => 'Phnom Kulen Private Group',
                    'qty' => 3,
                    'unit_price' => '100.00',
                ],
            ],
            'discount_percent' => '10.00',
            'deposit' => '50.00',
            'notes' => 'Cancellation policy',
            'submit_action' => 'save',
        ];
    }
}
