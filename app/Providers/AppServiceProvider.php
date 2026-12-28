<?php

namespace App\Providers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Seminar;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use App\Policies\PortalPolicy;
use App\Policies\PostPolicy;
use App\Policies\UserPolicy;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Carbon::setLocale('id');

        Gate::policy(StudyProgram::class, PortalPolicy::class);
        Gate::policy(Seminar::class, PortalPolicy::class);
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(Page::class, PortalPolicy::class);
        Gate::policy(Facility::class, PortalPolicy::class);
        Gate::policy(HeroSlide::class, PortalPolicy::class);
        Gate::policy(Testimonial::class, PortalPolicy::class);
        Gate::policy(SiteLink::class, PortalPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        RateLimiter::for('login', function (Request $request): Limit {
            $key = Str::lower((string) $request->input('email')).'|'.$request->ip();

            return Limit::perMinute(5)->by($key);
        });

        View::composer('components.footer', function ($view): void {
            $view->with('siteLinks', SiteLink::published()->orderBy('urutan')->get());
        });
    }
}