@extends('backend.layouts.master')
@section('section-title', __('Website'))
@section('page-title', __('Storefront Dynamic Settings'))

@section('content')
<div class="row">
    <div class="col-lg-12">
        <form action="{{ route('storefront.settings.update') }}" method="POST">
            @csrf

            <!-- Our Showrooms (Multiple Dynamic Showrooms for Footer & Sitemap) -->
            <div class="card m-b-30 card_style">
                <div class="card-header bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between">
                    <h5 class="mb-0 font-weight-bold">
                        <i class="feather icon-map-pin mr-2 text-danger"></i>{{ __('Our Showrooms (Footer & Sitemap)') }}
                    </h5>
                    <button type="button" id="add-showroom-btn" class="btn btn-sm btn-primary font-weight-bold mt-2 mt-sm-0">
                        <i class="feather icon-plus mr-1"></i>{{ __('Add Showroom') }}
                    </button>
                </div>
                <div class="card-body">
                    <input type="hidden" name="showrooms_submitted" value="1">
                    <div class="form-group col-md-6 px-0">
                        <label class="font-weight-bold">{{ __('Footer Section Heading') }}</label>
                        <input type="text" name="footer_showrooms_title" class="form-control" value="{{ ($settings['footer_showrooms_title'] ?? '') !== '' ? $settings['footer_showrooms_title'] : 'OUR SHOWROOMS' }}" placeholder="OUR SHOWROOMS">
                    </div>

                    <div id="showrooms-container">
                        @php
                            $initialShowrooms = old('showrooms', $showrooms ?? []);
                            if (empty($initialShowrooms)) {
                                $initialShowrooms = [['name' => '', 'address' => '', 'phone' => '', 'map_url' => '']];
                            }
                        @endphp
                        @foreach($initialShowrooms as $idx => $showroom)
                            <div class="showroom-row border rounded p-3 mb-3 bg-light">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-weight-bold text-dark small showroom-number">{{ __('Showroom') }} #{{ $loop->iteration }}</span>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-secondary move-up-btn" title="{{ __('Move Up') }}">
                                            <i class="feather icon-arrow-up"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary move-down-btn" title="{{ __('Move Down') }}">
                                            <i class="feather icon-arrow-down"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger remove-showroom-btn" title="{{ __('Remove Showroom') }}">
                                            <i class="feather icon-trash-2"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-4 mb-md-0">
                                        <label class="font-weight-bold small">{{ __('Showroom Name') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="showrooms[{{ $idx }}][name]" class="form-control form-control-sm" value="{{ $showroom['name'] ?? '' }}" placeholder="e.g. Banani Showroom">
                                    </div>
                                    <div class="form-group col-md-4 mb-md-0">
                                        <label class="font-weight-bold small">{{ __('Address') }} <span class="text-danger">*</span></label>
                                        <textarea name="showrooms[{{ $idx }}][address]" class="form-control form-control-sm" rows="1" placeholder="e.g. House 12, Road 11, Banani, Dhaka">{{ $showroom['address'] ?? '' }}</textarea>
                                    </div>
                                    <div class="form-group col-md-2 mb-md-0">
                                        <label class="font-weight-bold small">{{ __('Phone (Optional)') }}</label>
                                        <input type="text" name="showrooms[{{ $idx }}][phone]" class="form-control form-control-sm" value="{{ $showroom['phone'] ?? '' }}" placeholder="017XXXXXXXX">
                                    </div>
                                    <div class="form-group col-md-2 mb-0">
                                        <label class="font-weight-bold small">{{ __('Map URL (Optional)') }}</label>
                                        <input type="url" name="showrooms[{{ $idx }}][map_url]" class="form-control form-control-sm" value="{{ $showroom['map_url'] ?? '' }}" placeholder="https://maps.google.com/...">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <small class="text-muted d-block mt-1">
                        {{ __('Add as many showrooms as you need. Empty rows are ignored on save. Click "Save All Storefront Settings" below to update the website footer.') }}
                    </small>
                </div>
            </div>

            <!-- Social Links & Branding -->
            <div class="card m-b-30 card_style">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 font-weight-bold"><i class="feather icon-share-2 mr-2 text-primary"></i>{{ __('Social Links & Brand Tagline') }}</h5>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">{{ __('Brand Tagline (Header/Footer)') }}</label>
                            <input type="text" name="site_tagline" class="form-control" value="{{ $settings['site_tagline'] ?? 'EXCLUSIVE COLLECTION' }}" placeholder="EXCLUSIVE COLLECTION">
                        </div>
                        <div class="form-group col-md-3">
                            <label class="font-weight-bold">{{ __('Header Menu Category Limit') }}</label>
                            <input type="number" name="nav_category_limit" min="1" max="30" class="form-control" value="{{ $settings['nav_category_limit'] ?: '8' }}">
                        </div>
                        <div class="form-group col-md-3">
                            <label class="font-weight-bold">{{ __('Footer Category Limit') }}</label>
                            <input type="number" name="footer_category_limit" min="1" max="30" class="form-control" value="{{ $settings['footer_category_limit'] ?: '10' }}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="font-weight-bold">{{ __('Facebook Page URL') }}</label>
                            <input type="url" name="social_facebook" class="form-control" value="{{ $settings['social_facebook'] ?? '' }}" placeholder="https://facebook.com/yourpage">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-bold">{{ __('Instagram Profile URL') }}</label>
                            <input type="url" name="social_instagram" class="form-control" value="{{ $settings['social_instagram'] ?? '' }}" placeholder="https://instagram.com/yourpage">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-bold">{{ __('YouTube Channel URL') }}</label>
                            <input type="url" name="social_youtube" class="form-control" value="{{ $settings['social_youtube'] ?? '' }}" placeholder="https://youtube.com/@yourchannel">
                        </div>
                    </div>
                    <small class="text-muted">{{ __('Leave any social URL empty to hide that icon automatically on the website footer.') }}</small>
                </div>
            </div>

            <!-- Delivery Charges & Product Page Texts -->
            <div class="card m-b-30 card_style">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 font-weight-bold"><i class="feather icon-truck mr-2 text-success"></i>{{ __('Delivery Charges & Product Highlights') }}</h5>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="font-weight-bold">{{ __('Inside Dhaka Delivery Charge (TK)') }}</label>
                            <input type="number" step="any" min="0" name="delivery_charge_inside_dhaka" class="form-control" value="{{ $settings['delivery_charge_inside_dhaka'] !== '' ? $settings['delivery_charge_inside_dhaka'] : '100' }}">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-bold">{{ __('Outside Dhaka Delivery Charge (TK)') }}</label>
                            <input type="number" step="any" min="0" name="delivery_charge_outside_dhaka" class="form-control" value="{{ $settings['delivery_charge_outside_dhaka'] !== '' ? $settings['delivery_charge_outside_dhaka'] : '150' }}">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-bold">{{ __('Product Page Delivery Note') }}</label>
                            <input type="text" name="delivery_note_text" class="form-control" value="{{ $settings['delivery_note_text'] ?: 'Delivery 1-3 Day, Payment In Cash' }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">{{ __('Product Details Bullet Highlights (1 per line)') }}</label>
                        <textarea name="product_default_features" class="form-control" rows="4" placeholder="100% Authentic & Quality Checked Product">{{ $settings['product_default_features'] ?? '' }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">{{ __('Product Details "Delivery & Return Policy" Tab (HTML allowed)') }}</label>
                        <textarea name="delivery_return_policy_html" class="form-control" rows="4">{{ $settings['delivery_return_policy_html'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Fallback Hero (when no banner uploaded) -->
            <div class="card m-b-30 card_style">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 font-weight-bold"><i class="feather icon-layout mr-2 text-info"></i>{{ __('Fallback Hero Content (shown only when no hero banner exists)') }}</h5>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="font-weight-bold">{{ __('Top Label / Eyebrow') }}</label>
                            <input type="text" name="hero_fallback_eyebrow" class="form-control" value="{{ $settings['hero_fallback_eyebrow'] ?: 'NEW SEASON ARRIVALS' }}">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-bold">{{ __('Subtitle') }}</label>
                            <input type="text" name="hero_fallback_subtitle" class="form-control" value="{{ $settings['hero_fallback_subtitle'] ?? '' }}">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-bold">{{ __('Button Text') }}</label>
                            <input type="text" name="hero_fallback_button_text" class="form-control" value="{{ $settings['hero_fallback_button_text'] ?: 'Shop Collection' }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Policy Pages Content -->
            <div class="card m-b-30 card_style">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 font-weight-bold"><i class="feather icon-file-text mr-2 text-warning"></i>{{ __('Legal & Policy Pages Content') }}</h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="font-weight-bold">{{ __('Privacy Policy Content') }}</label>
                        <textarea name="privacy_policy_content" class="form-control" rows="4">{{ $settings['privacy_policy_content'] ?? '' }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">{{ __('Terms & Conditions Content') }}</label>
                        <textarea name="terms_service_content" class="form-control" rows="4">{{ $settings['terms_service_content'] ?? '' }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">{{ __('Return & Warranty Policy Content') }}</label>
                        <textarea name="warranty_terms_content" class="form-control" rows="4">{{ $settings['warranty_terms_content'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <div class="text-right mb-4">
                <button type="submit" class="btn add_list_btn px-5 py-2 font-weight-bold">
                    <i class="feather icon-save mr-2"></i>{{ __('Save All Storefront Settings') }}
                </button>
            </div>
        </form>
    </div>
</div>

<template id="showroom-row-template">
    <div class="showroom-row border rounded p-3 mb-3 bg-light">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="font-weight-bold text-dark small showroom-number">{{ __('Showroom') }} #1</span>
            <div class="btn-group btn-group-sm" role="group">
                <button type="button" class="btn btn-outline-secondary move-up-btn" title="{{ __('Move Up') }}">
                    <i class="feather icon-arrow-up"></i>
                </button>
                <button type="button" class="btn btn-outline-secondary move-down-btn" title="{{ __('Move Down') }}">
                    <i class="feather icon-arrow-down"></i>
                </button>
                <button type="button" class="btn btn-outline-danger remove-showroom-btn" title="{{ __('Remove Showroom') }}">
                    <i class="feather icon-trash-2"></i>
                </button>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-4 mb-md-0">
                <label class="font-weight-bold small">{{ __('Showroom Name') }} <span class="text-danger">*</span></label>
                <input type="text" data-field="name" class="form-control form-control-sm" placeholder="e.g. Banani Showroom">
            </div>
            <div class="form-group col-md-4 mb-md-0">
                <label class="font-weight-bold small">{{ __('Address') }} <span class="text-danger">*</span></label>
                <textarea data-field="address" class="form-control form-control-sm" rows="1" placeholder="e.g. House 12, Road 11, Banani, Dhaka"></textarea>
            </div>
            <div class="form-group col-md-2 mb-md-0">
                <label class="font-weight-bold small">{{ __('Phone (Optional)') }}</label>
                <input type="text" data-field="phone" class="form-control form-control-sm" placeholder="017XXXXXXXX">
            </div>
            <div class="form-group col-md-2 mb-0">
                <label class="font-weight-bold small">{{ __('Map URL (Optional)') }}</label>
                <input type="url" data-field="map_url" class="form-control form-control-sm" placeholder="https://maps.google.com/...">
            </div>
        </div>
    </div>
</template>

<script>
(function () {
    const container = document.getElementById('showrooms-container');
    const addBtn = document.getElementById('add-showroom-btn');
    const tpl = document.getElementById('showroom-row-template');
    if (!container || !addBtn || !tpl) return;

    function reindexShowrooms() {
        const rows = container.querySelectorAll('.showroom-row');
        rows.forEach((row, index) => {
            const label = row.querySelector('.showroom-number');
            if (label) label.textContent = 'Showroom #' + (index + 1);
            row.querySelectorAll('input, textarea').forEach((el) => {
                const field = el.getAttribute('data-field') || (el.name.match(/\[([a-z_]+)\]$/) || [])[1];
                if (field) {
                    el.setAttribute('data-field', field);
                    el.name = 'showrooms[' + index + '][' + field + ']';
                }
            });
        });
    }

    addBtn.addEventListener('click', function () {
        const fragment = tpl.content.cloneNode(true);
        container.appendChild(fragment);
        reindexShowrooms();
        const rows = container.querySelectorAll('.showroom-row');
        const lastInput = rows[rows.length - 1]?.querySelector('input[data-field="name"]');
        if (lastInput) lastInput.focus();
    });

    container.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.remove-showroom-btn');
        if (removeBtn) {
            const row = removeBtn.closest('.showroom-row');
            if (row) {
                if (container.querySelectorAll('.showroom-row').length > 1) {
                    row.remove();
                } else {
                    row.querySelectorAll('input, textarea').forEach((el) => el.value = '');
                }
                reindexShowrooms();
            }
            return;
        }

        const upBtn = e.target.closest('.move-up-btn');
        if (upBtn) {
            const row = upBtn.closest('.showroom-row');
            if (row && row.previousElementSibling) {
                container.insertBefore(row, row.previousElementSibling);
                reindexShowrooms();
            }
            return;
        }

        const downBtn = e.target.closest('.move-down-btn');
        if (downBtn) {
            const row = downBtn.closest('.showroom-row');
            if (row && row.nextElementSibling) {
                container.insertBefore(row.nextElementSibling, row);
                reindexShowrooms();
            }
        }
    });

    reindexShowrooms();
})();
</script>
@endsection
