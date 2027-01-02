<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BusinessSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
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
        'footer_showrooms_title',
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

    /**
     * Resolve dynamic showrooms for the storefront footer and sitemap.
     * Falls back to active Branch records only when storefront_showrooms has never been configured.
     */
    public static function resolveShowrooms(): Collection
    {
        $raw = function_exists('get_setting') ? (string) get_setting('storefront_showrooms') : '';

        if ($raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return collect($decoded)
                    ->map(function ($item) {
                        if (!is_array($item)) {
                            return null;
                        }
                        $name = trim((string) ($item['name'] ?? ''));
                        $address = trim((string) ($item['address'] ?? ''));
                        $phone = trim((string) ($item['phone'] ?? ''));
                        $mapUrl = trim((string) ($item['map_url'] ?? ''));
                        if ($mapUrl !== '' && !preg_match('/^https?:\/\//i', $mapUrl)) {
                            $mapUrl = '';
                        }
                        if ($name === '' && $address === '') {
                            return null;
                        }
                        return (object) [
                            'name' => $name,
                            'address' => $address,
                            'phone' => $phone,
                            'map_url' => $mapUrl,
                        ];
                    })
                    ->filter()
                    ->values();
            }
        }

        try {
            return Branch::withoutGlobalScopes()
                ->where('status', 1)
                ->where('id', '!=', 1)
                ->orderBy('id', 'asc')
                ->get()
                ->map(fn ($branch) => (object) [
                    'name' => trim((string) ($branch->name ?? '')),
                    'address' => trim((string) ($branch->address ?? '')),
                    'phone' => trim((string) ($branch->phone ?? '')),
                    'map_url' => '',
                ])
                ->filter(fn ($s) => $s->name !== '' || $s->address !== '')
                ->values();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    public function index()
    {
        $settings = [];
        foreach ($this->allowedKeys as $key) {
            $settings[$key] = function_exists('get_setting') ? get_setting($key) : '';
        }

        $showrooms = static::resolveShowrooms()
            ->map(fn ($s) => [
                'name' => $s->name,
                'address' => $s->address,
                'phone' => $s->phone,
                'map_url' => $s->map_url,
            ])
            ->values()
            ->all();

        return view('backend.pages.setting.storefront', compact('settings', 'showrooms'));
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

        if ($request->boolean('showrooms_submitted')) {
            $rawShowrooms = $request->input('showrooms', []);
            $cleanShowrooms = [];
            if (is_array($rawShowrooms)) {
                foreach ($rawShowrooms as $row) {
                    if (!is_array($row)) {
                        continue;
                    }
                    $name = trim((string) ($row['name'] ?? ''));
                    $address = trim((string) ($row['address'] ?? ''));
                    $phone = trim((string) ($row['phone'] ?? ''));
                    $mapUrl = trim((string) ($row['map_url'] ?? ''));
                    if ($mapUrl !== '' && !preg_match('/^https?:\/\//i', $mapUrl)) {
                        $mapUrl = '';
                    }
                    if ($name === '' && $address === '') {
                        continue;
                    }
                    $cleanShowrooms[] = [
                        'name' => $name,
                        'address' => $address,
                        'phone' => $phone,
                        'map_url' => $mapUrl,
                    ];
                }
            }

            BusinessSetting::updateOrCreate(
                ['type' => 'storefront_showrooms'],
                ['value' => json_encode(array_values($cleanShowrooms), JSON_UNESCAPED_UNICODE)]
            );
        }

        Cache::flush();

        return back()->with('success', __('Storefront settings saved successfully! Frontend updated.'));
    }
}
