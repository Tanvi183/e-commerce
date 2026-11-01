<?php

namespace Tests\Feature;

use App\Models\Courierapi;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class QaRegressionTest extends TestCase
{
    use DatabaseTransactions;

    private function order(array $attributes = []): Order
    {
        $customer = Customer::create(['name' => 'QA', 'slug' => 'qa', 'phone' => '01700000000', 'password' => 'x', 'status' => 'active']);
        $order = Order::create(array_merge([
            'invoice_id' => Order::newInvoiceId(), 'amount' => 1000, 'shipping_charge' => 0, 'customer_id' => $customer->id,
            'order_status' => 1, 'payment_status' => 'pending', 'discount' => 0,
        ], $attributes));
        Shipping::create(['order_id' => $order->id, 'customer_id' => $customer->id, 'name' => 'QA Victim', 'phone' => '01700000000', 'address' => 'x', 'area' => 'x']);
        Payment::create(['order_id' => $order->id, 'customer_id' => $customer->id, 'payment_method' => 'cod', 'amount' => 0, 'payment_status' => 'pending']);

        return $order;
    }

    public function test_public_registration_is_closed(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_user_without_a_role_cannot_enter_admin(): void
    {
        $user = User::create(['name' => 'x', 'email' => uniqid('norole') . '@example.invalid', 'password' => bcrypt('x'), 'status' => 1]);

        $this->actingAs($user, 'admin')->get('/admin/customer/manage')->assertRedirect(route('login'));
    }

    public function test_guest_cannot_reach_popup_admin_or_cache_clear(): void
    {
        $this->get('/admin/popup')->assertRedirect();
        $this->get('/cc')->assertRedirect();
    }

    public function test_aamarpay_callback_cannot_mark_an_order_paid(): void
    {
        $order = $this->order();

        $this->get("/aamarpay/success?opt_a={$order->id}&status_code=2&pay_status=Successful");

        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_redx_webhook_requires_the_token(): void
    {
        $order = $this->order();
        // Reads the real token: this table may not roll back, so the test must not change it.
        $token = (string) Courierapi::where('type', 'redx')->value('token');
        $this->assertNotSame('wrong', $token);
        $payload = ['tracking_number' => 'T', 'invoice_number' => $order->invoice_id, 'status' => 'delivered'];

        $this->post('/api/redx/webhook', $payload)->assertUnauthorized();
        $this->post('/api/redx/webhook?token=wrong', $payload)->assertUnauthorized();
        $this->assertSame(1, (int) $order->fresh()->order_status);
    }

    public function test_stranger_cannot_read_order_success_page(): void
    {
        $this->get('/customer/order-success/' . $this->order()->id)->assertNotFound();
    }

    public function test_invoice_alone_does_not_reveal_customer_details(): void
    {
        $order = $this->order();

        $this->get('/api/v1/mobile/orders/track/' . $order->invoice_id)->assertOk()->assertDontSee('QA Victim');
    }

    public function test_unknown_category_returns_404(): void
    {
        $this->get('/category/does-not-exist')->assertNotFound();
    }

    public function test_revenue_is_recorded_once_and_reversed_on_cancel(): void
    {
        $order = $this->order();
        $sale = ['direction' => 'in', 'source' => 'sale', 'source_id' => $order->id, 'amount' => 1000];

        \App\Models\FundTransaction::create($sale);
        \App\Models\FundTransaction::create($sale);
        $this->assertEquals(1000, \App\Models\FundTransaction::saleNet($order->id));

        $order->update(['order_status' => 11]);
        $this->assertEquals(0, \App\Models\FundTransaction::saleNet($order->id));
    }
}
