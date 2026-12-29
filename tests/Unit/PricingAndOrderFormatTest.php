<?php

namespace Tests\Unit;

use App\Models\CableType;
use App\Models\ConfigurationSummary;
use App\Models\Connector;
use App\Models\Distributor;
use App\Models\OrderDetail;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class PricingAndOrderFormatTest extends TestCase
{
    public function test_pricing_breakdown_supports_default_and_custom_margin_rates(): void
    {
        $defaultPricing = ConfigurationSummary::pricingBreakdown('100.00', 0.34);
        $this->assertSame('100.00', $defaultPricing['distributor_price']);
        $this->assertSame('51.52', $defaultPricing['distributor_margin']);
        $this->assertSame('151.52', $defaultPricing['cable_price']);

        $customPricing = ConfigurationSummary::pricingBreakdown('100.00', 0.20);
        $this->assertSame('100.00', $customPricing['distributor_price']);
        $this->assertSame('25.00', $customPricing['distributor_margin']);
        $this->assertSame('125.00', $customPricing['cable_price']);

        $multiQtyPricing = ConfigurationSummary::pricingBreakdown('284.95', 0.34, 5);
        $this->assertSame('284.95', $multiQtyPricing['distributor_price']);
        $this->assertSame('146.80', $multiQtyPricing['distributor_margin']);
        $this->assertSame('431.75', $multiQtyPricing['cable_price']);
    }

    public function test_order_detail_formats_order_number_and_unit_list_price(): void
    {
        $summary = new ConfigurationSummary([
            'product_qty' => 2,
            'price' => '100.00',
            'cable_price' => '172.70',
        ]);

        $order = new OrderDetail([
            'cable_price' => '172.70',
        ]);
        $order->id = 1;
        $order->setRelation('configuration_summary', $summary);

        $this->assertSame('PCT-C0000001', $order->formatted_order_number);
        $this->assertSame('86.35', $order->unit_list_price);
        $this->assertSame('172.70', $order->cable_price);
        $this->assertSame('86.35', $summary->unit_list_price);
    }

    public function test_order_email_view_renders_updated_client_layout(): void
    {
        $cableType = new CableType(['name' => 'PFP600']);
        $cableType->id = 1;

        $leftConnector = new Connector(['name' => 'N-Male']);
        $leftPivot = new \stdClass();
        $leftPivot->part = 'NP-600';
        $leftCableType = clone $cableType;
        $leftCableType->pivot = $leftPivot;
        $leftConnector->setRelation('cableTypes', new Collection([$leftCableType]));

        $rightConnector = new Connector(['name' => 'N-Female']);
        $rightPivot = new \stdClass();
        $rightPivot->part = 'NJ-600';
        $rightCableType = clone $cableType;
        $rightCableType->pivot = $rightPivot;
        $rightConnector->setRelation('cableTypes', new Collection([$rightCableType]));

        $summary = new ConfigurationSummary([
            'part_number' => 'CBL-600-25FT-N1-N4',
            'cable_length' => '25',
            'measurement_unit' => 'ft',
            'cable_raw_length' => '25 ft',
            'product_qty' => '1',
            'cable_price' => '86.35',
        ]);
        $summary->setRelation('cableType', $cableType);
        $summary->setRelation('left_connector', $leftConnector);
        $summary->setRelation('right_connector', $rightConnector);

        $order = new OrderDetail([
            'first_name' => 'Aditya',
            'last_name' => 'Shah',
            'company_name' => 'PCTEL',
            'user_email' => 'aditya.shah@pctel.com',
            'phone_number' => '9109788791',
            'cable_price' => '86.35',
        ]);
        $order->id = 1;
        $order->setRelation('configuration_summary', $summary);

        $html = view('email.order-detail', [
            'orderDetail' => $order,
            'formatted_date' => 'Dec 21, 2026, 10:30 AM',
        ])->render();

        $this->assertStringContainsString('PCTEL Cable Configuration Order Details', $html);
        $this->assertStringContainsString('PCT-C0000001', $html);
        $this->assertStringContainsString('CBL-600-25FT-N1-N4', $html);
        $this->assertStringContainsString('PFP600', $html);
        $this->assertStringContainsString('N-Male (NP-600)', $html);
        $this->assertStringContainsString('N-Female (NJ-600)', $html);
        $this->assertStringContainsString('25 ft', $html);
        $this->assertStringContainsString('Order Quantity:', $html);
        $this->assertStringContainsString('List Price:', $html);
        $this->assertStringContainsString('Order Total:', $html);
        $this->assertStringContainsString('$86.35', $html);
        $this->assertStringContainsString('pctel-logo.png', $html);
    }

    public function test_config_summary_view_renders_updated_layout(): void
    {
        View::share('errors', new ViewErrorBag());

        $cableType = new CableType(['name' => 'PFP600', 'image' => 'pfp600.png']);
        $cableType->id = 1;

        $leftConnector = new Connector(['name' => 'N-Male']);
        $leftPivot = new \stdClass();
        $leftPivot->connector_part_image = 'n-male.png';
        $leftCableType = clone $cableType;
        $leftCableType->pivot = $leftPivot;
        $leftConnector->setRelation('cableTypes', new Collection([$leftCableType]));

        $rightConnector = new Connector(['name' => 'N-Female']);
        $rightPivot = new \stdClass();
        $rightPivot->connector_part_image = 'n-female.png';
        $rightCableType = clone $cableType;
        $rightCableType->pivot = $rightPivot;
        $rightConnector->setRelation('cableTypes', new Collection([$rightCableType]));

        $summary = new ConfigurationSummary([
            'unique_id' => 'test123',
            'part_number' => 'CBL-600-25FT-N1-N4',
            'cable_type_id' => 1,
            'connector_left_id' => 10,
            'connector_right_id' => 11,
            'cable_length' => '25',
            'measurement_unit' => 'ft',
            'cable_raw_length' => '25 ft',
            'product_qty' => 2,
            'price' => '114.00',
            'distributor_margin' => '58.70',
            'cable_price' => '172.70',
        ]);
        $summary->setRelation('cableType', $cableType);
        $summary->setRelation('left_connector', $leftConnector);
        $summary->setRelation('right_connector', $rightConnector);

        $distributor = new Distributor([
            'name' => 'DigiKey',
            'email' => 'digikey@example.com',
            'logo' => 'digikey.png',
            'is_enabled' => true,
        ]);
        $distributor->id = 1;

        $html = view('config-summary', [
            'config_summary' => $summary,
            'distributors' => new Collection([$distributor]),
        ])->render();

        $this->assertStringContainsString('PCTEL Cable Configuration Summary', $html);
        $this->assertStringContainsString('Part Number', $html);
        $this->assertStringContainsString('CBL-600-25FT-N1-N4', $html);
        $this->assertStringContainsString('List Price', $html);
        $this->assertStringContainsString('$86.35', $html);
        $this->assertStringContainsString('Cable Assembly Details:', $html);
        $this->assertStringContainsString('Cable Length:', $html);
        $this->assertStringContainsString('25 ft', $html);
        $this->assertStringContainsString('Order Quantity: 2', $html);
        $this->assertStringContainsString('Order Total: $172.70', $html);
        $this->assertStringContainsString('Choose a distributor', $html);
        $this->assertStringContainsString('id="submitOrderBtn"', $html);
        $this->assertStringNotContainsString('$114.00', $html);
        $this->assertStringNotContainsString('$58.70', $html);
    }
}
