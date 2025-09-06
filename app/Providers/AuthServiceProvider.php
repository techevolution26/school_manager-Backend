<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider {
    /**
    * The model-to-policy mappings for the application.
    *
    * @var array<class-string, class-string>
    */
    protected $policies = [
        \App\Models\User::class => \App\Policies\UserPolicy::class,
        \App\Models\Tenant::class => \App\Policies\TenantPolicy::class,
        \App\Models\GradeLevel::class => \App\Policies\GradeLevelPolicy::class,
        \App\Models\SchoolClass::class => \App\Policies\ClassPolicy::class,
        \App\Models\Subject::class => \App\Policies\SubjectPolicy::class,
        \App\Models\Enrollment::class => \App\Policies\EnrollmentPolicy::class,
        \App\Models\Exam::class => \App\Policies\ExamPolicy::class,
        \App\Models\Payment::class => \App\Policies\PaymentPolicy::class,
        \App\Models\Invoice::class => \App\Policies\InvoicePolicy::class,
        \App\Models\ExamResult::class => \App\Policies\ExamResultPolicy::class,
        \App\Models\Teacher::class => \App\Policies\TeacherPolicy::class,

    ];

    /**
    * Register any authentication / authorization services.
    */

    public function boot(): void {
        $this->registerPolicies();

        //
    }
}
