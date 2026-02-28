<?php

namespace App\Http\Controllers;

use Mpdf\Mpdf;
use Illuminate\Support\Carbon;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Mpdf\HTMLParserMode;
use Mpdf\Output\Destination;
use App\Models\DetailInvoice;
use Picqer\Barcode\BarcodeGeneratorPNG;

class PdfController extends Controller
{
    public function measurementsPdf(int $id)
    {
        // جلب الفاتورة مع كل العلاقات اللازمة
        $invoice = DetailInvoice::with([
            'customer',
            'orderItems.item',
            'orderItems.cutter',
            'orderItems.tailor',
            'orderItems.detailType',
            'orderItems.accessories.accessoryType',
            'orderItems.accessories.embroideryType',
            'orderItems.orderMeasurements.measurementEncoding',
            'orderItems.orderItemImages.image',
            'payments',
        ])->findOrFail($id);

        // حساب المبالغ على مستوى الفاتورة (كما هو)
        $paid            = $invoice->payments->where('status', '!=', 'ملغى')->sum('paid_amount');
        $ordersTotal     = $invoice->orderItems->sum('total');
        $accessoriesTotal = $invoice->orderItems->flatMap->accessories->sum('total');
        $remaining_amount = max(0, ($ordersTotal + $accessoriesTotal) - $paid);

        // إعداد الخطوط والـ mPDF
        $defCfg   = (new ConfigVariables())->getDefaults();
        $fontDirs = $defCfg['fontDir'];
        $defFont  = (new FontVariables())->getDefaults();
        $fontData = $defFont['fontdata'];

        if (!is_dir(storage_path('app/mpdf-cache'))) {
            @mkdir(storage_path('app/mpdf-cache'), 0775, true);
        }

        $hasTajawal = is_file(resource_path('fonts/Tajawal-Regular.ttf'))
                   && is_file(resource_path('fonts/Tajawal-Bold.ttf'));

        $mpdf = new Mpdf([
            'mode'             => 'utf-8',
            'format'           => 'A4',
            'margin_left'      => 10,
            'margin_right'     => 10,
            'margin_top'       => 10,
            'margin_bottom'    => 10,
            'tempDir'          => storage_path('app/mpdf-cache'),
            'fontDir'          => $hasTajawal ? array_merge($fontDirs, [resource_path('fonts')]) : $fontDirs,
            'fontdata'         => $hasTajawal ? $fontData + [
                'tajawal' => [
                    'R' => 'Tajawal-Regular.ttf',
                    'B' => 'Tajawal-Bold.ttf',
                ],
            ] : $fontData,
            'default_font'     => $hasTajawal ? 'tajawal' : 'dejavusans',
            'autoScriptToLang' => true,
            'autoLangToFont'   => true,
            'useOTL'           => 0xFF,
            'useKashida'       => 75,
        ]);

        $mpdf->SetDirectionality('rtl');
        $mpdf->showImageErrors = true;

        // CSS مرة واحدة
        $css = file_get_contents(resource_path('pdf/measurements.css'));
        $mpdf->WriteHTML($css, HTMLParserMode::HEADER_CSS);

        // بيانات عامة على مستوى الفاتورة
        $invoiceNo = $invoice->invoice_number;

        // باركود ثابت لرقم الفاتورة
        $genPng = new BarcodeGeneratorPNG();
        $barcodeDataUri = 'data:image/png;base64,' . base64_encode(
            $genPng->getBarcode($invoiceNo, $genPng::TYPE_CODE_128, 2, 50)
        );

        // دالة تنسيق الأرقام
        $numfmt = function ($v) {
            if ($v === null) return '';
            $s = number_format((float) $v, 2, '.', '');
            return rtrim(rtrim($s, '0'), '.');
        };

        // لو ما فيش طلبات نهائياً
        if ($invoice->orderItems->isEmpty()) {
            abort(404, 'لا توجد طلبات لهذه الفاتورة');
        }

        // تكرار على كل OrderItem لعمل صفحة مستقلة بنفس التصميم
        foreach ($invoice->orderItems as $index => $orderItem) {

            // لو مش أول صفحة، أضف صفحة جديدة
            if ($index > 0) {
                $mpdf->AddPage();
            }

            // بيانات خاصة بهذا الطلب
            $detailType = optional($orderItem->detailType)->name ?? '—';
            $fabricType = $orderItem->fabric_type ?? '—';
            $cutterName = optional($orderItem->cutter)->name ?? '—';
            $tailorName = optional($orderItem->tailor)->name ?? '—';
            $thobesCount = (int) ($orderItem->quantity ?? 0); // عدد الثياب لهذا الطلب

            // صور هذا الطلب
            // استخدم العلاقة المحمّلة مسبقاً ورتّبها
            $imgRows = $orderItem->orderItemImages
                ->sortBy('id')
                ->values();

            // مسارات الصور + المسار كما في القاعدة
            $imageItems = $imgRows->map(function ($r) {
                $db = $r->image->path ?? '';                     // مثل: "uploads\file.png"
                $rel = ltrim(str_replace('\\', '/', $db), '/');  // → uploads/file.png
                $abs = str_replace('\\', '/', public_path($rel)); // مسار فعلي في public

                return [
                    'db'  => $db,
                    'src' => is_file($abs) ? $abs : null,
                ];
            })->filter(fn ($x) => $x['db'] || $x['src'])->values()->all();

            // أسماء الصور + القيمة+الملاحظة
            $pairs = $imgRows->map(function ($r) use ($numfmt) {
                $val  = $numfmt($r->value);              // قيمة رقمية منسّقة أو ''
                $note = trim((string) $r->note);         // الملاحظة أو ''
                $value = $val;

                if ($note !== '') {
                    $value = ($val !== '') ? "{$val} - {$note}" : $note;
                }

                return [
                    'label' => $r->image->name ?? '',
                    'value' => $value,
                ];
            })->values()->all();

            // مقاسات هذا الطلب فقط
            $measures = $orderItem->orderMeasurements
                ->sortBy(fn ($m) => $m->measurementEncoding->order ?? PHP_INT_MAX)
                ->mapWithKeys(fn ($m) => [
                    $m->measurementEncoding->name => $numfmt($m->value),
                ])
                ->toArray();

            // إكسسوارات هذا الطلب فقط
            $accessoryRows = $orderItem->accessories->map(function ($a) {
                return [
                    'accessory_no'   => $a->accessoryType->id ?? null, // عدّل لو عندك عمود آخر
                    'accessory_type' => optional($a->accessoryType)->type,
                    'embroidery_no'  => $a->embroidery_no ?? $a->emb_no ?? null,
                    'embroidery_type'=> optional($a->embroideryType)->type,
                ];
            })->filter(fn ($r) => array_filter($r))->values()->all();

            // بيانات تُمرَّر للـ Blade (نفس المتغيّرات التي تستخدمها)
            $data = [
                'invoice_no'    => $invoiceNo,
                'date'          => optional(Carbon::parse($invoice->date))->format('d-m-Y'),
                'delivery_date' => optional(Carbon::parse($invoice->delivery_date))->format('d-m-Y'),
                'customer'      => $invoice->customer->name ?? '',
                'customer_code' => $invoice->customer->id ?? '',
                'phone'         => $invoice->customer->phone ?? '',
                'remain'        => $remaining_amount,              // المتبقي على الفاتورة ككل
                'detail_type'   => $detailType ?: '—',             // نوع التفصيل لهذا الطلب
                'fabric_type'   => $fabricType,                    // نوع القماش لهذا الطلب
                'thobes_count'  => $thobesCount,                   // عدد الثياب لهذا الطلب
                'cutter_name'   => $cutterName,
                'tailor_name'   => $tailorName,
                'note'          => $invoice->note ?? '—',
            ];

            // رندر نفس القالب لكل طلب
            $html = view('prints.measurements_test', [
                'barcodeDataUri' => $barcodeDataUri,   // نفس باركود الفاتورة
                'imageItems'     => $imageItems,
                'pairs'          => $pairs,
                'measures'       => $measures,
                'accessoryRows'  => $accessoryRows,
            ] + $data)->render();

            $mpdf->WriteHTML($html, HTMLParserMode::HTML_BODY);
        }

        // إخراج الملف
        $pdf = $mpdf->Output('measurements.pdf', Destination::STRING_RETURN);

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="measurements.pdf"',
        ]);
    }

    /**
     * طباعة فاتورة التفصيل (ملخص للعميل: بنود، إجمالي، مدفوع، متبقي)
     */
    public function detailInvoicePdf(int $id)
    {
        $invoice = DetailInvoice::with(['customer', 'orderItems.item', 'orderItems.accessories', 'payments'])
            ->findOrFail($id);

        $totalAmount = (float) ($invoice->total_amount ?? ($invoice->orderItems->sum('total') + $invoice->orderItems->flatMap->accessories->sum('total')));
        $paidAmount = (float) ($invoice->paid_amount ?? $invoice->payments->where('status', '!=', 'ملغى')->sum('paid_amount'));
        $remainingAmount = max(0, $totalAmount - $paidAmount);

        $html = view('pdf.detail-invoice', [
            'invoice' => $invoice,
            'totalAmount' => $totalAmount,
            'paidAmount' => $paidAmount,
            'remainingAmount' => $remainingAmount,
        ])->render();

        $defCfg = (new ConfigVariables())->getDefaults();
        $fontDirs = $defCfg['fontDir'];
        $defFont = (new FontVariables())->getDefaults();
        $fontData = $defFont['fontdata'];

        if (!is_dir(storage_path('app/mpdf-cache'))) {
            @mkdir(storage_path('app/mpdf-cache'), 0775, true);
        }

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 15,
            'margin_bottom' => 15,
            'tempDir' => storage_path('app/mpdf-cache'),
            'fontDir' => $fontDirs,
            'fontdata' => $fontData,
            'default_font' => 'dejavusans',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);

        $mpdf->SetDirectionality('rtl');
        $mpdf->WriteHTML($html, HTMLParserMode::HTML_BODY);
        $pdf = $mpdf->Output('detail-invoice-' . $invoice->invoice_number . '.pdf', Destination::STRING_RETURN);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="detail-invoice-' . $invoice->invoice_number . '.pdf"',
        ]);
    }
}
