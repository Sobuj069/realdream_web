@extends('backend.layouts.master')
@section('section-title', __('Salary Ledger'))
@section('page-title', $employee->name . ' — ' . __('Salary Ledger & History'))

@section('action-button')
    <div class="d-flex flex-wrap" style="gap: 6px;">
        <button type="button" class="btn btn-dark" onclick="window.print()">
            <i class="feather icon-printer mr-1"></i> {{ __('Print Ledger') }}
        </button>
        <a href="{{ route('payroll.manage', ['employee_id' => $employee->id]) }}" class="btn btn-info">
            <i class="feather icon-plus mr-1"></i> {{ __('Advance / Bonus / Salary Update') }}
        </a>
        <a href="{{ route('payroll.ledger.index') }}" class="btn btn-secondary">{{ __('All Ledgers') }}</a>
    </div>
@endsection

@section('content')
<div id="ledger-print-area">
    {{-- Employee Header --}}
    <div class="card card_style mb-3">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between" style="gap: 12px;">
            <div>
                <h4 class="font-weight-bold mb-1">{{ $employee->name }}</h4>
                <div class="text-muted small">
                    {{ $employee->designation?->name ?? 'Staff' }}
                    @if($employee->department) | {{ $employee->department->name }} @endif
                    @if($employee->branch) | {{ $employee->branch->name }} @endif
                    | {{ $employee->phone }}
                </div>
            </div>
            <div class="no-print">
                <select onchange="window.location.href = this.value" class="form-control select2" style="min-width: 220px;">
                    @foreach($employees as $empOpt)
                        <option value="{{ route('payroll.ledger.show', $empOpt->id) }}" {{ $empOpt->id == $employee->id ? 'selected' : '' }}>
                            {{ $empOpt->name }} ({{ $empOpt->phone }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Summary KPI Cards --}}
    <div class="row mb-3">
        <div class="col-md-2 col-6 mb-2">
            <div class="card card_style p-3 text-center h-100">
                <small class="text-muted d-block">{{ __('Current Salary') }}</small>
                <h5 class="font-weight-bold text-dark mb-0">TK {{ number_format($summary['current_salary'], 0) }}</h5>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-2">
            <div class="card card_style p-3 text-center h-100">
                <small class="text-muted d-block">{{ __('Total Salary Earned') }}</small>
                <h5 class="font-weight-bold text-primary mb-0">TK {{ number_format($summary['total_salary'], 0) }}</h5>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-2">
            <div class="card card_style p-3 text-center h-100">
                <small class="text-muted d-block">{{ __('Total Bonus') }}</small>
                <h5 class="font-weight-bold text-success mb-0">TK {{ number_format($summary['total_bonus'], 0) }}</h5>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-2">
            <div class="card card_style p-3 text-center h-100">
                <small class="text-muted d-block">{{ __('Advance Balance') }}</small>
                <h5 class="font-weight-bold text-warning mb-0">TK {{ number_format($summary['advance_balance'], 0) }}</h5>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-2">
            <div class="card card_style p-3 text-center h-100">
                <small class="text-muted d-block">{{ __('Total Paid') }}</small>
                <h5 class="font-weight-bold text-info mb-0">TK {{ number_format($summary['total_paid'], 0) }}</h5>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-2">
            <div class="card card_style p-3 text-center h-100 border {{ $summary['current_balance'] >= 0 ? 'border-success' : 'border-danger' }}">
                <small class="text-muted d-block">{{ __('Current Balance') }}</small>
                <h5 class="font-weight-bold mb-0 {{ $summary['current_balance'] >= 0 ? 'text-success' : 'text-danger' }}">
                    TK {{ number_format(abs($summary['current_balance']), 0) }}
                </h5>
                <small class="text-muted" style="font-size: 10px;">
                    {{ $summary['current_balance'] > 0 ? __('Payable to Emp') : ($summary['current_balance'] < 0 ? __('Advance Due') : __('Settled')) }}
                </small>
            </div>
        </div>
    </div>

    {{-- Full Ledger Table --}}
    <div class="card card_style mb-4">
        <div class="card-header bg-white font-weight-bold">
            <i class="feather icon-book-open mr-1 text-primary"></i> {{ __('Complete Salary Ledger (Running Balance)') }}
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="header_bg">
                        <tr>
                            <th class="header_style_left">{{ __('Date') }}</th>
                            <th>{{ __('Type') }}</th>
                            <th>{{ __('Description / Note') }}</th>
                            <th class="text-right">{{ __('Credit (+)') }}</th>
                            <th class="text-right">{{ __('Debit (-)') }}</th>
                            <th class="text-right">{{ __('Adv. Effect') }}</th>
                            <th class="text-right">{{ __('Running Balance') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th class="header_style_right text-center no-print">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entries as $row)
                            <tr style="{{ $row->status == 2 ? 'background:#fff5f5; opacity:0.75;' : '' }}">
                                <td class="table_data_style_left" style="white-space: nowrap;">{{ $row->entry_date?->format('d M Y') }}</td>
                                <td><span class="badge badge-secondary">{{ $row->reference_label }}</span></td>
                                <td>
                                    <div style="{{ $row->status == 2 ? 'text-decoration:line-through;' : '' }}">{{ $row->note }}</div>
                                    @if($row->status == 2 && $row->reverse_reason)
                                        <small class="text-danger font-weight-bold">{{ __('Reversed:') }} {{ $row->reverse_reason }}</small>
                                    @endif
                                </td>
                                <td class="text-right text-success font-weight-bold">{{ $row->credit > 0 ? number_format($row->credit, 2) : '-' }}</td>
                                <td class="text-right text-danger font-weight-bold">{{ $row->debit > 0 ? number_format($row->debit, 2) : '-' }}</td>
                                <td class="text-right {{ $row->advance_effect > 0 ? 'text-warning font-weight-bold' : ($row->advance_effect < 0 ? 'text-info font-weight-bold' : 'text-muted') }}">
                                    @if($row->advance_effect > 0) +{{ number_format($row->advance_effect, 2) }}
                                    @elseif($row->advance_effect < 0) {{ number_format($row->advance_effect, 2) }}
                                    @else - @endif
                                </td>
                                <td class="text-right font-weight-bold {{ $row->running_balance >= 0 ? 'text-dark' : 'text-danger' }}">
                                    {{ number_format($row->running_balance, 2) }}
                                </td>
                                <td>
                                    @if($row->status == 2)
                                        <span class="badge badge-danger">{{ __('Reversed') }}</span>
                                    @else
                                        <span class="badge badge-success">{{ __('Active') }}</span>
                                    @endif
                                </td>
                                <td class="table_data_style_right text-center no-print">
                                    @if($row->canReverse())
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#revEntry-{{ $row->id }}">
                                            <i class="feather icon-rotate-ccw"></i>
                                        </button>
                                    @elseif($row->salary_sheet_id)
                                        <a href="{{ route('payroll.salary-sheet.payslip', $row->salary_sheet_id) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="{{ __('Payslip') }}">
                                            <i class="feather icon-printer"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center py-4 text-muted">{{ __('No ledger entries recorded for this employee yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Salary Update History --}}
    <div class="card card_style mb-4">
        <div class="card-header bg-white font-weight-bold">
            <i class="feather icon-trending-up mr-1 text-info"></i> {{ __('Salary Update History') }}
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="header_bg">
                        <tr>
                            <th class="header_style_left">{{ __('Effective Date') }}</th>
                            <th class="text-right">{{ __('Old Salary') }}</th>
                            <th class="text-right">{{ __('New Salary') }}</th>
                            <th>{{ __('Reason') }}</th>
                            <th class="header_style_right">{{ __('Updated By') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($salaryHistories as $sh)
                            <tr>
                                <td class="table_data_style_left">{{ $sh->effective_date?->format('d M Y') }}</td>
                                <td class="text-right text-muted">TK {{ number_format($sh->old_salary, 2) }}</td>
                                <td class="text-right font-weight-bold text-primary">TK {{ number_format($sh->new_salary, 2) }}</td>
                                <td>{{ $sh->reason }}</td>
                                <td class="table_data_style_right">{{ $sh->user?->name ?? 'System' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-3 text-muted">{{ __('No salary updates recorded yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach($entries as $row)
    @if($row->canReverse())
        <div class="modal fade" id="revEntry-{{ $row->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('payroll.ledger.reverse', $row->id) }}" method="POST">
                        @csrf
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title text-white">{{ __('Reverse') }} {{ $row->reference_label }}</h5>
                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <p class="small">{{ __('Amount:') }} <strong>TK {{ number_format($row->amount, 2) }}</strong></p>
                            <div class="form-group">
                                <label class="font-weight-bold">{{ __('Reason for Reversal *') }}</label>
                                <textarea name="reverse_reason" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
                            <button type="submit" class="btn btn-danger">{{ __('Confirm Reverse') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach

<style>
@media print {
    .no-print, .modern-sidebar, .topbar, .actionbar { display: none !important; }
    .rightbar { margin-left: 0 !important; }
}
</style>
@endsection

@push('js')
<script>
    $(document).ready(function() {
        $('.select2').select2({ width: '100%' });
    });
</script>
@endpush
