<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class CompanySettingSeeder extends Seeder
{
    /**
     * Turns the footer's previously-hardcoded company info into real,
     * CMS-editable rows (key/value pairs consumed by ViewServiceProvider).
     * config/bank.php keeps the same values as a fallback if these rows
     * are ever deleted.
     */
    public function run(): void
    {
        $defaults = [
            'company_legal_name' => 'PT. BPR Kerta Raharja (Perseroda)',
            'company_logo' => config('bank.logo'),
            'company_phone' => config('bank.contact.phone'),
            'company_email' => config('bank.contact.email'),
            'company_address' => config('bank.contact.address'),
            'company_social_facebook' => config('bank.social.facebook'),
            'company_social_instagram' => config('bank.social.instagram'),
            'company_social_whatsapp' => config('bank.social.whatsapp'),
            'company_social_youtube' => config('bank.social.youtube'),
            'company_social_tiktok' => config('bank.social.tiktok'),
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
