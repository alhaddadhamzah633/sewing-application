<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>نموذج قياسات</title>

  <!-- Bootstrap RTL 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

  <!-- خط عربي -->
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;800&display=swap" rel="stylesheet">

  <style>
    :root{
      --primary:#05205a;
      --accent:#f5af22;
      --ink:#111827;
      --muted:#6b7280;
      --chip:#f8f9fa;
    }
    *{font-family:"Tajawal",system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial,"Noto Sans",sans-serif}
    body{background:#eef2f7}
    .ticket{
      background:#fff; padding:22px; border-radius:18px; position:relative;
      box-shadow:0 8px 24px rgba(16,24,40,.08);
      -webkit-mask:
        radial-gradient(10px at 10px 10px,#0000 98%,#000) -10px -10px/20px 20px,
        linear-gradient(#000 0 0);
      mask:
        radial-gradient(10px at 10px 10px,#0000 98%,#000) -10px -10px/20px 20px,
        linear-gradient(#000 0 0);
    }
    .k-logo{font-weight:800; font-size:42px; letter-spacing:.5px; color:#c9a858}
    .tag{background:#111827;color:#fff;border-radius:.5rem;padding:.25rem .5rem;font-weight:700;font-size:.9rem}
    .chip{background:var(--chip); border:1px solid #e5e7eb; border-radius:.75rem; padding:.5rem .75rem; font-weight:700}
    .chip.mono{font-family:ui-monospace,SFMono-Regular,Menlo,monospace}
    .section-title{font-weight:800;font-size:1.25rem}
    .measure{border:1px solid #e5e7eb;border-radius:.7rem;padding:.55rem .75rem;font-weight:600;background:#fff}
    .icon-card{border:1px solid #e5e7eb;border-radius:1rem; padding:.75rem; text-align:center; background:#fff}
    .icon-card small{color:var(--muted)}
    .barcode{height:56px; border-radius:.5rem; background:
      repeating-linear-gradient(90deg,#111 0 2px,#fff 2px 4px);
      border:1px solid #e5e7eb}
    .kv{display:flex;gap:.5rem;align-items:center}
    .kv label{min-width:110px;color:var(--muted)}
    .kv .value{font-weight:700}
    .footer-box{background:#fafafa;border:1px solid #e5e7eb;border-radius:.75rem;padding:.6rem .8rem;font-weight:700}
    .brand-badge{background:var(--primary);color:#fff;border-radius:.75rem;padding:.4rem .6rem;font-weight:800}
    @media print{
      body{background:#fff}
      .ticket{box-shadow:none}
      .noprint{display:none}
      @page{margin:16mm}
    }
  </style>
</head>
<body>

<div class="container py-4">
  <div class="ticket">

    <!-- رأس متراص: عمود التواريخ ملاصق لعمود KM -->
    <div class="row g-3 align-items-center">
      <!-- عمود التواريخ -->
      <div class="col-md-3">
        <div class="d-flex flex-column gap-2">
          <div class="kv"><label>التاريخ:</label><span class="tag">15-10-2025</span></div>
          <div class="kv"><label>تاريخ التسليم:</label><span class="tag">15-10-2025</span></div>
          <div class="kv"><label>اسم العميل:</label><span class="value">محمد القيفي</span></div>
          <div class="kv"><label>كود العميل:</label><span class="value">1052</span></div>
          <div class="kv"><label>رقم الجوال:</label><span class="value">0568245809</span></div>
          <div class="kv"><label>المبلغ المتبقي:</label>
            <span class="tag" style="background:#ffe9b6;color:#2b2b2b">﷼ 600.00</span>
          </div>
        </div>
      </div>

      <!-- عمود KM ملاصق مع حد فاصل خفيف -->
      <div class="col-md-6 d-flex justify-content-center justify-content-md-start ps-md-4 border-start">
        <div class="text-center text-md-start">
          <div class="k-logo">KM</div>
          <div class="fw-bold">كادر متخصص</div>
          <div class="text-muted">الخياطة الرجالية</div>
          <div class="small text-muted">www.kader7.com</div>
        </div>
      </div>
    </div>

    <hr class="my-4">

    <!-- شريط بيانات -->
    <!-- شريط بيانات -->
<div class="row g-3 align-items-stretch">
  <!-- نوع التفصيل + الباركود تحتها -->
  <div class="col-lg-4">
    <div class="d-grid gap-2">
      <div class="chip w-100 text-center">
        نوع التفصيل: <span class="ms-1 fw-bolder">سعودي</span>
      </div>
      <div class="chip w-100 text-center">
        باركود التجهيز
        <div class="barcode mt-2"></div>
      </div>
        <div class="small text-muted text-center">www.kader7.com</div>
    </div>
  </div>

  <!-- نوع القماش -->
  <div class="col-lg-4">
    <div class="chip w-100 text-center">
      نوع القماش: <span class="ms-1 fw-bolder">W+CR</span>
    </div>
  </div>

  <!-- عدد الثياب -->
  <div class="col-lg-4">
    <div class="chip w-100 text-center">
      عدد الثياب: <span class="ms-1 fw-bolder">5</span>
    </div>
  </div>
</div>


    <!-- المقاسات -->
    <div class="mt-4 mb-2 section-title text-center">المقاسات</div>
    <div class="row g-2">
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">طول امام</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">طول الخلف</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">الكتف</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">يد ساده</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">يد كبك</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">الوسع</div></div>

      <div class="col-6 col-md-3 col-lg-2"><div class="measure">الكم اعلى</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">الكم وسط</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">فتحة الساده</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">جنبه</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">ط - الكبك</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">ع - الكبك</div></div>

      <div class="col-6 col-md-3 col-lg-2"><div class="measure">الصدر</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">الرقبة ساده</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">الرقبة قالب</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">الورك</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">خطوه اسفل</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure">الجيب</div></div>

      <div class="col-6 col-md-3 col-lg-2"><div class="measure">الخنه</div></div>
      <div class="col-6 col-md-3 col-lg-2"><div class="measure brand-badge text-center">KM</div></div>
    </div>

    <!-- خيارات مصورة -->
    <div class="row g-3 mt-4">
      <div class="col-6 col-md-2">
        <div class="icon-card">
          <div style="height:44px" class="d-grid place-items-center">🧵</div>
          <div class="fw-bold">مشنوق</div>
          <small>4.75</small>
        </div>
      </div>
      <div class="col-6 col-md-2">
        <div class="icon-card">
          <div style="height:44px" class="d-grid place-items-center">🧍</div>
          <div class="fw-bold">تخليص</div>
          <small>6.50</small>
        </div>
      </div>
      <div class="col-6 col-md-2">
        <div class="icon-card">
          <div style="height:44px" class="d-grid place-items-center">👖</div>
          <div class="fw-bold">علاجي</div>
          <small>15</small>
        </div>
      </div>
      <div class="col-6 col-md-2">
        <div class="icon-card">
          <div style="height:44px" class="d-grid place-items-center">—</div>
          <div class="fw-bold">ساده</div>
          <small>2</small>
        </div>
      </div>
      <div class="col-6 col-md-2">
        <div class="icon-card">
          <div style="height:44px" class="d-grid place-items-center">⤵︎</div>
          <div class="fw-bold">سحاب مثلث</div>
          <small>17</small>
        </div>
      </div>
      <div class="col-6 col-md-2">
        <div class="icon-card">
          <div style="height:44px" class="d-grid place-items-center">🧣</div>
          <div class="fw-bold">قالب ملكي</div>
          <small>2.50</small>
        </div>
      </div>
    </div>

    <!-- أسفل -->
    <div class="row g-3 mt-4">
      <div class="col-md-3"><div class="footer-box">المبلغ المتبقي: <span class="fw-bold">600</span></div></div>
      <div class="col-md-3"><div class="footer-box">اسم العميل: <span class="fw-bold">إبراهيم الشهومي</span></div></div>
      <div class="col-md-2"><div class="footer-box">عدد الثياب: <span class="fw-bold">5</span></div></div>
      <div class="col-md-2"><div class="footer-box">اسم القصاص: <span class="fw-bold">منير الحبابي</span></div></div>
      <div class="col-md-2"><div class="footer-box">اسم الخياط: <span class="fw-bold">معمر علي</span></div></div>
      <div class="col-12">
        <div class="row g-2 mt-1">
          <div class="col-md-3"><div class="footer-box">رقم الفاتورة: <span class="fw-bold">450</span></div></div>
          <div class="col-md-3"><div class="footer-box">رقم الجوال: <span class="fw-bold">0568245809</span></div></div>
          <div class="col-md-3"><div class="footer-box">كود العميل: <span class="fw-bold">1052</span></div></div>
          <div class="col-md-3"><div class="footer-box">ملاحظات: <span class="text-muted">—</span></div></div>
        </div>
      </div>
    </div>

    <!-- أزرار -->
    <div class="mt-4 noprint d-flex gap-2 justify-content-end">
      <button class="btn btn-outline-secondary" onclick="window.print()">طباعة</button>
      <button class="btn btn-primary" style="background:var(--primary);border-color:var(--primary)">حفظ</button>
    </div>

  </div>
</div>

</body>
</html>
