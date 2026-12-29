<?php

namespace Tests\Feature;

use App\Models\ConfigurationSummary;
use App\Models\Distributor;
use App\Models\OrderDetail;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DistributorOrderTest extends TestCase
{
    use DatabaseTransactions;

    public function test_enabled_distributors_render_above_submit_button_on_config_summary(): void
    {
        $summary = ConfigurationSummary::firstOrFail();

        $enabledDistributor = Distributor::create([
            'name' => 'Alpha Electronics',
            'email' => 'alpha-test@example.com',
            'logo' => 'alpha.png',
            'is_enabled' => true,
        ]);

        $disabledDistributor = Distributor::create([
            'name' => 'Hidden Distributor',
            'email' => 'hidden-test@example.com',
            'logo' => 'hidden.png',
            'is_enabled' => false,
        ]);

        $response = $this->get(route('config.summary', ['id' => $summary->unique_id]));

        $response->assertStatus(200);
        $response->assertSee($enabledDistributor->name);
        $response->assertSee('Choose a distributor');
        $response->assertSee('Choose a distributor, then submit to begin an order. The selected distributor will receive this configuration.');
        $response->assertSee('id="modalRepresentativeName">A PCTEL</span>', false);
        $response->assertDontSee($disabledDistributor->name);

        $content = $response->getContent();
        $this->assertMatchesRegularExpression('/id="submitOrderBtn"[^>]*\bdisabled\b/s', $content);
        $distributorPos = strpos($content, $enabledDistributor->name);
        $buttonPos = strpos($content, 'id="submitOrderBtn"');
        $this->assertNotFalse($distributorPos);
        $this->assertNotFalse($buttonPos);
        $this->assertLessThan($buttonPos, $distributorPos);
    }

    public function test_order_submission_requires_distributor_when_enabled_distributors_exist(): void
    {
        $summary = ConfigurationSummary::firstOrFail();

        Distributor::create([
            'name' => 'Alpha Electronics',
            'email' => 'alpha-test@example.com',
            'logo' => 'alpha.png',
            'is_enabled' => true,
        ]);

        $response = $this->from(route('config.summary', ['id' => $summary->unique_id]))
            ->post(route('user.submit.order'), [
                'config_summary_id' => $summary->unique_id,
                'first_name' => 'Swapnil',
                'last_name' => 'Tester',
                'company_name' => 'Test Corp',
                'user_email' => 'customer@example.com',
                'phone_number' => '1234567890',
            ]);

        $response->assertSessionHasErrors('distributor_id');
        $this->assertEmpty(app('mailer')->getSymfonyTransport()->messages());
    }

    public function test_order_submission_sends_email_to_selected_distributor(): void
    {
        $baseSummary = ConfigurationSummary::firstOrFail();
        $summary = $baseSummary->replicate();
        $summary->unique_id = uniqid('test_order_', true);
        $summary->price = '100.00';
        $summary->distributor_margin = '51.52';
        $summary->cable_price = '151.52';
        $summary->save();

        $distributor = Distributor::create([
            'name' => 'DigiKey Test',
            'email' => 'orders-digikey@example.com',
            'logo' => 'digikey.png',
            'is_enabled' => true,
        ]);

        $response = $this->post(route('user.submit.order'), [
            'config_summary_id' => $summary->unique_id,
            'distributor_id' => $distributor->id,
            'first_name' => 'Swapnil',
            'last_name' => 'Tester',
            'company_name' => 'Test Corp',
            'user_email' => 'customer@example.com',
            'phone_number' => '1234567890',
        ]);

        $response->assertRedirect(route('user.thank_you'));

        $order = OrderDetail::where('user_email', 'customer@example.com')
            ->where('distributor_id', $distributor->id)
            ->first();
        $this->assertNotNull($order);
        $this->assertSame('100.00', number_format((float) $order->getRawOriginal('distributor_price'), 2, '.', ''));
        $this->assertSame('51.52', number_format((float) $order->getRawOriginal('distributor_margin'), 2, '.', ''));
        $this->assertSame('151.52', number_format((float) $order->getRawOriginal('cable_price'), 2, '.', ''));

        $messages = app('mailer')->getSymfonyTransport()->messages();
        $this->assertCount(1, $messages);

        $sentEmail = $messages[0]->getOriginalMessage();
        $toAddresses = array_map(fn ($addr) => $addr->getAddress(), $sentEmail->getTo());
        $this->assertSame(['orders-digikey@example.com'], $toAddresses);
        $this->assertSame('PCTEL Cable Configurator Order # ' . $order->formatted_order_number, $sentEmail->getSubject());

        $htmlBody = $sentEmail->getHtmlBody();
        $this->assertStringContainsString('PCTEL Cable Configuration Order Details', $htmlBody);
        $this->assertStringContainsString($order->formatted_order_number, $htmlBody);
        $this->assertStringContainsString('PO Part #:', $htmlBody);
        $this->assertStringContainsString('Order Quantity:', $htmlBody);
        $this->assertStringContainsString('List Price:', $htmlBody);
        $this->assertStringContainsString('Order Total:', $htmlBody);
        $this->assertStringContainsString('$151.52', $htmlBody);
        $this->assertStringContainsString('pctel-logo.png', $htmlBody);
    }

    public function test_config_summary_displays_only_cable_price_with_distributor_margin(): void
    {
        $baseSummary = ConfigurationSummary::firstOrFail();

        $summary = $baseSummary->replicate();
        $summary->unique_id = uniqid('test_', true);
        $summary->price = '100.00';
        $summary->save();

        $this->assertSame('100.00', $summary->distributor_price);
        $this->assertSame('151.52', $summary->cable_price);
        $this->assertSame('51.52', $summary->distributor_margin);

        $response = $this->get(route('config.summary', ['id' => $summary->unique_id]));

        $response->assertStatus(200);
        $response->assertSee('Part Number');
        $response->assertSee('List Price');
        $response->assertSee('Cable Assembly Details:');
        $response->assertSee('Cable Length:');
        $response->assertSee('Order Quantity: ' . $summary->product_qty);
        $response->assertSee('Order Total: $151.52');
        $response->assertDontSee('$100.00');
        $response->assertDontSee('$51.52');
    }
}
