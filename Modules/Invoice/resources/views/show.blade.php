<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>پیش‌فاکتور</title>
    <style>
        body { font-family: DejaVu Sans; }
        table { width:100%; border-collapse: collapse; margin-top:20px }
        th, td { border:1px solid #000; padding:6px; text-align:center }
        .no-border td { border:none }
    </style>
</head>
<body>

<h3 style="text-align:center">پیش فاکتور</h3>

<table class="no-border">
    <tr>
        <td>شماره فاکتور: {{ $invoice->invoice_number }}</td>
        <td>تاریخ: {{ $invoice->issued_at?->format('Y/m/d') }}</td>
    </tr>
</table>

<hr>

<h4>مشخصات خریدار</h4>
<table>
    <tr>
        <td>نام:</td>
        <td>{{ $invoice->customer_first_name }}</td>
        <td>نام خانوادگی:</td>
        <td>{{ $invoice->customer_last_name }}</td>
    </tr>
    <tr>
        <td>شماره موبایل:</td>
        <td>{{ $invoice->customer_mobile }}</td>
        <td>کد ملی:</td>
        <td>{{ $invoice->customer_national_code }}</td>
    </tr>
    <tr>
        <td colspan="4">آدرس: {{ $invoice->customer_address }}</td>
    </tr>
</table>

<h4>اقلام فاکتور</h4>
<table>
    <thead>
    <tr>
        <th>#</th>
        <th>شرح کالا / خدمات</th>
        <th>تعداد</th>
        <th>قیمت واحد</th>
        <th>جمع</th>
    </tr>
    </thead>
    <tbody>
    @foreach($invoice->items as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->product_name }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ number_format($item->unit_price) }}</td>
            <td>{{ number_format($item->total_price) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<h4>جمع کل</h4>
<table>
    <tr>
        <td>جمع کالا:</td>
        <td>{{ number_format($invoice->total_items_amount) }}</td>
    </tr>
    <tr>
        <td>تخفیف:</td>
        <td>{{ number_format($invoice->total_discount) }}</td>
    </tr>
    <tr>
        <td>مالیات:</td>
        <td>{{ number_format($invoice->total_tax) }}</td>
    </tr>
    <tr>
        <td><strong>مبلغ قابل پرداخت:</strong></td>
        <td><strong>{{ number_format($invoice->payable_amount) }}</strong></td>
    </tr>
</table>

<a href="{{ route('invoices.pdf', $invoice) }}">⬇ دانلود PDF</a>

</body>
</html>
