<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
</head>
<body>
<div class="page">
  <div class="box">

    {{-- رأس --}}
    <table class="nogap" style="width:100%">
      <tr>
        <td style="width:15%">
          <div style="background:#ffe9b6;color:#2b2b2b">
            <span>رقم الفاتورة:</span>
          </div>
          <div style="margin-bottom:8px"><span>التاريخ:</span></div>
          <div style="margin-bottom:8px"><span>تاريخ التسليم:</span></div>
          <div style="margin-bottom:8px"><span>اسم العميل:</span></div>
          <div style="margin-bottom:8px"><span>كود العميل:</span></div>
          <div style="margin-bottom:8px"><span>رقم الجوال:</span></div>
          <div><span>المبلغ المتبقي:</span></div>
        </td>
        <td style="width:15%">
          <div style="background:#ffe9b6;color:#2b2b2b">
            <span class="tag" style="background:#ffe9b6;color:#2b2b2b;font-weight:700">{{ $invoice_no }}</span>
          </div>

          <div style="margin-bottom:8px"><span class="tag">{{ $date }}</span></div>
          <div style="margin-bottom:8px"><span class="tag">{{ $delivery_date }}</span></div>
          <div style="margin-bottom:8px"><span style="font-weight:700">{{ $customer }}</span></div>
          <div style="margin-bottom:8px"><span style="font-weight:700">{{ $customer_code }}</span></div>
          <div style="margin-bottom:8px"><span style="font-weight:700">{{ $phone }}</span></div>
          <div><span class="tag" style="background:#ffe9b6;color:#2b2b2b">{{ number_format($remain,2) }} ريال</span></div>
        </td>

        <td style="width:70%;padding-right:12px;border-right:1px solid #e5e7eb">
          <div class="klogo">KM</div>
          <div style="font-weight:700">كادر متخصص</div>
          <div style="color:#6b7280">للخياطة الرجالية</div>
          <div style="color:#6b7280;font-size:11px">www.kader7.com</div>
        </td>
      </tr>
    </table>

    <hr/>

    {{-- شريط بيانات + باركود --}}
    <table class="tbl" style="width:100%">
      <tr>
        <td style="width:33%">
          <div>نوع التفصيل: <span style="font-weight:800">{{ $detail_type }}</span></div>
          <div style="height:6px"></div>
          <div class="chip barcode">
            <img src="{{ $barcodeDataUri }}" alt="barcode" style="margin:6px auto 0;width:100px;height:30px;">
          </div>
          <div style="color:#6b7280;text-align:center;font-size:11px;margin-top:4px">www.kader7.com</div>
        </td>
        <td style="width:33%"><div>عدد الثياب: <span style="font-weight:800">{{ $thobes_count }}</span></div></td>
        <td style="width:33%"><div>نوع القماش: <span style="font-weight:800">{{ $fabric_type }}</span></div></td>
      </tr>
    </table>

    {{-- شبكة المقاسات: نفس تصميمك لكن ديناميكية 6 أعمدة --}}
    <table class="grid1" style="width:100%">
      @foreach(collect($measures)->chunk(6) as $chunk)
        {{-- صف الأسماء --}}
        <tr style="border:0.25pt solid #111827;padding:4pt 6pt;text-align:center;background:#f3f4f6;">
          @foreach($chunk as $name => $val)
            <td>
              <div class="measure"><span class="lbl">{{ $name }}</span></div>
            </td>
          @endforeach
          @for($i = count($chunk); $i < 6; $i++)
            <td><div class="measure"><span class="lbl">&nbsp;</span></div></td>
          @endfor
        </tr>
        {{-- صف القيم --}}
        <tr>
          @foreach($chunk as $name => $val)
            <td>
              <div class="measure"><span class="mval">{{ $val }}</span></div>
            </td>
          @endforeach
          @for($i = count($chunk); $i < 6; $i++)
            <td><div class="measure"><span class="mval">&nbsp;</span></div></td>
          @endfor
        </tr>
      @endforeach
    </table>

    <hr/>

    @if(!empty($accessoryRows))
      {{-- جدول الاكسسوارات والتطريز --}}
      <table style="width:100%;border-collapse:collapse;table-layout:fixed;margin-top:8px;">
        <thead>
          <tr>
            <th style="width:20%;border:0.25pt solid #111827;padding:4pt 6pt;text-align:center;background:#f3f4f6;">رقم اكسسوار</th>
            <th style="width:30%;border:0.25pt solid #111827;padding:4pt 6pt;text-align:center;background:#f3f4f6;">نوع اكسسوار</th>
            <th style="width:20%;border:0.25pt solid #111827;padding:4pt 6pt;text-align:center;background:#f3f4f6;">رقم التطريز</th>
            <th style="width:30%;border:0.25pt solid #111827;padding:4pt 6pt;text-align:center;background:#f3f4f6;">نوع التطريز</th>
          </tr>
        </thead>
        <tbody>
          @foreach($accessoryRows as $row)
            <tr style="page-break-inside:avoid;">
              <td style="border:0.25pt solid #111827;padding:3pt 6pt;text-align:center;">{{ $row['accessory_no'] }}</td>
              <td style="border:0.25pt solid #111827;padding:3pt 6pt;text-align:right;">{{ $row['accessory_type'] }}</td>
              <td style="border:0.25pt solid #111827;padding:3pt 6pt;text-align:center;">{{ $row['embroidery_no'] }}</td>
              <td style="border:0.25pt solid #111827;padding:3pt 6pt;text-align:right;">{{ $row['embroidery_type'] }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
      <hr/>
    @endif

    {{-- شبكة الصور + الأسماء + القيم: 6 أعمدة في الصف. إذا فشلت الصورة نطبع path --}}
    <table class="photogrid" style="width:100%;table-layout:fixed;border-collapse:collapse;">
      @php
        // كل عنصر: ['src'=>مسار مطلق أو null, 'db'=>المسار كما في القاعدة]
        $imgs   = $imageItems ?? [];
        $icount = count($imgs);
        $idx    = 0;
      @endphp

      @foreach(collect($pairs)->chunk(6) as $chunk)
        {{-- صف الصور أو المسارات --}}
        <tr class="rowimg">
          @foreach($chunk as $p)
            @php $img = $icount ? $imgs[$idx % $icount] : null; $idx++; @endphp
            <td style="text-align:center;vertical-align:middle;">
              @if($img && !empty($img['src']))
                <img src="{{ $img['src'] }}" alt="img{{ $idx }}" width="120" height="90" style="display:block;margin:0 auto;">
              @elseif($img && !empty($img['db']))
                <div style="font-size:10px;direction:ltr;word-break:break-all;">
                  {{ $img['db'] }}
                </div>
              @endif
            </td>
          @endforeach
        </tr>

        {{-- صف الأسماء --}}
        <tr class="rowtitle">
          @foreach($chunk as $p)
            <td style="text-align:center;">{{ $p['label'] }}</td>
          @endforeach
        </tr>

        {{-- صف القيم --}}
        <tr class="rowprice">
          @foreach($chunk as $p)
            <td style="text-align:center;">{{ $p['value'] }}</td>
          @endforeach
        </tr>
      @endforeach
    </table>

    <hr/>

    {{-- أسفل --}}
    <table class="tbl" style="width:100%">
      <tr>
        <td style="width:25%"><div>المبلغ المتبقي: <span style="font-weight:700">{{ (int)$remain }}</span></div></td>
        <td style="width:25%"><div>اسم العميل: <span style="font-weight:700">{{ $customer }}</span></div></td>
        <td style="width:16.66%"><div>عدد الثياب: <span style="font-weight:700">{{ $thobes_count }}</span></div></td>
        <td style="width:16.66%"><div>اسم القصاص: <span style="font-weight:700">{{ $cutter_name }}</span></div></td>
        <td style="width:16.66%"><div>اسم الخياط: <span style="font-weight:700">{{ $tailor_name }}</span></div></td>
      </tr>
      <tr>
        <td style="width:25%"><div>رقم الفاتورة: <span style="font-weight:700">{{ $invoice_no }}</span></div></td>
        <td style="width:25%"><div>رقم الجوال: <span style="font-weight:700">{{ $phone }}</span></div></td>
        <td style="width:25%"><div>كود العميل: <span style="font-weight:700">{{ $customer_code }}</span></div></td>
       <td style="width:25%">
  <div>ملاحظات: <span style="color:#6b7280">{{ $note ?? '' }}</span></div>
</td>
      </tr>
    </table>

  </div>
</div>
</body>
</html>
