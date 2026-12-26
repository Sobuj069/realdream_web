@extends('backend.layouts.master')
@section('section-title', __('Payroll'))
@section('page-title', __('Salary Payslip'))

@section('action-button')
    <button type="button" class="btn add_list_btn" onclick="window.print()">
        <i class="feather icon-printer mr-1"></i> {{ __('Print Payslip') }}
    </button>
    <a href="{{ route('payroll.salary-sheet.index') }}" class="btn btn-secondary ml-1">{{ __('Back') }}</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card_style p-4" id="payslip-area">
            <div class="text-center border-bottom pb-3 mb-4">
                <h3 class="font-weight-bold mb-1">{{ get_setting('com_name') ?: 'Real Dream' }}</h3>
                <p class="mb-0 text-muted small">{{ get_setting('com_address') ?: 'Dhaka, Bangladesh' }} | {{ get_setting('com_phone') ?: '' }}</p>
                <h5 class="mt-3 font-weight-bold text-uppercase">{{ __('Salary Payslip') }} — {{ date('F', mktime(0, 0, 0, $sheet->month, 1)) }} {{ $sheet->year }}</h5>
                <span class="badge {{ $sheet->status == 1 ? 'badge-success' : 'badge-warning' }} px-3 py-1">
                    {{ $sheet->status == 1 ? __('PAID') : __('PENDING') }}
                </span>
            </div>

            <div class="row mb-4 small">
                <div class="col-md-6">
                    <div><strong>{{ __('Employee Name:') }}</strong> {{ $sheet->employee?->name }}</div>
                    <div><strong>{{ __('Phone:') }}</strong> {{ $sheet->employee?->phone }}</div>
                    <div><strong>{{ __('Department:') }}</strong> {{ $sheet->employee?->department?->name ?? '-' }}</div>
                    <div><strong>{{ __('Designation:') }}</strong> {{ $sheet->employee?->designation?->name ?? '-' }}</div>
                </div>
                <div class="col-md-6 text-md-right">
                    <div><strong>{{ __('Branch:') }}</strong> {{ $sheet->branch?->name ?? '-' }}</div>
                    <div><strong>{{ __('Payment Date:') }}</strong> {{ $sheet->payment_date ?? '-' }}</div>
                    <div><strong>{{ __('Bank / Account:') }}</strong> {{ $sheet->bank?->bank_name ?? '-' }}</div>
                    <div><strong>{{ __('Attendance:') }}</strong> P: {{ $sheet->present_days }} | A: {{ $sheet->absent_days }} | L: {{ $sheet->late_days }}</div>
                </div>
            </div>

            <table class="table table-bordered">
                <thead class="bg-light">
                    <tr>
                        <th>{{ __('Earnings') }}</th>
                        <th class="text-right">{{ __('Amount (TK)') }}</th>
                        <th>{{ __('Deductions') }}</th>
                        <th class="text-right">{{ __('Amount (TK)') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ __('Gross Salary') }}</td>
                        <td class="text-right">{{ number_format($sheet->gross_salary, 2) }}</td>
                        <td>{{ __('Other Deduction') }}</td>
                        <td class="text-right">{{ number_format($sheet->deduction, 2) }}</td>
                    </tr>
                    <tr>
                        <td>{{ __('Overtime') }} ({{ $sheet->overtime_hours }} hrs)</td>
                        <td class="text-right">{{ number_format($sheet->overtime_amount, 2) }}</td>
                        <td>{{ __('Advance Adjusted') }}</td>
                        <td class="text-right">{{ number_format($sheet->advance_deduction ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <td>{{ __('Bonus') }}</td>
                        <td class="text-right">{{ number_format($sheet->bonus, 2) }}</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr class="font-weight-bold bg-light">
                        <td>{{ __('Total Earnings') }}</td>
                        <td class="text-right">{{ number_format($sheet->gross_salary + $sheet->overtime_amount + $sheet->bonus, 2) }}</td>
                        <td>{{ __('Total Deductions') }}</td>
                        <td class="text-right">{{ number_format($sheet->deduction + ($sheet->advance_deduction ?? 0), 2) }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="font-weight-bold" style="font-size: 16px;">
                        <td colspan="3" class="text-right">{{ __('Net Payable / Paid Amount') }}</td>
                        <td class="text-right text-primary">TK {{ number_format($sheet->net_pay, 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            @if($sheet->reverse_reason)
                <div class="alert alert-danger small mt-2">
                    <strong>{{ __('Last Reversal History:') }}</strong> {{ $sheet->reverse_reason }}
                    ({{ $sheet->reverser?->name }} — {{ $sheet->reversed_at?->format('d M Y, h:i A') }})
                </div>
            @endif

            @if($sheet->note)
                <p class="small text-muted mt-2"><strong>{{ __('Note:') }}</strong> {{ $sheet->note }}</p>
            @endif

            <div class="row mt-5 pt-4 text-center small">
                <div class="col-6">
                    <div class="border-top pt-2 mx-4">{{ __('Employee Signature') }}</div>
                </div>
                <div class="col-6">
                    <div class="border-top pt-2 mx-4">{{ __('Authorized Signature') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
@media print {
    body * { visibility: hidden; }
    #payslip-area, #payslip-area * { visibility: visible; }
    #payslip-area { position: absolute; left: 0; top: 0; width: 100%; border: none !important; box-shadow: none !important; }
}
</style>
@endsection
