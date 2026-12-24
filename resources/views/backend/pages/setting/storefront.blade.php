@extends('backend.layouts.master')
@section('section-title', __('Website'))
@section('page-title', __('Storefront Dynamic Settings'))

@section('content')
<div class="row">
    <div class="col-lg-12">
        <form action="{{ route('storefront.settings.update') }}" method="POST">
            @csrf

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
@endsection
