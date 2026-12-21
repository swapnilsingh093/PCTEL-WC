<?php

namespace Tests\Unit;

use App\Models\CableType;
use App\Models\ConfigurationSummary;
use App\Models\Connector;
use App\Models\OrderDetail;
use Illuminate\Support\Collection;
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
}
