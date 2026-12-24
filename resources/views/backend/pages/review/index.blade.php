@extends('backend.layouts.master')
@section('section-title', __('Website'))
@section('page-title', __('Product Reviews'))

@section('action-button')
    <button type="button" class="btn add_list_btn" data-toggle="modal" data-target="#addReviewModal">
        <i class="mr-2 feather icon-plus"></i> {{ __('Add Review') }}
    </button>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30 card_style">
            <div class="card-body">
                <div class="mb-3 d-flex flex-wrap align-items-center" style="gap: 8px;">
                    <a href="{{ route('review.index') }}" class="btn btn-sm {{ !request()->filled('status') ? 'btn-dark' : 'btn-outline-secondary' }}">{{ __('All Reviews') }}</a>
                    <a href="{{ route('review.index', ['status' => '0']) }}" class="btn btn-sm {{ request('status') === '0' ? 'btn-warning' : 'btn-outline-warning' }}">
                        {{ __('Pending Approval') }} <span class="badge badge-dark ml-1">{{ $pendingCount ?? 0 }}</span>
                    </a>
                    <a href="{{ route('review.index', ['status' => '1']) }}" class="btn btn-sm {{ request('status') === '1' ? 'btn-success' : 'btn-outline-success' }}">{{ __('Approved') }}</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="header_bg">
                            <tr>
                                <th class="header_style_left">#</th>
                                <th>{{ __('Product') }}</th>
                                <th>{{ __('Customer') }}</th>
                                <th>{{ __('Rating') }}</th>
                                <th>{{ __('Comment') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Date') }}</th>
                                <th class="header_style_right">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reviews as $rev)
                                <tr>
                                    <td class="table_data_style_left">{{ $reviews->firstItem() + $loop->index }}</td>
                                    <td>
                                        @if($rev->product)
                                            <a href="{{ route('frontend.product.details', $rev->product->slug ?: $rev->product->id) }}" target="_blank" class="font-weight-bold text-dark">
                                                {{ $rev->product->name }}
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $rev->customer_name }}</div>
                                        @if($rev->customer_phone)
                                            <small class="text-muted">{{ $rev->customer_phone }}</small>
                                        @endif
                                        @if($rev->is_verified)
                                            <div><span class="badge badge-info" style="font-size: 9px;">{{ __('Verified') }}</span></div>
                                        @endif
                                    </td>
                                    <td class="text-warning font-weight-bold" style="white-space: nowrap;">
                                        {{ str_repeat('★', $rev->rating) }}{{ str_repeat('☆', max(0, 5 - $rev->rating)) }}
                                    </td>
                                    <td style="max-width: 320px;">{{ $rev->comment }}</td>
                                    <td>
                                        @if($rev->status == 1)
                                            <span class="badge badge-success">{{ __('Approved') }}</span>
                                        @else
                                            <span class="badge badge-warning">{{ __('Pending') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $rev->created_at?->format('d M Y') }}</td>
                                    <td class="table_data_style_right" style="white-space: nowrap;">
                                        <form action="{{ route('review.toggle', $rev->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $rev->status == 1 ? 'btn-warning' : 'btn-success' }}" title="{{ $rev->status == 1 ? __('Move to Pending') : __('Approve') }}">
                                                <i class="feather {{ $rev->status == 1 ? 'icon-eye-off' : 'icon-check' }}"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('review.destroy', $rev->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this review?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="feather icon-trash-2"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">{{ __('No reviews yet.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $reviews->links() }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Add Review Modal -->
<div class="modal fade" id="addReviewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('review.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Add Product Review') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>{{ __('Product *') }}</label>
                        <select name="product_id" class="form-control select2" required>
                            <option value="">{{ __('Select Product') }}</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>{{ __('Customer Name *') }}</label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>{{ __('Rating *') }}</label>
                            <select name="rating" class="form-control">
                                <option value="5" selected>5 Stars</option>
                                <option value="4">4 Stars</option>
                                <option value="3">3 Stars</option>
                                <option value="2">2 Stars</option>
                                <option value="1">1 Star</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>{{ __('Comment *') }}</label>
                        <textarea name="comment" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>{{ __('Status') }}</label>
                            <select name="status" class="form-control">
                                <option value="1" selected>{{ __('Approved') }}</option>
                                <option value="0">{{ __('Pending') }}</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6 d-flex align-items-end">
                            <div class="custom-control custom-switch mb-2">
                                <input type="checkbox" class="custom-control-input" id="revVerified" name="is_verified" value="1" checked>
                                <label class="custom-control-label" for="revVerified">{{ __('Verified Buyer') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Save Review') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
