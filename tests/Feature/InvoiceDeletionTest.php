<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceCommission;
use App\Models\InvoiceItem;
use App\Models\InvoiceNote;
use App\Models\InvoicePayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_voided_invoice_with_related_records_can_be_deleted(): void
    {
        $user = User::factory()->create(['role' => 'super_admin']);

        $customer = Customer::create([
            'type' => 'company',
            'name' => 'مشتری تست',
        ]);

        $invoice = Invoice::create([
            'customer_id' => $customer->id,
            'document_number' => 'TEST-1001',
            'type' => 'invoice',
            'issue_date' => now()->toDateString(),
            'status' => 'voided',
            'is_formal' => true,
        ]);

        InvoiceItem::create([
            'invoice_id' => $invoice->id,
            'description' => 'کالای تست',
            'quantity' => 1,
            'unit_price' => 100,
        ]);

        InvoiceNote::create([
            'invoice_id' => $invoice->id,
            'description' => 'یادداشت تست',
        ]);

        InvoicePayment::create([
            'invoice_id' => $invoice->id,
            'amount' => 100,
            'payment_date' => now()->toDateString(),
            'method' => 'cash',
        ]);

        InvoiceCommission::create([
            'invoice_id' => $invoice->id,
            'recipient_type' => 'user',
            'user_id' => $user->id,
            'percentage' => 10,
            'amount' => 10,
            'created_by' => $user->id,
        ]);

        $convertedInvoice = Invoice::create([
            'customer_id' => $customer->id,
            'converted_from_id' => $invoice->id,
            'document_number' => 'TEST-1002',
            'type' => 'invoice',
            'issue_date' => now()->toDateString(),
            'status' => 'valid',
            'is_formal' => true,
        ]);

        $response = $this->actingAs($user)->delete(route('admin.invoices.destroy', $invoice));

        $response->assertRedirect(route('admin.invoices.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('invoices', ['id' => $invoice->id]);
        $this->assertDatabaseMissing('invoice_items', ['invoice_id' => $invoice->id]);
        $this->assertDatabaseMissing('invoice_notes', ['invoice_id' => $invoice->id]);
        $this->assertDatabaseMissing('invoice_payments', ['invoice_id' => $invoice->id]);
        $this->assertDatabaseMissing('invoice_commissions', ['invoice_id' => $invoice->id]);
        $this->assertDatabaseHas('invoices', [
            'id' => $convertedInvoice->id,
            'converted_from_id' => null,
        ]);
    }

    public function test_valid_invoice_cannot_be_deleted(): void
    {
        $user = User::factory()->create(['role' => 'super_admin']);

        $customer = Customer::create([
            'type' => 'company',
            'name' => 'مشتری تست',
        ]);

        $invoice = Invoice::create([
            'customer_id' => $customer->id,
            'document_number' => 'TEST-1003',
            'type' => 'invoice',
            'issue_date' => now()->toDateString(),
            'status' => 'valid',
            'is_formal' => true,
        ]);

        $response = $this->actingAs($user)->delete(route('admin.invoices.destroy', $invoice));

        $response->assertSessionHasErrors('invoice');
        $this->assertDatabaseHas('invoices', ['id' => $invoice->id]);
    }
}
