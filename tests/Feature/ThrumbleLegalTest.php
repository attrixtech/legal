<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Client;
use App\Models\LegalCase;
use App\Models\Hearing;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

class ThrumbleLegalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function getAdvocateUser(): User
    {
        return User::where('email', 'advocate@thrumble.legal')->firstOrFail();
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    public function test_advocate_can_login_and_view_dashboard(): void
    {
        $user = $this->getAdvocateUser();

        $response = $this->actingAs($user)->get('/');
        $response->assertStatus(200);
        $response->assertSee('thrumble.legal');
        $response->assertSee('Attrix Technologies');
        $response->assertSee('https://www.attrixtech.com');
        $response->assertSee('Infusionn Pvt. Ltd.');
        $response->assertSee('https://www.infusionn.in');
        $response->assertSee('Advocate Practice Overview');
        $response->assertSee("Today's Court Hearings", false);
    }

    public function test_client_crud_flow(): void
    {
        $user = $this->getAdvocateUser();

        $response = $this->actingAs($user)->post('/clients', [
            'name' => 'Test Client Corp',
            'client_type' => 'corporate',
            'phone' => '+91 99999 88888',
            'email' => 'testcorp@example.com',
            'status' => 'active',
        ]);

        $client = Client::where('name', 'Test Client Corp')->first();
        $this->assertNotNull($client);
        $response->assertRedirect(route('clients.show', $client->id));

        $this->actingAs($user)->get(route('clients.index'))->assertStatus(200)->assertSee('Test Client Corp');
    }

    public function test_case_creation_and_hearing_syncs_next_hearing_date(): void
    {
        $user = $this->getAdvocateUser();
        $client = Client::firstOrFail();

        $response = $this->actingAs($user)->post('/cases', [
            'case_title' => 'Sample Writ Petition Test',
            'client_id' => $client->id,
            'status' => 'active',
            'priority' => 'high',
            'total_agreed_fee' => 50000,
        ]);

        $case = LegalCase::where('case_title', 'Sample Writ Petition Test')->first();
        $this->assertNotNull($case);
        $this->assertStringStartsWith('TL-', $case->case_number);
        $response->assertRedirect(route('cases.show', $case->id));

        $nextDate = now()->addDays(10)->toDateString();
        $this->actingAs($user)->post('/hearings', [
            'case_id' => $case->id,
            'hearing_date' => $nextDate,
            'purpose' => 'Notice & Interim Stay',
            'status' => 'scheduled',
        ])->assertRedirect();

        $case->refresh();
        $this->assertEquals($nextDate, $case->next_hearing_date->toDateString());
    }

    public function test_invoice_and_payment_idempotency_and_balance_recalculation(): void
    {
        $user = $this->getAdvocateUser();
        $client = Client::firstOrFail();

        $this->actingAs($user)->post('/invoices', [
            'client_id' => $client->id,
            'title' => 'Retainer Test Fee',
            'fee_type' => 'retainer',
            'subtotal' => 20000,
            'tax_percentage' => 18,
            'discount_amount' => 0,
            'invoice_date' => now()->toDateString(),
        ]);

        $invoice = Invoice::where('title', 'Retainer Test Fee')->firstOrFail();
        $this->assertEquals(23600.00, (float) $invoice->total_amount);
        $this->assertEquals('unpaid', $invoice->status);

        $idempotencyKey = Str::random(32);

        // First payment
        $this->actingAs($user)->post('/payments', [
            'client_id' => $client->id,
            'invoice_id' => $invoice->id,
            'amount' => 10000,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'upi',
            'idempotency_key' => $idempotencyKey,
        ])->assertRedirect();

        // Duplicate submission with same idempotency key should NOT create a second payment
        $this->actingAs($user)->post('/payments', [
            'client_id' => $client->id,
            'invoice_id' => $invoice->id,
            'amount' => 10000,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'upi',
            'idempotency_key' => $idempotencyKey,
        ])->assertRedirect();

        $this->assertEquals(1, Payment::where('idempotency_key', $idempotencyKey)->count());

        $invoice->refresh();
        $this->assertEquals(10000.00, (float) $invoice->paid_amount);
        $this->assertEquals(13600.00, (float) $invoice->balance_amount);
        $this->assertEquals('partially_paid', $invoice->status);
    }

    public function test_all_primary_modules_and_reports_render_cleanly(): void
    {
        $user = $this->getAdvocateUser();

        $routes = [
            '/',
            '/clients',
            '/cases',
            '/hearings',
            '/tasks',
            '/documents',
            '/invoices',
            '/payments',
            '/expenses',
            '/calendar',
            '/reports',
            '/reports/cases',
            '/reports/clients',
            '/reports/hearings',
            '/reports/collections',
            '/reports/pending-payments',
            '/reports/expenses',
            '/reports/profit',
            '/settings',
        ];

        foreach ($routes as $url) {
            $this->actingAs($user)->get($url)->assertStatus(200);
        }

        // Test CSV export
        $csvResponse = $this->actingAs($user)->get('/reports/cases?export=excel');
        $csvResponse->assertStatus(200);
        $csvResponse->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
