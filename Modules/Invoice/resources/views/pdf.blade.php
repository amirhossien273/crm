<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">

    <style>
        @page { size: A4; margin: 10mm; }

        @font-face{
            font-family:'IRANSans';
            font-style:normal;
            font-weight:normal;
            src:url("{{ public_path('fonts/iransans/ttf/IRANSansWeb(FaNum).ttf') }}") format('truetype');
        }
        @font-face{
            font-family:'IRANSans';
            font-style:normal;
            font-weight:700;
            src:url("{{ public_path('fonts/iransans/ttf/IRANSansWeb(FaNum)_Bold.ttf') }}") format('truetype');
        }

        html, body { direction: rtl; text-align: right; }
        body{
            font-family:'IRANSans', DejaVu Sans, sans-serif;
            font-size: 10.5px;           /* کوچیک‌تر مثل فاکتور */
            line-height: 1.35;           /* فشرده‌تر */
            color:#111;


        }

        *{ box-sizing:border-box; unicode-bidi:embed; }

        .page{ border:1px solid #cfcfcf; padding:10px; }

        .title{
            text-align:center;
            font-weight:700;
            font-size:16px;
            margin:2px 0 10px;
        }

        table{ width:100%; border-collapse:collapse; table-layout:fixed; } /* مهم */
        td,th{
            border:1px solid #cfcfcf;
            padding:5px 6px;             /* کمتر */
            vertical-align:middle;
            overflow:hidden;             /* مهم برای بهم نریختن */
            word-wrap:break-word;
        }

        th{ background:#e9ecef; font-weight:700; text-align:center; }

        .no-border{ border:0 !important; }
        .bold{ font-weight:700; }
        .muted{ color:#555; }

        /* هدر */
        .head td{ padding:6px 6px; }
        .head .label{ font-weight:700; white-space:nowrap; }
        .head .value{ font-weight:400; }

        /* لوگو */
        .logo{ width:65px; height:auto; }

        /* جدول آیتم‌ها */
        .items th, .items td{ text-align:center; }
        .items td.desc{
            text-align:right;
            line-height:1.5;
        }

        /* جمع‌ها */
        .totals .right{ text-align:right; }
        .totals .center{ text-align:center; }
        .totals .big{ font-size:11px; font-weight:700; }

        /* یادداشت */
        .note td{ border:0; padding:7px; }

        /* توضیحات */
        .descbox td{ height:160px; }
        .descbox .rightcol{ width:55%; vertical-align:top; }
        .descbox .leftcol{ width:45%; }

        /* امضا */
        .sign td{ height:42px; text-align:center; font-weight:700; }
        * {
            letter-spacing: 0 !important;
            word-spacing: 0 !important;
        }

        td, th, span, div {
            text-align: right !important;
        }

    </style>
</head>

<body>
<div class="page">

    <div class="title">{{ fa_pdf('پیش فاکتور') }}</div>

    <table class="head">
        <tr>
            <td style="width:22%; padding:0;">
                <table style="width:100%; border-collapse:collapse;">
                    <tr>
                        <td class="label" style="width:55%;">{{ fa_pdf('شماره پیش فاکتور:') }}</td>
                        <td class="value">{{ $invoice->invoice_number }}</td>
                    </tr>
                    <tr>
                        <td class="label">{{ fa_pdf('تاریخ پیش فاکتور:') }}</td>
                        <td class="value">{{ $invoice->issued_at?->format('Y/m/d') }}</td>
                    </tr>
                </table>
            </td>

            <td style="width:78%; padding:0;">
                <table style="width:100%; border-collapse:collapse;">
                    <tr>
                        <td class="no-border" style="border-bottom:1px solid #cfcfcf !important;">
                            <table style="width:100%; border-collapse:collapse;">
                                <tr>
                                    <td class="no-border" style="width:18%; border-left:1px solid #cfcfcf !important;">
                                        <div class="logo-wrap">
                                            @if(!empty($invoice->seller_logo_url))
                                                <img class="logo" src="{{ $invoice->seller_logo_url }}" alt="logo">
                                            @else
                                                <div class="muted" style="font-size:10px;">{{ fa_pdf('لوگو') }}</div>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="no-border">
                                        <table style="width:100%; border-collapse:collapse;">
                                            <tr>
                                                <td class="no-border">
                                                    <span class="label">{{ fa_pdf('فروشنده:') }}</span>
                                                    <span class="value">{{ fa_pdf($invoice->seller_name ?? '—') }}</span>
                                                </td>
                                                <td class="no-border">
                                                    <span class="label">{{ fa_pdf('شماره اقتصادی:') }}</span>
                                                    <span class="value">{{ $invoice->seller_economic_no ?? '—' }}</span>
                                                </td>
                                                <td class="no-border">
                                                    <span class="label">{{ fa_pdf('شماره ثبت / شناسه ملی:') }}</span>
                                                    <span class="value">{{ $invoice->seller_registration_or_national_id ?? '—' }}</span>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="no-border">
                                                    <span class="label">{{ fa_pdf('استان - شهرستان:') }}</span>
                                                    <span class="value">{{ fa_pdf($invoice->seller_province_city ?? '—') }}</span>
                                                </td>
                                                <td class="no-border">
                                                    <span class="label">{{ fa_pdf('شهر:') }}</span>
                                                    <span class="value">{{ fa_pdf($invoice->seller_city ?? '—') }}</span>
                                                </td>
                                                <td class="no-border">
                                                    <span class="label">{{ fa_pdf('کدپستی:') }}</span>
                                                    <span class="value">{{ $invoice->seller_postal_code ?? '—' }}</span>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="no-border" colspan="2">
                                                    <span class="label">{{ fa_pdf('نشانی:') }}</span>
                                                    <span class="value">{{ fa_pdf($invoice->seller_address ?? '—') }}</span>
                                                </td>
                                                <td class="no-border">
                                                    <span class="label">{{ fa_pdf('تلفن / نمابر:') }}</span>
                                                    <span class="value">{{ $invoice->seller_phone ?? '—' }}</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>

                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td class="no-border">
                            <table style="width:100%; border-collapse:collapse;">
                                <tr>
                                    <td class="no-border">
                                        <span class="label">{{ fa_pdf('خریدار:') }}</span>
                                        <span class="value">
                                            {{ fa_pdf($invoice->customer_first_name) }}
                                            {{ fa_pdf($invoice->customer_last_name) }}
                                        </span>
                                    </td>
                                    <td class="no-border">
                                        <span class="label">{{ fa_pdf('کد ملی:') }}</span>
                                        <span class="value">{{ $invoice->customer_national_id ?? '—' }}</span>
                                    </td>
                                    <td class="no-border">
                                        <span class="label">{{ fa_pdf('شماره موبایل:') }}</span>
                                        <span class="value">{{ $invoice->customer_mobile ?? '—' }}</span>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="no-border">
                                        <span class="label">{{ fa_pdf('استان - شهرستان:') }}</span>
                                        <span class="value">{{ fa_pdf($invoice->customer_province_city ?? '—') }}</span>
                                    </td>
                                    <td class="no-border">
                                        <span class="label">{{ fa_pdf('شهر:') }}</span>
                                        <span class="value">{{ fa_pdf($invoice->customer_city ?? '—') }}</span>
                                    </td>
                                    <td class="no-border">
                                        <span class="label">{{ fa_pdf('کدپستی:') }}</span>
                                        <span class="value">{{ $invoice->customer_postal_code ?? '—' }}</span>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="no-border" colspan="2">
                                        <span class="label">{{ fa_pdf('نشانی:') }}</span>
                                        <span class="value">{{ fa_pdf($invoice->customer_address ?? '—') }}</span>
                                    </td>
                                    <td class="no-border">
                                        <span class="label">{{ fa_pdf('تلفن / نمابر:') }}</span>
                                        <span class="value">{{ $invoice->customer_phone ?? '—' }}</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

    <table class="items" style="margin-top:10px;">
        <thead>
        <tr>
            <th style="width:5%;">{{ ('ردیف') }}</th>
            <th style="width:9%;">{{ fa_pdf('کد کالا') }}</th>
            <th>{{ fa_pdf('شرح کالا یا خدمات') }}</th>
            <th style="width:8%;">{{ fa_pdf('تعداد') }}</th>
            <th style="width:12%;">{{ fa_pdf('مبلغ واحد') }}</th>
            <th style="width:12%;">{{ fa_pdf('مبلغ کل') }}</th>
            <th style="width:10%;">{{ fa_pdf('تخفیف') }}</th>
            <th style="width:14%;">{{ fa_pdf('مبلغ کل پس از تخفیف') }}</th>
            <th style="width:14%;">{{ fa_pdf('مبلغ نهایی') }}</th>
        </tr>
        </thead>

        <tbody>
        @foreach($invoice->items as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->product_code ?? '—' }}</td>
                <td class="desc">
                    <div class="bold">{{ fa_pdf($item->product_name) }}</div>
                    @if(!empty($item->description))
                        <div class="muted">{{ fa_pdf($item->description) }}</div>
                    @endif
                </td>
                <td>{{ number_format($item->quantity) }}</td>
                <td>{{ number_format($item->unit_price) }}</td>
                <td>{{ number_format($item->total_price) }}</td>
                <td>{{ number_format($item->discount_amount ?? 0) }}</td>
                <td>{{ number_format($item->total_after_discount ?? ($item->total_price - ($item->discount_amount ?? 0))) }}</td>
                <td>{{ number_format($item->final_amount ?? ($item->total_price - ($item->discount_amount ?? 0))) }}</td>
            </tr>
        @endforeach
        </tbody>

        <tfoot>
        <tr class="totals">
            <td colspan="8" class="right bold">{{ fa_pdf('جمع کل') }}</td>
            <td class="bold">{{ number_format($invoice->total_amount ?? $invoice->items->sum('final_amount')) }}</td>
        </tr>

        <tr class="totals">
            <td colspan="2" class="right bold">{{ fa_pdf('تخفیف کل') }}</td>
            <td colspan="2" class="center bold">{{ number_format($invoice->total_discount ?? 0) }}</td>

            <td colspan="2" class="right bold">{{ fa_pdf('تعداد کل') }}</td>
            <td class="center bold">{{ number_format($invoice->items->sum('quantity')) }}</td>

            <td colspan="2" class="right big">
                {{ fa_pdf('قابل پرداخت:') }}
                {{ number_format($invoice->payable_amount) }}
                <span class="muted">{{ fa_pdf('ریال') }}</span>
            </td>
        </tr>
        </tfoot>
    </table>

    <table class="note">
        <tr>
            <td class="muted">
                {{ fa_pdf('مدت اعتبار پیش فاکتور ۳ روز از تاریخ انتشار می‌باشد.') }}
            </td>
        </tr>
    </table>

    <table class="descbox" style="margin-top:10px;">
        <tr>
            <td class="leftcol"></td>
            <td class="rightcol">
                <div class="bold" style="margin-bottom:6px;">{{ fa_pdf('توضیحات:') }}</div>

                <div style="line-height:1.9;">
                    <div>{{ fa_pdf('شماره حساب:') }} <span class="bold">{{ $invoice->bank_account_no ?? '—' }}</span></div>
                    <div>{{ fa_pdf('شماره کارت:') }} <span class="bold">{{ $invoice->bank_card_no ?? '—' }}</span></div>
                    <div>{{ fa_pdf('شماره شبا:') }} <span class="bold">{{ $invoice->bank_iban ?? '—' }}</span></div>
                    <div>{{ fa_pdf('به نام:') }} <span class="bold">{{ fa_pdf($invoice->bank_owner_name ?? ($invoice->seller_name ?? '—')) }}</span></div>
                    <div>{{ fa_pdf('بانک:') }} <span class="bold">{{ fa_pdf($invoice->bank_name ?? '—') }}</span></div>
                </div>

                @if(!empty($invoice->notes))
                    <div style="margin-top:10px; line-height:1.8;">
                        {!! nl2br(e(fa_pdf($invoice->notes))) !!}
                    </div>
                @endif
            </td>
        </tr>
    </table>

    <table class="sign" style="margin-top:10px;">
        <tr>
            <td style="width:50%;">{{ fa_pdf('مهر و امضا فروشنده') }}</td>
            <td style="width:50%;">{{ fa_pdf('مهر و امضا خریدار') }}</td>
        </tr>
    </table>

</div>
</body>
</html>
