<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\BranchService;
use App\Services\SettingService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

/**
 * Shares company/contact/social/navigation data with the header and footer
 * components on every request, sourced once from SettingService's own cached
 * lookup (see App\Services\SettingService) with config/bank.php as fallback
 * for any key an admin hasn't set yet. Neither the header nor the footer
 * component queries Settings directly — this composer is the single place
 * that does. Register it in bootstrap/providers.php.
 */
class ViewServiceProvider extends ServiceProvider
{
    public function boot(SettingService $settings, BranchService $branches): void
    {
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
}
