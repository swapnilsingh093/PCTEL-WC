<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HeaderController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\RGCableController;
use App\Http\Controllers\CableController;
use App\Http\Controllers\SeriesController;
use App\Http\Controllers\ConnectorController;
use App\Http\Controllers\HeatShrinkController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\CostMultiplier;
use App\Http\Controllers\LogsController;

Route::get('/test', [HeaderController::class, 'fetchHeader']);
Route::get('/testing', [FooterController::class, 'fetchFooter']);

Auth::routes();
//user dashboard


// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home.index');

Route::get('/admin', function () {
    return redirect()->route('login'); 
});
Route::get('/check-auth', function () {
	dd(\Auth::user());
    return auth()->check() ? 'Logged in as user ID: ' . auth()->id() : 'Not logged in';
});
Route::get('/phpinfo', function () {
    phpinfo();
});

Route::group(['prefix' => 'admin','middleware' => ['role:admin','disablepreventback']],function () {
//Route::group(['prefix' => 'admin','middleware' => ['disablepreventback']],function () {
    Route::group(['prefix'=>'cables'],function (){
        Route::get('/', [CableController::class, 'index'])->name('cables.index');
        Route::get('/create', [CableController::class, 'create'])->name('cables.create');
        Route::post('/store', [CableController::class, 'store'])->name('cables.store');
        Route::get('/edit/{id}', [CableController::class, 'edit'])->name('cables.edit');
        Route::post('/update', [CableController::class, 'update'])->name('cables.update');
        Route::delete('/delete/{id}', [CableController::class, 'destroy'])->name('cables.destroy');
    });

    Route::group(['prefix'=>'cable-type'],function (){
        Route::get('/', [CableController::class, 'type_index'])->name('cable_types.index');
        Route::get('/create', [CableController::class, 'type_create'])->name('cable_types.create');
        Route::post('/store', [CableController::class, 'type_store'])->name('cable_types.store');
        Route::get('/edit/{id}', [CableController::class, 'type_edit'])->name('cable_types.edit');
        Route::post('/update', [CableController::class, 'type_update'])->name('cable_types.update');
        Route::delete('/delete/{id}', [CableController::class, 'type_destroy'])->name('cable_types.destroy');
    });

    Route::group(['prefix'=>'heat-shrink'],function (){
        Route::get('/', [HeatShrinkController::class, 'index'])->name('heat_shrink.index');
        Route::get('/create', [HeatShrinkController::class, 'create'])->name('heat_shrink.create');
        Route::post('/store', [HeatShrinkController::class, 'store'])->name('heat_shrink.store');
        Route::get('/edit/{id}', [HeatShrinkController::class, 'edit'])->name('heat_shrink.edit');
        Route::post('/update', [HeatShrinkController::class, 'update'])->name('heat_shrink.update');
        Route::delete('/delete/{id}', [HeatShrinkController::class, 'destroy'])->name('heat_shrink.destroy');
    });

    Route::group(['prefix' => 'distributors'], function () {
        Route::get('/', [DistributorController::class, 'index'])->name('distributors.index');
        Route::get('/create', [DistributorController::class, 'create'])->name('distributors.create');
        Route::post('/store', [DistributorController::class, 'store'])->name('distributors.store');
        Route::get('/edit/{id}', [DistributorController::class, 'edit'])->name('distributors.edit');
        Route::post('/update', [DistributorController::class, 'update'])->name('distributors.update');
        Route::post('/{id}/toggle', [DistributorController::class, 'toggle'])->name('distributors.toggle');
        Route::delete('/delete/{id}', [DistributorController::class, 'destroy'])->name('distributors.destroy');
    });

    Route::group(['prefix' => 'series'],function(){
        Route::get('/',[SeriesController::class,'index'])->name('series.index');
        Route::get('/create',[SeriesController::class,'create'])->name('series.create');
        Route::post('/store',[SeriesController::class,'store'])->name('series.store');
        Route::delete('/destroy/{id}',[SeriesController::class,'destroy'])->name('series.destroy');
        Route::get('/edit/{id}',[SeriesController::class,'edit'])->name('series.edit');
        Route::post('/update',[SeriesController::class,'update'])->name('series.update');
    });

    Route::group(['prefix' => 'connector'],function(){
        Route::get('/', [ConnectorController::class, 'index'])->name('connector.index');
        Route::get('/create', [ConnectorController::class, 'create'])->name('connector.create');
        Route::post('/store', [ConnectorController::class, 'store'])->name('connector.store');
        Route::delete('/delete/{id}', [ConnectorController::class, 'destroy'])->name('connector.destroy');
        Route::get('/show/{id}', [ConnectorController::class, 'show'])->name('connector.show');
        Route::get('/edit/{id}', [ConnectorController::class, 'edit'])->name('connector.edit');
        Route::post('/update', [ConnectorController::class, 'update'])->name('connector.update');

        //connector-cable
        Route::get('/connector-cable/{id}', [ConnectorController::class, 'connector_cable_index'])->name('connector_cable.index');
        Route::get('/connector-cable/create/{id}', [ConnectorController::class, 'connector_cable_create'])->name('connector_cable.create');
        Route::post('/connector-cable/store', [ConnectorController::class, 'connector_cable_store'])->name('connector_cable.store');
        Route::delete('/connector-cable/destroy/{connector_id}/{cable_id}', [ConnectorController::class, 'connector_cable_destroy'])->name('connector_cable.destroy');
        Route::get('/connector-cable/edit/{id}/{cable_id}', [ConnectorController::class, 'connector_cable_edit'])->name('connector_cable.edit');
        Route::post('/connector-cable/update', [ConnectorController::class, 'connector_cable_update'])->name('connector_cable.update');
    });
     Route::group(['prefix' => 'logs'],function(){
        Route::get('/', [LogsController::class, 'index'])->name('logs.index');
		Route::get('show/{id}', [LogsController::class, 'detail'])->name('logs.show');
    });
        
    Route::group(['prefix' => 'cost-multiplier'],function(){
        Route::get('/', [CostMultiplier::class, 'index'])->name('cost_multiplier.index');
        Route::get('/edit/{id}', [CostMultiplier::class, 'edit'])->name('cost_multiplier.edit');
        Route::post('/update', [CostMultiplier::class, 'update'])->name('cost_multiplier.update');
			 
		Route::group(['prefix' => 'stripping'],function(){
				Route::get('/', [CostMultiplier::class, 'stripping_index'])->name('cost_multiplier.stripping-index');
				Route::get('/edit/{id}', [CostMultiplier::class, 'stripping_edit'])->name('cost_multiplier.stripping-edit');
				Route::post('/update', [CostMultiplier::class, 'stripping_update'])->name('cost_multiplier.stripping-update');
		});
		
		Route::group(['prefix' => 'cutting'],function(){
				Route::get('/', [CostMultiplier::class, 'cutting_index'])->name('cost_multiplier.cutting-index');
				Route::get('/create', [CostMultiplier::class, 'cutting_create'])->name('cost_multiplier.cutting-create');
				Route::post('/store', [CostMultiplier::class, 'cutting_store'])->name('cost_multiplier.cutting-store');
				Route::get('/edit/{id}', [CostMultiplier::class, 'cutting_edit'])->name('cost_multiplier.cutting-edit');
				Route::get('/delete/{id}', [CostMultiplier::class, 'cutting_delete'])->name('cost_multiplier.cutting-delete');
				Route::post('/update', [CostMultiplier::class, 'cutting_update'])->name('cost_multiplier.cutting-update');
		});
    });

    Route::resource('users', UserController::class);
   // Route::middleware([EnsureFrontendRequestsAreStateful::class])->get('/dashboard', function () {
    //    return view('dashboard');
    //});

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

});

//user dashboard
Route::get('/', [HomeController::class, 'index'])->name('user.home');
Route::get('/cable-connector-series', [HomeController::class, 'cableConnectorSeries'])->name('cable.connectorSeries');
Route::get('/connector-cables-types', [HomeController::class, 'connectorCableTypes'])->name('connectors.cabletypes');
Route::get('/series-cable-connectors', [HomeController::class, 'seriesCableConnectors'])->name('series.cableConnectors');
Route::post('/user-configuration-summary', [HomeController::class, 'userConfigurationSummary'])->name('user.Configsummary');
Route::get('/config-summary/{id}', [HomeController::class, 'configSummary'])->name('config.summary');
Route::post('/user-submit-order', [HomeController::class, 'userSubmitOrder'])->name('user.submit.order');

Route::get('/thank-you', [HomeController::class, 'thankyou'])->name('user.thank_you');

// If route not found
Route::fallback([HomeController::class, 'unknownURL']);
