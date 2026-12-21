<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;
    protected $table = "order_details";

    protected $fillable = [
        'first_name',
        'last_name',
        'company_name',
        'user_email',
        'phone_number',
        'configuration_summary_id',
        'distributor_id',
        'distributor_price',
        'distributor_margin',
        'cable_price',
    ];

    /**
     * Format stored order pricing or fall back to the linked configuration summary.
     */
    private function resolveFormattedPrice(mixed $storedValue, string $summaryAttribute): string
    {
        if ($storedValue !== null && $storedValue !== '') {
            return number_format((float) $storedValue, 2, '.', '');
        }

        return $this->configuration_summary?->{$summaryAttribute} ?? '0.00';
    }

    public function getDistributorPriceAttribute(mixed $value = null): string
    {
        return $this->resolveFormattedPrice($value, 'distributor_price');
    }

    public function getDistributorMarginAttribute(mixed $value = null): string
    {
        return $this->resolveFormattedPrice($value, 'distributor_margin');
    }

    public function getCablePriceAttribute(mixed $value = null): string
    {
        return $this->resolveFormattedPrice($value, 'cable_price');
    }

    /**
     * Format the order ID using the PCTEL order number pattern (e.g. PCT-C0000001).
     */
    public function getFormattedOrderNumberAttribute(): string
    {
        return 'PCT-C' . str_pad((string) ($this->id ?? 0), 7, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate the per-unit list price from the order total and quantity.
     */
    public function getUnitListPriceAttribute(): string
    {
        $qty = max(1, (int) ($this->configuration_summary?->product_qty ?? 1));
        $unitPrice = round(((float) $this->cable_price) / $qty, 2);

        return number_format($unitPrice, 2, '.', '');
    }

    public function configuration_summary(){
        return $this->belongsTo(ConfigurationSummary::class,'configuration_summary_id');
    }

    public function distributor(){
        return $this->belongsTo(Distributor::class,'distributor_id');
    }
}
