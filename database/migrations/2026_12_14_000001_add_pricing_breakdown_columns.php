<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const DISTRIBUTOR_MARGIN_RATE = 0.34;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('configuration_summaries', function (Blueprint $table) {
            $table->decimal('distributor_margin', 10, 2)->nullable()->after('price');
            $table->decimal('cable_price', 10, 2)->nullable()->after('distributor_margin');
        });

        Schema::table('order_details', function (Blueprint $table) {
            $table->decimal('distributor_price', 10, 2)->nullable()->after('distributor_id');
            $table->decimal('distributor_margin', 10, 2)->nullable()->after('distributor_price');
            $table->decimal('cable_price', 10, 2)->nullable()->after('distributor_margin');
        });

        // Backfill existing configuration summaries so historical logs have full breakdown values.
        DB::table('configuration_summaries')
            ->select('id', 'price')
            ->orderBy('id')
            ->chunkById(100, function ($summaries) {
                foreach ($summaries as $summary) {
                    $distributorPrice = round((float) $summary->price, 2);
                    $cablePrice = round($distributorPrice / (1 - self::DISTRIBUTOR_MARGIN_RATE), 2);
                    $distributorMargin = round($cablePrice - $distributorPrice, 2);

                    DB::table('configuration_summaries')
                        ->where('id', $summary->id)
                        ->update([
                            'distributor_margin' => $distributorMargin,
                            'cable_price' => $cablePrice,
                        ]);
                }
            });

        // Backfill existing order details from their linked configuration summaries.
        DB::table('order_details')
            ->join('configuration_summaries', 'order_details.configuration_summary_id', '=', 'configuration_summaries.id')
            ->select(
                'order_details.id',
                'configuration_summaries.price as base_price',
                'configuration_summaries.distributor_margin',
                'configuration_summaries.cable_price'
            )
            ->orderBy('order_details.id')
            ->chunkById(100, function ($orders) {
                foreach ($orders as $order) {
                    $distributorPrice = round((float) $order->base_price, 2);
                    $cablePrice = $order->cable_price !== null
                        ? round((float) $order->cable_price, 2)
                        : round($distributorPrice / (1 - self::DISTRIBUTOR_MARGIN_RATE), 2);
                    $distributorMargin = $order->distributor_margin !== null
                        ? round((float) $order->distributor_margin, 2)
                        : round($cablePrice - $distributorPrice, 2);

                    DB::table('order_details')
                        ->where('id', $order->id)
                        ->update([
                            'distributor_price' => $distributorPrice,
                            'distributor_margin' => $distributorMargin,
                            'cable_price' => $cablePrice,
                        ]);
                }
            }, 'order_details.id', 'id');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn(['distributor_price', 'distributor_margin', 'cable_price']);
        });

        Schema::table('configuration_summaries', function (Blueprint $table) {
            $table->dropColumn(['distributor_margin', 'cable_price']);
        });
    }
};
