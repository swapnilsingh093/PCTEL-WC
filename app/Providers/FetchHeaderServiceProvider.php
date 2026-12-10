<?php
 
namespace App\Providers;
 
use Illuminate\Support\ServiceProvider;
use App\Http\Controllers\HeaderController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
 
class FetchHeaderServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
 
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Share header data globally with all views
        // View::composer('', function ($view) {
        //     // Get data from session
        //     $headerContent = Session::get('header_content');
        //     $inlineCss = Session::get('inline_css');
        //     $cssLinks = Session::get('css_links');

        //     // Share these variables globally with all views
        //     $view->with(compact('headerContent', 'inlineCss', 'cssLinks'));
        // });
    }
}