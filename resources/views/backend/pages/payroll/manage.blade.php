@extends('backend.layouts.master')
@section('section-title', __('Payroll'))
@section('page-title', __('Advance, Bonus, Salary Update & History'))

@section('action-button')
    <div class="d-flex" style="gap: 6px;">
        <a href="{{ route('payroll.ledger.index') }}" class="btn btn-dark">
            <i class="feather icon-book-open mr-1"></i> {{ __('Employee Salary Ledgers') }}
        </a>
        <a href="{{ route('payroll.salary-sheet.index') }}" class="btn add_list_btn">
            <i class="feather icon-list mr-1"></i> {{ __('Salary Sheets') }}
        </a>
    </div>
@endsection

@section('content')
{{-- Quick Operation Cards --}}
<div class="row">
    {{-- 1. Advance Salary --}}
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card card_style h-100 border-top border-warning" style="border-top-width: 4px !important;">
            <div class="card-header bg-white font-weight-bold text-dark">
                <i class="feather icon-arrow-up-circle text-warning mr-1"></i> {{ __('Give Advance Salary') }}
            </div>
            <div class="card-body">
                <form action="{{ route('payroll.advance.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Employee *') }}</label>
                        <select name="employee_id" class="form-control select2" required>
                            <option value="">{{ __('Select Employee') }}</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }} (Adv: {{ number_format($emp->advance_balance, 0) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Amount (TK) *') }}</label>
                        <input type="number" step="0.01" min="1" name="amount" class="form-control" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Date *') }}</label>
                        <input type="date" name="entry_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Bank Account *') }}</label>
                        <select name="bank_id" class="form-control select2" required>
                            @foreach($bank_accounts as $bank)
                                <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Note') }}</label>
                        <input type="text" name="note" class="form-control" placeholder="{{ __('Reason / Note') }}">
                    </div>
                    <button type="submit" class="btn btn-warning btn-block font-weight-bold text-dark">{{ __('Issue Advance') }}</button>
                </form>
            </div>
        </div>
    </div>

    {{-- 2. Bonus --}}
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card card_style h-100 border-top border-success" style="border-top-width: 4px !important;">
            <div class="card-header bg-white font-weight-bold text-dark">
                <i class="feather icon-gift text-success mr-1"></i> {{ __('Give Bonus') }}
            </div>
            <div class="card-body">
                <form action="{{ route('payroll.bonus.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Employee *') }}</label>
                        <select name="employee_id" class="form-control select2" required>
                            <option value="">{{ __('Select Employee') }}</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Bonus Amount (TK) *') }}</label>
                        <input type="number" step="0.01" min="1" name="amount" class="form-control" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Date *') }}</label>
                        <input type="date" name="entry_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Payment Mode *') }}</label>
                        <select name="pay_now" class="form-control bonus-pay-mode">
                            <option value="1" selected>{{ __('Pay Now (Cash/Bank)') }}</option>
                            <option value="0">{{ __('Add to Ledger Payable') }}</option>
                        </select>
                    </div>
                    <div class="form-group bonus-bank-wrap">
                        <label class="small font-weight-bold">{{ __('Bank Account *') }}</label>
                        <select name="bank_id" class="form-control select2">
                            @foreach($bank_accounts as $bank)
                                <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Reason / Note') }}</label>
                        <input type="text" name="note" class="form-control" placeholder="{{ __('e.g. Eid Bonus') }}">
                    </div>
                    <button type="submit" class="btn btn-success btn-block font-weight-bold">{{ __('Save Bonus') }}</button>
                </form>
            </div>
        </div>
    </div>

    {{-- 3. Deduction --}}
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card card_style h-100 border-top border-danger" style="border-top-width: 4px !important;">
            <div class="card-header bg-white font-weight-bold text-dark">
                <i class="feather icon-minus-circle text-danger mr-1"></i> {{ __('Add Deduction') }}
            </div>
            <div class="card-body">
                <form action="{{ route('payroll.deduction.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Employee *') }}</label>
                        <select name="employee_id" class="form-control select2" required>
                            <option value="">{{ __('Select Employee') }}</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Deduction Amount (TK) *') }}</label>
                        <input type="number" step="0.01" min="1" name="amount" class="form-control" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Date *') }}</label>
                        <input type="date" name="entry_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Reason *') }}</label>
                        <textarea name="note" class="form-control" rows="3" required placeholder="{{ __('e.g. Absent penalty / damage') }}"></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger btn-block font-weight-bold">{{ __('Record Deduction') }}</button>
                </form>
            </div>
        </div>
    </div>

    {{-- 4. Salary Update --}}
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card card_style h-100 border-top border-primary" style="border-top-width: 4px !important;">
            <div class="card-header bg-white font-weight-bold text-dark">
                <i class="feather icon-trending-up text-primary mr-1"></i> {{ __('Update Salary') }}
            </div>
            <div class="card-body">
                <form action="{{ route('payroll.salary.update') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Employee *') }}</label>
                        <select name="employee_id" class="form-control select2 salary-emp-select" required>
                            <option value="">{{ __('Select Employee') }}</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" data-salary="{{ $emp->salary }}">{{ $emp->name }} (Current: {{ number_format($emp->salary, 0) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('New Monthly Salary (TK) *') }}</label>
                        <input type="number" step="0.01" min="0" name="new_salary" id="newSalaryInput" class="form-control" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Effective Date *') }}</label>
                        <input type="date" name="effective_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">{{ __('Reason / Note') }}</label>
                        <textarea name="reason" class="form-control" rows="3" placeholder="{{ __('e.g. Annual increment / promotion') }}"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block font-weight-bold">{{ __('Update Salary') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Full Payroll History Table --}}
<div class="row mt-2">
    <div class="col-lg-12">
        <div class="card card_style">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between">
                <h5 class="mb-0 font-weight-bold">{{ __('Full Payroll History (Advance, Bonus, Salary Update, Payment & Reverse)') }}</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('payroll.manage') }}" class="mb-3">
                    <div class="form-row align-items-end">
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold">{{ __('Employee') }}</label>
                            <select name="employee_id" class="form-control select2">
                                <option value="">{{ __('All Employees') }}</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold">{{ __('Type') }}</label>
                            <select name="reference_type" class="form-control select2">
                                <option value="">{{ __('All Types') }}</option>
                                <option value="advance" {{ request('reference_type') === 'advance' ? 'selected' : '' }}>{{ __('Advance Given') }}</option>
                                <option value="advance_adjustment" {{ request('reference_type') === 'advance_adjustment' ? 'selected' : '' }}>{{ __('Advance Adjusted') }}</option>
                                <option value="bonus" {{ request('reference_type') === 'bonus' ? 'selected' : '' }}>{{ __('Bonus Awarded') }}</option>
                                <option value="bonus_payment" {{ request('reference_type') === 'bonus_payment' ? 'selected' : '' }}>{{ __('Bonus Paid') }}</option>
                                <option value="deduction" {{ request('reference_type') === 'deduction' ? 'selected' : '' }}>{{ __('Deduction') }}</option>
                                <option value="salary_payment" {{ request('reference_type') === 'salary_payment' ? 'selected' : '' }}>{{ __('Salary Paid') }}</option>
                                <option value="salary_update" {{ request('reference_type') === 'salary_update' ? 'selected' : '' }}>{{ __('Salary Updated') }}</option>
                                <option value="reverse" {{ request('reference_type') === 'reverse' ? 'selected' : '' }}>{{ __('Reversal') }}</option>
                            </select>
                        </div>
                        <div class="col-md-2 form-group">
                            <label class="small font-weight-bold">{{ __('Status') }}</label>
                            <select name="status" class="form-control select2">
                                <option value="">{{ __('All') }}</option>
                                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                <option value="2" {{ request('status') === '2' ? 'selected' : '' }}>{{ __('Reversed') }}</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <button type="submit" class="btn add_list_btn">{{ __('Filter') }}</button>
                            <a href="{{ route('payroll.manage') }}" class="btn add_list_btn_reset ml-1">{{ __('Reset') }}</a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="header_bg">
                            <tr>
                                <th class="header_style_left">{{ __('Date') }}</th>
                                <th>{{ __('Employee') }}</th>
                                <th>{{ __('Type') }}</th>
                                <th class="text-right">{{ __('Credit (+)') }}</th>
                                <th class="text-right">{{ __('Debit (-)') }}</th>
                                <th>{{ __('Note / Reason') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th class="header_style_right text-center">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($histories as $h)
                                <tr class="{{ $h->status == 2 ? 'text-muted' : '' }}" style="{{ $h->status == 2 ? 'text-decoration: line-through; background: #fff5f5;' : '' }}">
                                    <td class="table_data_style_left">{{ $h->entry_date?->format('d M Y') }}</td>
                                    <td>
                                        <a href="{{ route('payroll.ledger.show', $h->employee_id) }}" class="font-weight-bold text-dark">{{ $h->employee?->name }}</a>
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = match($h->reference_type) {
                                                'advance' => 'badge-warning',
                                                'bonus', 'bonus_payment' => 'badge-success',
                                                'deduction' => 'badge-danger',
                                                'salary_update' => 'badge-info',
                                                'reverse' => 'badge-dark',
                                                'salary_payment' => 'badge-primary',
                                                default => 'badge-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $h->reference_label }}</span>
                                    </td>
                                    <td class="text-right text-success font-weight-bold">{{ $h->credit > 0 ? number_format($h->credit, 2) : '-' }}</td>
                                    <td class="text-right text-danger font-weight-bold">{{ $h->debit > 0 ? number_format($h->debit, 2) : '-' }}</td>
                                    <td style="max-width: 300px; text-decoration: none !important;">
                                        <div>{{ $h->note }}</div>
                                        @if($h->status == 2 && $h->reverse_reason)
                                            <small class="text-danger font-weight-bold">{{ __('Reversed:') }} {{ $h->reverse_reason }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($h->status == 2)
                                            <span class="badge badge-danger">{{ __('Reversed') }}</span>
                                        @else
                                            <span class="badge badge-success">{{ __('Active') }}</span>
                                        @endif
                                    </td>
                                    <td class="table_data_style_right text-center">
                                        @if($h->canReverse())
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#revLedger-{{ $h->id }}">
                                                <i class="feather icon-rotate-ccw"></i> {{ __('Reverse') }}
                                            </button>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center py-4 text-muted">{{ __('No payroll history found yet.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $histories->links() }}</div>
            </div>
        </div>
    </div>
</div>

@foreach($histories as $h)
    @if($h->canReverse())
        <div class="modal fade" id="revLedger-{{ $h->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('payroll.ledger.reverse', $h->id) }}" method="POST">
                        @csrf
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title text-white">{{ __('Reverse') }} {{ $h->reference_label }}</h5>
                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <p class="small">{{ __('Employee:') }} <strong>{{ $h->employee?->name }}</strong> | {{ __('Amount:') }} <strong>TK {{ number_format($h->amount, 2) }}</strong></p>
                            <div class="form-group">
                                <label class="font-weight-bold">{{ __('Reason for Reversal *') }}</label>
                                <textarea name="reverse_reason" class="form-control" rows="3" required placeholder="{{ __('Explain why this entry is being reversed') }}"></textarea>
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
@endsection

@push('js')
<script>
    $(document).ready(function() {
        $('.select2').select2({ width: '100%' });

        $('.bonus-pay-mode').on('change', function() {
            if ($(this).val() === '1') {
                $('.bonus-bank-wrap').show();
            } else {
                $('.bonus-bank-wrap').hide();
            }
        });

        $('.salary-emp-select').on('change', function() {
            var cur = $(this).find('option:selected').data('salary');
            if (cur !== undefined) {
                $('#newSalaryInput').val(cur);
            }
        });
    });
</script>
@endpush
