<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfigurationSummary extends Model
{
    use HasFactory;

    public const DISTRIBUTOR_MARGIN_RATE = 0.34;

    protected $table = 'configuration_summaries';

    protected $fillable = [
        'unique_id',
        'part_number',
        'series_left_id',
        'connector_left_id',
        'cable_type_id',
        'cable_id',
        'series_right_id',
        'connector_right_id',
        'cable_length',
        'measurement_unit',
        'product_qty',
        'price',
        'distributor_margin',
        'cable_price',
        'cable_raw_length',
    ];

    /**
     * Keep stored margin and customer cable price in sync with the base final cost.
     */
    protected static function booted(): void
    {
        static::saving(function (self $summary): void {
            if ($summary->price !== null && $summary->price !== '') {
                $pricing = self::pricingBreakdown($summary->price, null, $summary->product_qty);
                $summary->distributor_margin = $pricing['distributor_margin'];
                $summary->cable_price = $pricing['cable_price'];
            }
        });
    }

    /**
     * Resolve the active distributor margin rate (0..1) from Cost Management, falling back to 34%.
     */
    public static function distributorMarginRate(): float
    {
        try {
            $rawValue = ExtOhCostMulitplier::where('key', 'distributor_margin')->value('value');
        } catch (\Throwable) {
            return self::DISTRIBUTOR_MARGIN_RATE;
        }

        if ($rawValue !== null && $rawValue !== '' && is_numeric($rawValue)) {
            $percent = (float) $rawValue;
            if ($percent >= 0 && $percent < 100) {
                return round($percent / 100, 6);
            }
        }

        return self::DISTRIBUTOR_MARGIN_RATE;
    }

    /**
     * Return the active distributor margin as a percentage (e.g. 34.0).
     */
    public static function distributorMarginPercent(): float
    {
        return round(self::distributorMarginRate() * 100, 2);
    }

    /**
     * Compute distributor price, distributor margin, and customer cable price from the base final cost.
     *
     * @return array{distributor_price: string, distributor_margin: string, cable_price: string}
     */
    public static function pricingBreakdown(
        float|string $basePrice,
        ?float $marginRate = null,
        int|string|null $quantity = null
    ): array {
        $rate = $marginRate ?? self::distributorMarginRate();
        if ($rate < 0 || $rate >= 1) {
            $rate = self::DISTRIBUTOR_MARGIN_RATE;
        }

        $qty = max(1, (int) ($quantity ?? 1));
        $distributorPrice = round((float) $basePrice, 2);

        if ($qty > 1) {
            // Round unit list price first so Order Total always equals List Price * Order Quantity.
            $unitDistributorPrice = round($distributorPrice / $qty, 2);
            $unitCablePrice = round($unitDistributorPrice / (1 - $rate), 2);
            $cablePrice = round($unitCablePrice * $qty, 2);
        } else {
            $cablePrice = round($distributorPrice / (1 - $rate), 2);
        }

        $distributorMargin = round($cablePrice - $distributorPrice, 2);

        return [
            'distributor_price' => number_format($distributorPrice, 2, '.', ''),
            'distributor_margin' => number_format($distributorMargin, 2, '.', ''),
            'cable_price' => number_format($cablePrice, 2, '.', ''),
        ];
    }

    /**
     * Get the formatted distributor price (the base final cost).
     */
    public function getDistributorPriceAttribute(): string
    {
        return number_format((float) $this->price, 2, '.', '');
    }

    /**
     * Calculate the per-unit list price from the customer-facing cable price and quantity.
     */
    public function getUnitListPriceAttribute(): string
    {
        $qty = max(1, (int) ($this->product_qty ?? 1));
        $unitPrice = round(((float) $this->cable_price) / $qty, 2);

        return number_format($unitPrice, 2, '.', '');
    }

    /**
     * Get the customer-facing cable price including the 34% distributor margin.
     */
    public function getCablePriceAttribute(mixed $value = null): string
    {
        if ($value !== null && $value !== '') {
            return number_format((float) $value, 2, '.', '');
        }

        return self::pricingBreakdown($this->price)['cable_price'];
    }

    /**
     * Get the distributor margin amount derived from cable price minus distributor price.
     */
    public function getDistributorMarginAttribute(mixed $value = null): string
    {
        if ($value !== null && $value !== '') {
            return number_format((float) $value, 2, '.', '');
        }

        return self::pricingBreakdown($this->price)['distributor_margin'];
    }

    public function left_series(){
        return $this->belongsTo(Series::class,'series_left_id');
    }
    public function left_connector(){
        return $this->belongsTo(Connector::class,'connector_left_id');
    }
    public function cableType(){
        return $this->belongsTo(CableType::class,'cable_type_id');
    }
    public function right_series(){
        return $this->belongsTo(Series::class,'series_right_id');
    }
    public function right_connector(){
        return $this->belongsTo(Connector::class,'connector_right_id');
    }
}
