@extends('backend.layouts.master')
@section('section-title', __('Payroll'))
@section('page-title', __('Employee Salary Ledgers'))

@section('action-button')
    <a href="{{ route('payroll.manage') }}" class="btn add_list_btn">
        <i class="feather icon-sliders mr-1"></i> {{ __('Advance / Bonus / Salary Update') }}
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card card_style">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="header_bg">
                            <tr>
                                <th class="header_style_left">#</th>
                                <th>{{ __('Employee') }}</th>
                                <th>{{ __('Branch') }}</th>
                                <th>{{ __('Designation') }}</th>
                                <th class="text-right">{{ __('Current Salary') }}</th>
                                <th class="text-right">{{ __('Advance Balance') }}</th>
                                <th class="header_style_right text-center">{{ __('Ledger') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $emp)
                                <tr>
                                    <td class="table_data_style_left">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="font-weight-bold">{{ $emp->name }}</div>
                                        <small class="text-muted">{{ $emp->phone }}</small>
                                    </td>
                                    <td>{{ $emp->branch?->name ?? '-' }}</td>
                                    <td>{{ $emp->designation?->name ?? '-' }}</td>
                                    <td class="text-right font-weight-bold">TK {{ number_format((float)$emp->salary, 2) }}</td>
                                    <td class="text-right font-weight-bold {{ $emp->advance_balance > 0 ? 'text-warning' : 'text-muted' }}">
                                        TK {{ number_format((float)$emp->advance_balance, 2) }}
                                    </td>
                                    <td class="table_data_style_right text-center">
                                        <a href="{{ route('payroll.ledger.show', $emp->id) }}" class="btn btn-sm btn-primary">
                                            <i class="feather icon-book-open mr-1"></i> {{ __('View Ledger & History') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center py-4 text-muted">{{ __('No employees found.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
