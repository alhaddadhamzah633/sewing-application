<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<title>مثال mPDF</title>
<style>
  @page { margin: 10mm; }
  *{ font-family: 'amiri', sans-serif; }
  body{ color:#111827; }
  .row{ display:flex; gap:12px; align-items:center; }
  .col{ flex:1 }
  .card{ border:1px solid #e5e7eb; border-radius:8px; padding:12px; margin-bottom:12px; }
  .title{ font-weight:700; font-size:18px; margin:0 0 6px }
  .muted{ color:#6b7280; font-size:12px }
  table{ width:100%; border-collapse:collapse; font-size:12px }
  th,td{ border:1px solid #e5e7eb; padding:6px; text-align:right }
  th{ background:#f8fafc }
  .w120{ width:120px }
  .center{ text-align:center }
</style>
</head>
<body>

<div class="card">
  <div class="row">
    <div class="w120 center">
      {{-- صورة من مسار مطلق --}}
      <img src="{{ $logoPath }}" alt="Logo" style="width:110px; height:auto;">
    </div>
    <div class="col">
      <h2 class="title">فاتورة مبيعات</h2>
      <div class="muted">التاريخ: {{ date('Y-m-d') }}</div>
      <div class="muted">العميل: مؤسسة الهدى للتجارة</div>
      <div class="muted">الفرع: الرئيسي</div>
    </div>
  </div>
</div>

<div class="card">
  <h3 class="title">البيانات</h3>
  <table>
    <thead>
      <tr>
        <th>الصنف</th>
        <th>الكمية</th>
        <th>السعر</th>
        <th>الإجمالي</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>بهارات مشكلة 500غ</td>
        <td>3</td>
        <td>2,500</td>
        <td>7,500</td>
      </tr>
      <tr>
        <td>فلفل أسود 250غ</td>
        <td>2</td>
        <td>3,000</td>
        <td>6,000</td>
      </tr>
      <tr>
        <td colspan="3" class="center"><b>الإجمالي</b></td>
        <td><b>13,500</b></td>
      </tr>
    </tbody>
  </table>
</div>

<div class="card">
  <h3 class="title">صور المنتجات</h3>
  <div class="row">
    {{-- صورة من ملف محلي مباشرة --}}
    <div class="w120 center">
      <img src="{{ $photoPath }}" alt="Product" style="width:110px; height:auto;">
      <div class="muted">من مسار ملف</div>
    </div>

    {{-- نفس الصورة بقاعدة64 كخيار عند مشاكل المسارات --}}
    @if($photoBase64)
    <div class="w120 center">
      <img src="data:image/jpeg;base64,{{ $photoBase64 }}" alt="Product64" style="width:110px; height:auto;">
      <div class="muted">Base64</div>
    </div>
    @endif
  </div>
</div>

</body>
</html>
