<?php



namespace App\Providers;


use App\Models\Testimonial;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;



class AppServiceProvider extends ServiceProvider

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

        Paginator::useBootstrap();
        View::composer('partials.testimonial-section', function ($view) {
            $view->with('testimonials', Testimonial::where('status', 1)->latest()->take(10)->get());
        });
    }
}
