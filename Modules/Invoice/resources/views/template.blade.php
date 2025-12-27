<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans;
            direction: rtl;
            margin: 20px;
            font-size: 12px;
        }

        .header {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td, th {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
        }

        .no-border td {
            border: none;
        }

        .gray {
            background: #eaeaea;
            font-weight: bold;
        }

        .text-right { text-align: right }
    </style>
</head>
<body>

<div class="header">
    {{ $title }}
</div>

{{-- اطلاعات فروشنده --}}
<table class="no-border">
    <tr>
        <td class="text-right">
            <strong>فروشنده:</strong> {{ config('company.name', 'شرکت نمونه') }}<br>
            <strong>شناسه ملی:</strong> {{ config('company.national_id', '-') }}<br>
            <strong>نشانی:</strong> {{ config('company.address', '-') }}
        </td>
        <td class="text-right">
            <strong>شماره فاکتور:</strong> {{ $invoice->invoice_number }}<br>
            <strong>تاریخ:</strong> {{ $invoice->issued_at?->format('Y/m/d') }}
        </td>
    </tr>
</table>

<br>

{{-- اطلاعات خریدار --}}
<table>
    <tr class="gray">
        <td colspan="4">مشخصات خریدار</td>
    </tr>
    <tr>
        <td>نام</td>
        <td>{{ $invoice->customer_first_name }}</td>
        <td>نام خانوادگی</td>
        <td>{{ $invoice->customer_last_name }}</td>
    </tr>
    <tr>
        <td>شماره تماس</td>
        <td>{{ $invoice->customer_mobile }}</td>
        <td>کد ملی</td>
        <td>{{ $invoice->customer_national_code }}</td>
    </tr>
    <tr>
        <td colspan="4" class="text-right">
            نشانی: {{ $invoice->customer_address }}
        </td>
    </tr>
</table>

<br>

{{-- اقلام فاکتور --}}
<table>
    <thead>
    <tr class="gray">
        <th>ردیف</th>
        <th>شرح کالا / خدمات</th>
        <th>تعداد</th>
        <th>مبلغ واحد (ریال)</th>
        <th>جمع کل (ریال)</th>
    </tr>
    </thead>
    <tbody>
    @foreach($invoice->items as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td class="text-right">
                {{ $item->product_name }}
            </td>
            <td>{{ $item->quantity }}</td>
            <td>{{ number_format($item->unit_price) }}</td>
            <td>{{ number_format($item->total_price) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<br>

{{-- جمع‌بندی --}}
<table>
    <tr>
        <td>جمع کل</td>
        <td>{{ number_format($invoice->total_items_amount) }}</td>
    </tr>
    <tr>
        <td>تخفیف</td>
        <td>{{ number_format($invoice->total_discount) }}</td>
    </tr>
    <tr>
        <td>مالیات</td>
        <td>{{ number_format($invoice->total_tax) }}</td>
    </tr>
    <tr class="gray">
        <td>مبلغ قابل پرداخت</td>
        <td>{{ number_format($invoice->payable_amount) }}</td>
    </tr>
</table>

<br>

{{-- مبلغ به حروف --}}
<p>
    <strong>مبلغ به حروف:</strong>
    {{ \Illuminate\Support\Str::of($invoice->payable_amount)->replace(',', '') }} ریال
</p>

<br>

{{-- امضا --}}
<table class="no-border">
    <tr>
        <td style="text-align:center">
            مهر و امضای فروشنده
        </td>
        <td style="text-align:center">
            مهر و امضای خریدار
        </td>
    </tr>
</table>

</body>
</html>
