<?php
namespace App\Providers;

use App\Models\Faq;
use App\Models\Product;
use App\Models\Service;
use App\Models\Team;
use App\Models\Testimonials;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('*', function ($view) {

            $footerServices = Service::where('status', 1)
                ->latest()
                ->take(7)
                ->get();

            $view->with('footerServices', $footerServices);

            $products = Product::with('category')
                ->where('status', 1)
                ->orderBy('created_at', 'asc')
                ->get();
            $testimonials = Testimonials::latest()->get();
            $faqs         = Faq::latest()->get();
            $services     = Service::where('status', 1)->get();

            $teams = Team::where('status', 1)
                ->latest()
                ->get();

            $view->with('products', $products);
            $view->with('testimonials', $testimonials);
            $view->with('faqs', $faqs);
            $view->with('services', $services);
            $view->with('teams', $teams);
        });

    }
}
