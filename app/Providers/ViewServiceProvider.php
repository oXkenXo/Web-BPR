<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\BranchService;
use App\Services\SettingService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

/**
 * Shares company/contact/social/navigation data with the header and footer
 * components on every PUBLIC request only (not admin/Filament).
 * Sourced once from SettingService's own cached lookup with config/bank.php
 * as fallback for any key an admin hasn't set yet.
 */
class ViewServiceProvider extends ServiceProvider
{
    public function boot(SettingService $settings, BranchService $branches): void
    {
        // Only register for public routes — skip Filament/admin requests
        if ($this->app->runningInConsole() || $this->isFilamentRequest()) {
            return;
        }

        View::composer(
            ['components.layout.header', 'components.layout.footer'],
            function ($view) use ($settings) {
                $view->with('company', [
                    'legal_name' => $settings->get('company_legal_name', config('bank.legal_name')),
                    'short_name' => $settings->get('company_short_name', config('bank.short_name')),
                    'phone' => $settings->get('company_phone', config('bank.contact.phone')),
                    'email' => $settings->get('company_email', config('bank.contact.email')),
                    'address' => $settings->get('company_address', config('bank.contact.address')),
                    'social' => config('bank.social'),
                    'navigation' => config('bank.navigation'),
                ]);
            }
        );

        View::composer(
            'components.layout.footer',
            fn ($view) => $view->with('headBranch', $branches->getAll()->first())
        );
    }

    private function isFilamentRequest(): bool
    {
        $path = request()->path();
        return str_starts_with($path, 'admin') || str_starts_with($path, 'filament');
    }
}
