@extends('backend.layouts.master')
@section('section-title', __('Website'))
@section('page-title', __('Coupons & Vouchers'))

@section('action-button')
    <button type="button" class="btn add_list_btn" data-toggle="modal" data-target="#addCouponModal">
        <i class="mr-2 feather icon-plus"></i> {{ __('Add Coupon') }}
    </button>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30 card_style">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="header_bg">
                            <tr>
                                <th class="header_style_left">#</th>
                                <th>{{ __('Code') }}</th>
                                <th>{{ __('Discount') }}</th>
                                <th>{{ __('Min Order') }}</th>
                                <th>{{ __('Max Discount') }}</th>
                                <th>{{ __('Usage') }}</th>
                                <th>{{ __('Expires At') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th class="header_style_right">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($coupons as $c)
                                <tr>
                                    <td class="table_data_style_left">{{ $coupons->firstItem() + $loop->index }}</td>
                                    <td><span class="badge badge-dark px-2 py-1" style="font-size: 13px; letter-spacing: 0.5px;">{{ $c->code }}</span></td>
                                    <td class="font-weight-bold text-primary">
                                        {{ $c->type === 'percent' ? rtrim(rtrim(number_format($c->value, 2), '0'), '.') . '%' : 'TK ' . number_format($c->value, 0) }}
                                    </td>
                                    <td>TK {{ number_format($c->min_order_amount, 0) }}</td>
                                    <td>{{ $c->max_discount_amount ? 'TK ' . number_format($c->max_discount_amount, 0) : '-' }}</td>
                                    <td>{{ $c->used_count }} / {{ $c->usage_limit ?? '∞' }}</td>
                                    <td>
                                        @if($c->expires_at)
                                            <span class="{{ $c->expires_at->isPast() ? 'text-danger font-weight-bold' : '' }}">
                                                {{ $c->expires_at->format('d M Y, h:i A') }}
                                            </span>
                                        @else
                                            <span class="text-muted">{{ __('No Expiry') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($c->status)
                                            <span class="badge badge-success">{{ __('Active') }}</span>
                                        @else
                                            <span class="badge badge-secondary">{{ __('Inactive') }}</span>
                                        @endif
                                    </td>
                                    <td class="table_data_style_right">
                                        <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#editCouponModal{{ $c->id }}">
                                            <i class="feather icon-edit"></i>
                                        </button>
                                        <form action="{{ route('coupon.destroy', $c->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this coupon?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="feather icon-trash-2"></i></button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editCouponModal{{ $c->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('coupon.update', $c->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">{{ __('Edit Coupon') }} — {{ $c->code }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label>{{ __('Coupon Code *') }}</label>
                                                        <input type="text" name="code" class="form-control text-uppercase" value="{{ $c->code }}" required>
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-6">
                                                            <label>{{ __('Type *') }}</label>
                                                            <select name="type" class="form-control">
                                                                <option value="fixed" {{ $c->type === 'fixed' ? 'selected' : '' }}>{{ __('Fixed (TK)') }}</option>
                                                                <option value="percent" {{ $c->type === 'percent' ? 'selected' : '' }}>{{ __('Percent (%)') }}</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>{{ __('Value *') }}</label>
                                                            <input type="number" step="any" name="value" class="form-control" value="{{ $c->value }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-6">
                                                            <label>{{ __('Min Order Amount (TK)') }}</label>
                                                            <input type="number" step="any" name="min_order_amount" class="form-control" value="{{ $c->min_order_amount }}">
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>{{ __('Max Discount (TK)') }}</label>
                                                            <input type="number" step="any" name="max_discount_amount" class="form-control" value="{{ $c->max_discount_amount }}">
                                                        </div>
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-6">
                                                            <label>{{ __('Usage Limit') }}</label>
                                                            <input type="number" name="usage_limit" class="form-control" value="{{ $c->usage_limit }}" placeholder="{{ __('Unlimited') }}">
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>{{ __('Expires At') }}</label>
                                                            <input type="datetime-local" name="expires_at" class="form-control" value="{{ $c->expires_at ? $c->expires_at->format('Y-m-d\TH:i') : '' }}">
                                                        </div>
                                                    </div>
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="couponStatus{{ $c->id }}" name="status" value="1" {{ $c->status ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="couponStatus{{ $c->id }}">{{ __('Active') }}</label>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
                                                    <button type="submit" class="btn btn-primary">{{ __('Update Coupon') }}</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">{{ __('No coupons found. Click "Add Coupon" to create one.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $coupons->links() }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Add Coupon Modal -->
<div class="modal fade" id="addCouponModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('coupon.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Add New Coupon / Voucher') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>{{ __('Coupon Code *') }}</label>
                        <input type="text" name="code" class="form-control text-uppercase" placeholder="e.g. SAVE100" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>{{ __('Discount Type *') }}</label>
                            <select name="type" class="form-control">
                                <option value="fixed">{{ __('Fixed Amount (TK)') }}</option>
                                <option value="percent">{{ __('Percentage (%)') }}</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>{{ __('Discount Value *') }}</label>
                            <input type="number" step="any" name="value" class="form-control" placeholder="e.g. 100 or 10" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>{{ __('Min Order Amount (TK)') }}</label>
                            <input type="number" step="any" name="min_order_amount" class="form-control" value="0">
                        </div>
                        <div class="form-group col-md-6">
                            <label>{{ __('Max Discount (for % type)') }}</label>
                            <input type="number" step="any" name="max_discount_amount" class="form-control" placeholder="Optional">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>{{ __('Usage Limit') }}</label>
                            <input type="number" name="usage_limit" class="form-control" placeholder="{{ __('Unlimited') }}">
                        </div>
                        <div class="form-group col-md-6">
                            <label>{{ __('Expires At') }}</label>
                            <input type="datetime-local" name="expires_at" class="form-control">
                        </div>
                    </div>
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="addCouponStatus" name="status" value="1" checked>
                        <label class="custom-control-label" for="addCouponStatus">{{ __('Active') }}</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Save Coupon') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
