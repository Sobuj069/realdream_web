@extends('backend.layouts.master')
@section('section-title', __('Payroll'))
@section('page-title', __('Salary Sheet & Payslip'))
@section('action-button')
    <div class="d-flex flex-wrap" style="gap: 6px;">
        <a href="{{ route('payroll.manage') }}" class="btn btn-info">
            <i class="mr-1 feather icon-sliders"></i> {{ __('Advance / Bonus / Salary Update') }}
        </a>
        <a href="{{ route('payroll.ledger.index') }}" class="btn btn-dark">
            <i class="mr-1 feather icon-book-open"></i> {{ __('Salary Ledgers') }}
        </a>
        <a href="{{ route('payroll.salary-sheet.create') }}" class="btn add_list_btn">
            <i class="mr-1 feather icon-plus"></i> {{ __('Generate Salary Sheet') }}
        </a>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card m-b-30 card_style">
                <div class="card-body">
                    <form action="{{ route('payroll.salary-sheet.index') }}" method="GET">
                        <div class="form-row align-items-end mb-3">
                            <div class="form-group col-md-2">
                                <label class="font-weight-bold">{{ __('Branch') }}</label>
                                <select name="branch_id" class="form-control select2">
                                    <option value="">{{ __('All Branches') }}</option>
                                    @foreach($branches as $b)
                                        <option value="{{ $b->id }}" {{ request('branch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="font-weight-bold">{{ __('Month') }}</label>
                                <select name="month" class="form-control select2">
                                    <option value="">{{ __('All Months') }}</option>
                                    @foreach(range(1, 12) as $m)
                                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="font-weight-bold">{{ __('Year') }}</label>
                                <select name="year" class="form-control select2">
                                    <option value="">{{ __('All Years') }}</option>
                                    @foreach(range(date('Y')-1, date('Y')+1) as $y)
                                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="font-weight-bold">{{ __('Status') }}</label>
                                <select name="status" class="form-control select2">
                                    <option value="">{{ __('All') }}</option>
                                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('Paid') }}</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <button type="submit" class="btn add_list_btn">{{ __('Filter') }}</button>
                                <a href="{{ route('payroll.salary-sheet.index') }}" class="btn add_list_btn_reset ml-1">{{ __('Reset') }}</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive mt-3">
                        <table class="table table-striped text-center">
                            <thead class="header_bg">
                                <tr>
                                    <th class="header_style_left">{{ __('#SL') }}</th>
                                    <th>{{ __('Employee') }}</th>
                                    <th>{{ __('Month/Year') }}</th>
                                    <th>{{ __('Gross') }}</th>
                                    <th>{{ __('OT') }}</th>
                                    <th>{{ __('Bonus') }}</th>
                                    <th>{{ __('Deduction') }}</th>
                                    <th>{{ __('Adv. Deduct') }}</th>
                                    <th>{{ __('Net Pay') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th class="header_style_right">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($salary_sheets as $data)
                                    <tr>
                                        <td class="table_data_style_left">{{ $salary_sheets->firstItem() + $loop->index }}</td>
                                        <td class="text-left">
                                            <a href="{{ route('payroll.ledger.show', $data->employee_id) }}" class="font-weight-bold text-dark">
                                                {{ $data->employee?->name }}
                                            </a>
                                            <div class="small text-muted">{{ $data->branch?->name }}</div>
                                            @if($data->reverse_reason && $data->status == 0)
                                                <div class="small text-danger"><i class="feather icon-rotate-ccw"></i> {{ __('Previously Reversed') }}: {{ $data->reverse_reason }}</div>
                                            @endif
                                        </td>
                                        <td>{{ date('M', mktime(0, 0, 0, $data->month, 1)) }}, {{ $data->year }}</td>
                                        <td>{{ number_format($data->gross_salary, 2) }}</td>
                                        <td>{{ number_format($data->overtime_amount, 2) }}</td>
                                        <td class="text-success font-weight-bold">{{ number_format($data->bonus, 2) }}</td>
                                        <td class="text-danger">{{ number_format($data->deduction, 2) }}</td>
                                        <td class="text-warning font-weight-bold">{{ number_format($data->advance_deduction ?? 0, 2) }}</td>
                                        <td class="font-weight-bold text-primary">{{ number_format($data->net_pay, 2) }}</td>
                                        <td>
                                            @if($data->status == 1)
                                                <span class="badge badge-success">{{ __('Paid') }}</span>
                                                <div class="small text-muted">{{ $data->payment_date }}</div>
                                            @else
                                                <span class="badge badge-warning">{{ __('Pending') }}</span>
                                            @endif
                                        </td>
                                        <td class="table_data_style_right">
                                            <div class="dropdown">
                                                <button class="btn add_list_btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                                    {{ __('Action') }}
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    @if($data->status == 0)
                                                        <a href="#" class="dropdown-item text-success font-weight-bold" data-toggle="modal" data-target="#payModal-{{ $data->id }}">
                                                            <i class="feather icon-credit-card mr-1"></i> {{ __('Pay Now') }}
                                                        </a>
                                                        <a href="#" class="dropdown-item text-info" data-toggle="modal" data-target="#editModal-{{ $data->id }}">
                                                            <i class="feather icon-edit mr-1"></i> {{ __('Adjust / Bonus / Adv') }}
                                                        </a>
                                                    @else
                                                        <a href="#" class="dropdown-item text-danger font-weight-bold" data-toggle="modal" data-target="#reverseModal-{{ $data->id }}">
                                                            <i class="feather icon-rotate-ccw mr-1"></i> {{ __('Reverse Payment') }}
                                                        </a>
                                                    @endif
                                                    <a href="{{ route('payroll.salary-sheet.payslip', $data->id) }}" target="_blank" class="dropdown-item text-dark">
                                                        <i class="feather icon-printer mr-1"></i> {{ __('View / Print Payslip') }}
                                                    </a>
                                                    <a href="{{ route('payroll.ledger.show', $data->employee_id) }}" class="dropdown-item text-primary">
                                                        <i class="feather icon-book-open mr-1"></i> {{ __('Employee Salary Ledger') }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center text-muted py-4">{{ __('No Salary Sheets Available') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">{{ $salary_sheets->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modals rendered outside table --}}
    @foreach($salary_sheets as $data)
        @if($data->status == 0)
            {{-- Pay Modal --}}
            <div class="modal fade" id="payModal-{{ $data->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ __('Pay Salary') }} — {{ $data->employee?->name }}</h5>
                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        </div>
                        <form action="{{ route('payroll.salary-sheet.pay', $data->id) }}" method="POST">
                            @csrf
                            <div class="modal-body text-left">
                                <div class="p-3 mb-3 rounded bg-light border small">
                                    <div class="d-flex justify-content-between"><span>{{ __('Gross + Overtime:') }}</span><strong>TK {{ number_format($data->gross_salary + $data->overtime_amount, 2) }}</strong></div>
                                    <div class="d-flex justify-content-between text-success"><span>{{ __('Bonus (+):') }}</span><strong>TK {{ number_format($data->bonus, 2) }}</strong></div>
                                    <div class="d-flex justify-content-between text-danger"><span>{{ __('Deduction (-):') }}</span><strong>TK {{ number_format($data->deduction, 2) }}</strong></div>
                                    <div class="d-flex justify-content-between text-warning"><span>{{ __('Advance Adjusted (-):') }}</span><strong>TK {{ number_format($data->advance_deduction ?? 0, 2) }}</strong></div>
                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between h6 mb-0"><span>{{ __('Net Cash Payable:') }}</span><strong class="text-primary">TK {{ number_format($data->net_pay, 2) }}</strong></div>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">{{ __('Payment Date *') }}</label>
                                    <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">{{ __('Bank Account *') }}</label>
                                    <select name="bank_id" class="form-control select2" required style="width: 100%">
                                        @foreach($bank_accounts as $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->bank_name }} ({{ $bank->account_no }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">{{ __('Note') }}</label>
                                    <input type="text" name="note" class="form-control" value="{{ $data->note }}" placeholder="{{ __('Optional note') }}">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
                                <button type="submit" class="btn btn-success">{{ __('Confirm Payment') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Adjustment Modal --}}
            <div class="modal fade" id="editModal-{{ $data->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ __('Adjust Salary Sheet') }} — {{ $data->employee?->name }}</h5>
                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        </div>
                        <form action="{{ route('payroll.salary-sheet.update', $data->id) }}" method="POST" class="salary-adjust-form">
                            @csrf
                            <div class="modal-body text-left">
                                <div class="alert alert-info py-2 small">
                                    {{ __('Current Employee Advance Balance:') }} <strong>TK {{ number_format($data->employee?->advance_balance ?? 0, 2) }}</strong>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 form-group">
                                        <label>{{ __('Present Days') }}</label>
                                        <input type="number" name="present_days" class="form-control" value="{{ $data->present_days }}">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>{{ __('Absent Days') }}</label>
                                        <input type="number" name="absent_days" class="form-control" value="{{ $data->absent_days }}">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>{{ __('Late Days') }}</label>
                                        <input type="number" name="late_days" class="form-control" value="{{ $data->late_days }}">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>{{ __('Leave Days') }}</label>
                                        <input type="number" name="leave_days" class="form-control" value="{{ $data->leave_days }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 form-group">
                                        <label class="font-weight-bold">{{ __('Gross Salary') }}</label>
                                        <input type="number" step="0.01" name="gross_salary" class="form-control calc-field calc-gross" value="{{ $data->gross_salary }}">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>{{ __('OT Hours') }}</label>
                                        <input type="number" step="0.01" name="overtime_hours" class="form-control calc-field calc-ot-hours" value="{{ $data->overtime_hours }}">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>{{ __('OT Rate') }}</label>
                                        <input type="number" step="0.01" name="overtime_rate" class="form-control calc-field calc-ot-rate" value="{{ $data->overtime_rate }}">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>{{ __('OT Total (+)') }}</label>
                                        <input type="number" step="0.01" name="overtime_amount" class="form-control calc-field calc-ot-amount" value="{{ $data->overtime_amount }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 form-group">
                                        <label class="text-success font-weight-bold">{{ __('Bonus (+)') }}</label>
                                        <input type="number" step="0.01" min="0" name="bonus" class="form-control calc-field calc-bonus" value="{{ $data->bonus }}">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label class="text-danger font-weight-bold">{{ __('Deduction (-)') }}</label>
                                        <input type="number" step="0.01" min="0" name="deduction" class="form-control calc-field calc-deduction" value="{{ $data->deduction }}">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label class="text-warning font-weight-bold">{{ __('Advance Deduct (-)') }}</label>
                                        <input type="number" step="0.01" min="0" max="{{ $data->employee?->advance_balance ?? 0 }}" name="advance_deduction" class="form-control calc-field calc-advance" value="{{ $data->advance_deduction ?? 0 }}">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label class="font-weight-bold text-primary">{{ __('Net Pay') }}</label>
                                        <input type="number" step="0.01" name="net_pay" class="form-control calc-net font-weight-bold" value="{{ $data->net_pay }}" readonly style="background: #f0f9ff;">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>{{ __('Note') }}</label>
                                    <input type="text" name="note" class="form-control" value="{{ $data->note }}">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
                                <button type="submit" class="btn btn-success">{{ __('Save Adjustments') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @else
            {{-- Reverse Payment Modal --}}
            <div class="modal fade" id="reverseModal-{{ $data->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title text-white"><i class="feather icon-rotate-ccw mr-1"></i> {{ __('Reverse Salary Payment') }}</h5>
                            <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                        </div>
                        <form action="{{ route('payroll.salary-sheet.reverse', $data->id) }}" method="POST">
                            @csrf
                            <div class="modal-body text-left">
                                <div class="alert alert-warning small">
                                    {{ __('Reversing will:') }}
                                    <ul class="mb-0 pl-3">
                                        <li>{{ __('Restore bank balance by') }} <strong>TK {{ number_format($data->paid_amount > 0 ? $data->paid_amount : $data->net_pay, 2) }}</strong></li>
                                        @if(($data->advance_deduction ?? 0) > 0)
                                            <li>{{ __('Restore employee advance balance by') }} <strong>TK {{ number_format($data->advance_deduction, 2) }}</strong></li>
                                        @endif
                                        <li>{{ __('Mark original ledger entries as REVERSED (Full History preserved)') }}</li>
                                        <li>{{ __('Re-open this salary sheet as Pending so you can adjust & re-pay') }}</li>
                                    </ul>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">{{ __('Reason for Reversal *') }}</label>
                                    <textarea name="reverse_reason" class="form-control" rows="3" required placeholder="{{ __('e.g. Wrong bonus amount / incorrect advance deduction') }}"></textarea>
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

        $(document).on('input change', '.salary-adjust-form .calc-field', function() {
            var $f = $(this).closest('.salary-adjust-form');
            var gross = parseFloat($f.find('.calc-gross').val()) || 0;
            var otHours = parseFloat($f.find('.calc-ot-hours').val()) || 0;
            var otRate = parseFloat($f.find('.calc-ot-rate').val()) || 0;
            var otAmount = parseFloat($f.find('.calc-ot-amount').val()) || 0;
            if ($(this).hasClass('calc-ot-hours') || $(this).hasClass('calc-ot-rate')) {
                otAmount = otHours * otRate;
                $f.find('.calc-ot-amount').val(otAmount.toFixed(2));
            }
            var bonus = parseFloat($f.find('.calc-bonus').val()) || 0;
            var deduction = parseFloat($f.find('.calc-deduction').val()) || 0;
            var adv = parseFloat($f.find('.calc-advance').val()) || 0;
            var net = Math.max(0, gross + otAmount + bonus - deduction - adv);
            $f.find('.calc-net').val(net.toFixed(2));
        });
    });
</script>
@endpush
