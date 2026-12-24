@extends('backend.layouts.master')
@section('section-title', __('Category'))
@section('page-title', __('Child Category List'))

@if (check_permission('child-category.store'))
    @section('action-button')
        <a href="#" data-toggle="modal" data-target="#addModal" class="btn add_list_btn">
            <i class="mr-2 feather icon-plus"></i>
            {{ __('Add Child Category') }}
        </a>
    @endsection
@endif

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card m-b-30 card_style">
                <div class="card-body">
                    {{-- Filter Bar --}}
                    <form action="{{ route('child-category.index') }}" method="GET" class="mb-3">
                        <div class="row align-items-end">
                            <div class="col-md-4 mb-2">
                                <label class="form-label font-weight-bold mb-1">{{ __('Category') }}</label>
                                <select name="category_id" id="filterCategoryId" class="form-control select2">
                                    <option value="">{{ __('All Categories') }}</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label font-weight-bold mb-1">{{ __('Sub Category') }}</label>
                                <select name="sub_category_id" id="filterSubCategoryId" class="form-control select2">
                                    <option value="">{{ __('All Sub Categories') }}</option>
                                    @foreach ($subCategories as $sub)
                                        <option value="{{ $sub->id }}" {{ request('sub_category_id') == $sub->id ? 'selected' : '' }}>
                                            {{ $sub->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-2 d-flex" style="gap: 8px;">
                                <button type="submit" class="btn add_list_btn px-4">{{ __('Filter') }}</button>
                                <a href="{{ route('child-category.index') }}" class="btn add_list_btn_reset px-4">{{ __('Reset') }}</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table id="datatable-buttons" class="table table-striped text-center">
                            <thead class="header_bg">
                                <tr>
                                    <th class="header_style_left">{{ __('#') }}</th>
                                    <th>{{ __('Category') }}</th>
                                    <th>{{ __('Sub Category') }}</th>
                                    <th>{{ __('Child Category Name') }}</th>
                                    <th>{{ __('Total Products') }}</th>
                                    <th class="header_style_right">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($childCategories as $data)
                                    @php
                                        $count_prod = App\Models\Product::where('child_category_id', $data->id)->count();
                                    @endphp
                                    <tr>
                                        <td class="table_data_style_left">{{ $childCategories->firstItem() ? ($childCategories->firstItem() + $loop->index) : ($loop->index + 1) }}</td>
                                        <td>
                                            <span class="badge badge-primary" style="font-size: 12px; padding: 5px 10px;">
                                                {{ $data->category?->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-secondary" style="font-size: 12px; padding: 5px 10px;">
                                                {{ $data->subCategory?->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="font-weight-bold">{{ $data->name }}</td>
                                        <td>
                                            <span class="badge badge-info" style="font-size: 12px; padding: 4px 8px;">
                                                {{ $count_prod }} {{ __('Products') }}
                                            </span>
                                        </td>
                                        <td class="table_data_style_right">
                                            <div class="dropdown">
                                                <button class="btn add_list_btn btn-sm dropdown-toggle" type="button"
                                                    id="dropdownMenuButton-{{ $data->id }}" data-toggle="dropdown">
                                                    {{ __('Action') }}
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton-{{ $data->id }}">
                                                    @if (check_permission('child-category.update'))
                                                        <a href="#" data-toggle="modal"
                                                            data-target="#editModal-{{ $data->id }}"
                                                            class="dropdown-item text-primary">
                                                            <i class="feather icon-edit"></i> {{ __('Edit') }}
                                                        </a>
                                                    @endif

                                                    @if (check_permission('child-category.destroy'))
                                                        @if ($count_prod < 1)
                                                            <a href="#" data-toggle="modal"
                                                                data-target="#deleteModal-{{ $data->id }}"
                                                                class="dropdown-item text-danger">
                                                                <i class="feather icon-trash"></i> {{ __('Delete') }}
                                                            </a>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-center no_data_style text-danger">{{ __('No Child Category Available') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Edit & Delete Modals --}}
                    @foreach ($childCategories as $data)
                        <form action="{{ route('child-category.update', $data->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <x-edit-modal title="{{ __('Edit Child Category') }}" id="{{ $data->id }}">
                                <div class="mb-3 col-md-12 text-left">
                                    <label class="form-label font-weight-bold">{{ __('Parent Category *') }}</label>
                                    <select name="category_id" class="form-control select2 edit-cat-select" data-target="#editSubCat-{{ $data->id }}" required style="width: 100%;">
                                        <option value="">{{ __('Select Category') }}</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ $data->category_id == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-md-12 text-left">
                                    <label class="form-label font-weight-bold">{{ __('Sub Category *') }}</label>
                                    <select name="sub_category_id" id="editSubCat-{{ $data->id }}" class="form-control select2" required style="width: 100%;">
                                        <option value="">{{ __('Select Sub Category') }}</option>
                                        @foreach (\App\Models\SubCategory::where('category_id', $data->category_id)->orderBy('name', 'asc')->get() as $subOpt)
                                            <option value="{{ $subOpt->id }}" {{ $data->sub_category_id == $subOpt->id ? 'selected' : '' }}>
                                                {{ $subOpt->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-md-12 text-left">
                                    <label class="form-label font-weight-bold">{{ __('Child Category Name *') }}</label>
                                    <input type="text" class="form-control" name="name" placeholder="{{ __('Enter Child Category Name') }}"
                                        required value="{{ $data->name }}">
                                </div>
                            </x-edit-modal>
                        </form>

                        <form action="{{ route('child-category.destroy', $data->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <x-delete-modal title="{{ __('Child Category') }}" id="{{ $data->id }}" />
                        </form>
                    @endforeach

                    <div class="pagination justify-content-center mt-3">
                        {{ $childCategories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Add Modal --}}
    <form action="{{ route('child-category.store') }}" method="POST">
        @csrf
        <x-add-modal title="{{ __('Add Child Category') }}">
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Parent Category *') }}</label>
                <select name="category_id" id="addChildCatParent" class="form-control select2" required style="width: 100%;">
                    <option value="">{{ __('Select Category') }}</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Sub Category *') }}</label>
                <select name="sub_category_id" id="addChildSubCat" class="form-control select2" required style="width: 100%;">
                    <option value="">{{ __('Select Sub Category') }}</option>
                </select>
            </div>
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Child Category Name *') }}</label>
                <input type="text" class="form-control" name="name" placeholder="{{ __('Enter Child Category Name') }}" required>
            </div>
        </x-add-modal>
    </form>
@endsection

@push('js')
<script>
    function loadSubCategoriesForChild(categoryId, $targetSelect, placeholder) {
        if (!categoryId) {
            $targetSelect.empty().append(`<option value="">${placeholder}</option>`).trigger('change');
            return;
        }
        $.get("{{ route('sub-category.by-category') }}", { category_id: categoryId }, function(data) {
            $targetSelect.empty().append(`<option value="">${placeholder}</option>`);
            $.each(data, function(_, item) {
                $targetSelect.append(`<option value="${item.id}">${item.name}</option>`);
            });
            $targetSelect.trigger('change');
        });
    }

    $(document).ready(function() {
        $('#addChildCatParent').on('change', function() {
            loadSubCategoriesForChild($(this).val(), $('#addChildSubCat'), '{{ __("Select Sub Category") }}');
        });

        $('#filterCategoryId').on('change', function() {
            loadSubCategoriesForChild($(this).val(), $('#filterSubCategoryId'), '{{ __("All Sub Categories") }}');
        });

        $(document).on('change', '.edit-cat-select', function() {
            var target = $(this).data('target');
            loadSubCategoriesForChild($(this).val(), $(target), '{{ __("Select Sub Category") }}');
        });
    });
</script>
@endpush
