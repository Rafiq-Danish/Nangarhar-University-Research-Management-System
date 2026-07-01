<?php

namespace App\Providers;

use App\Models\Contact;
use App\Models\PendingRegistration;
use App\Models\pendingResearch;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Paginator::useBootstrap();
        
        View::composer('*', function ($view) {
            $pendingStudentCount = PendingRegistration::where('role_id', 3)->count(); // Students
            $pendingInstructorCount = PendingRegistration::where('role_id', 2)->count(); // Instructors
            $pendingResearchCount = pendingResearch::count();
            // message count
            $newcount = Contact::where('is_new', true)->count(); // New messages

            $view->with('pendingStudentCount', $pendingStudentCount);
            $view->with('pendingInstructorCount', $pendingInstructorCount);
            $view->with('newcount', $newcount);
            $view->with('pendingResearchCount', $pendingResearchCount);

        });
    }
}
