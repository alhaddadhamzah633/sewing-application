<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

class PdfItemsController extends Controller
{
    public function print()
    {
        // مجلد مؤقت
        $temp = storage_path('app/mpdf');
        if (!File::exists($temp)) File::makeDirectory($temp, 0775, true);

        // إعداد الخط العربي
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
            'tempDir' => $temp,
            'fontDir' => array_merge($fontDirs, [public_path('fonts/amiri')]),
            'fontdata' => $fontData + [
                'amiri' => [
                    'R'  => 'Amiri-Regular.ttf',
                    'B'  => 'Amiri-Bold.ttf',
                    'I'  => 'Amiri-Italic.ttf',
                    'BI' => 'Amiri-BoldItalic.ttf',
                ],
            ],
            'default_font' => 'amiri',
        ]);
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
        $mpdf->SetDirectionality('rtl');

        // دالة لتحويل الصورة إلى data URI
        $toDataUri = function (?string $absPath): ?string {
            if (!$absPath || !is_file($absPath)) return null;
            $mime = @mime_content_type($absPath) ?: 'image/png';
            $bin  = @file_get_contents($absPath);
            if ($bin === false) return null;
            return 'data:' . $mime . ';base64,' . base64_encode($bin);
        };

        // شعار عام بجانب كل صورة
        // ضع الشعار في public/images/logo.png أو عدل المسار
        $logoAbs  = public_path('images/kader.jpg');
        $logoUri  = $toDataUri($logoAbs);

        // جلب الأصناف
        // image_path مخزّن عادةً في قرص public مثل: sample/s1.png
        $items = Item::select('id','name','price','image_path')->get()->map(function ($it) use ($toDataUri) {
            $abs = null;
            if ($it->image_path) {
                // لو كان مسارًا مطلقًا استخدمه كما هو، وإلا اعتبره من قرص public
                $isAbsolute = str_starts_with($it->image_path, DIRECTORY_SEPARATOR)
                           || preg_match('~^[A-Za-z]:[\\\\/]~', $it->image_path);
                $abs = $isAbsolute ? $it->image_path : Storage::disk('public')->path($it->image_path);
            }
            $it->img_uri = $toDataUri($abs);
            return $it;
        });

        $html = view('prints.items', compact('items','logoUri'))->render();

        $mpdf->WriteHTML($html);
        return response($mpdf->Output('items.pdf','I'))->header('Content-Type','application/pdf');
    }
}
