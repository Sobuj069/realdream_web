<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class StorefrontSettingController extends Controller
{
    private array $allowedKeys = [
        'site_tagline',
        'social_facebook',
        'social_instagram',
        'social_youtube',
        'delivery_charge_inside_dhaka',
        'delivery_charge_outside_dhaka',
        'delivery_note_text',
        'nav_category_limit',
        'footer_category_limit',
        'product_default_features',
        'delivery_return_policy_html',
        'hero_fallback_eyebrow',
        'hero_fallback_subtitle',
        'hero_fallback_button_text',
        'privacy_policy_content',
        'terms_service_content',
        'warranty_terms_content',
        'sitemap_note_content',
    ];

    public function index()
    {
        $settings = [];
        foreach ($this->allowedKeys as $key) {
            $settings[$key] = function_exists('get_setting') ? get_setting($key) : '';
        }

        return view('backend.pages.setting.storefront', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($this->allowedKeys as $key) {
            if ($request->has($key)) {
                $value = $request->input($key);
                if (in_array($key, ['delivery_charge_inside_dhaka', 'delivery_charge_outside_dhaka'], true)) {
                    $value = (string) max(0, (float) $value);
                } elseif (in_array($key, ['nav_category_limit', 'footer_category_limit'], true)) {
                    $value = (string) max(1, min(30, (int) $value));
                }

                BusinessSetting::updateOrCreate(
                    ['type' => $key],
                    ['value' => (string) ($value ?? '')]
                );
            }
        }

        Cache::flush();

        return back()->with('success', __('Storefront settings saved successfully! Frontend updated.'));
    }
}
