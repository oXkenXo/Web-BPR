<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\BranchService;
use App\Services\SettingService;
use Illuminate\Support\Facades\Storage;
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
                    'logo' => $this->resolveLogoUrl($settings->get('company_logo', config('bank.logo'))),
                    'phone' => $settings->get('company_phone', config('bank.contact.phone')),
                    'email' => $settings->get('company_email', config('bank.contact.email')),
                    'address' => $settings->get('company_address', config('bank.contact.address')),
                    'social' => [
                        'facebook' => $settings->get('company_social_facebook', config('bank.social.facebook')),
                        'instagram' => $settings->get('company_social_instagram', config('bank.social.instagram')),
                        'whatsapp' => $settings->get('company_social_whatsapp', config('bank.social.whatsapp')),
                        'youtube' => $settings->get('company_social_youtube', config('bank.social.youtube')),
                        'tiktok' => $settings->get('company_social_tiktok', config('bank.social.tiktok')),
                        'twitter' => $settings->get('company_social_twitter', config('bank.social.twitter')),
                    ],
                    'navigation' => config('bank.navigation'),
                    'bds_pay_playstore_url' => $settings->get('bds_pay_playstore_url', config('bank.apps.bds_pay_playstore_url')),
                    'bpr_kr_playstore_url' => $settings->get('bpr_kr_playstore_url', config('bank.apps.bpr_kr_playstore_url')),
                    'footer_map_iframe' => $settings->get('footer_map_iframe', config('bank.footer.map_iframe')),
                    'footer_regulatory_text' => $settings->get('footer_regulatory_text', config('bank.footer.regulatory_text')),
                    'footer_copyright_text' => $settings->get('footer_copyright_text', config('bank.footer.copyright_text')),
                ]);
            }
        );

        View::composer(
            'components.layout.footer',
            function ($view) use ($branches) {
                $view->with('headBranch', $branches->getAll()->first());
                $view->with('regulatoryBadges', app(\App\Services\RegulatoryBadgeService::class)->getActive());
                $view->with('footerLinks', \App\Models\FooterLink::where('is_active', true)->orderBy('sort_order')->get());
            }
        );
    }

    private function isFilamentRequest(): bool
    {
        $path = request()->path();
        return str_starts_with($path, 'admin') || str_starts_with($path, 'filament');
    }

    /**
     * The Setting value is either a literal public/ path (the default,
     * e.g. "/images/logo-burung.webp") or a path relative to the 'public'
     * disk from a Filament FileUpload (e.g. "company/xxxx.png"). Only the
     * latter needs resolving through Storage.
     */
    private function resolveLogoUrl(?string $value): string
    {
        if (empty($value)) {
            return asset('images/logo-burung.webp');
        }

        if (str_starts_with($value, 'http') || str_starts_with($value, '/')) {
            return $value;
        }

        return Storage::disk('public')->url($value);
    }
}
