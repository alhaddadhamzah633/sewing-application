{{-- resources/views/orders/show.blade.php --}}
@extends('layouts.app')

@section('title', 'تفاصيل الطلب #'.$order->order_number)

@section('content')
<div class="container-fluid" dir="rtl">
    <div class="row">
        <div class="col-md-8">
            <div class="card table-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">تفاصيل الطلب #{{ $order->order_number }}</h5>
                    <div class="btn-group">
                        <a href="{{ route('order-items.edit', $order->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil me-1"></i> تعديل
                        </a>
                        <a href="{{ route('detail-invoices.show', $order->detail_invoice_id) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-right me-1"></i> رجوع للفاتورة
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <th width="40%">رقم الطلب:</th>
                                    <td><strong>#{{ $order->order_number }}</strong></td>
                                </tr>
                                <tr>
                                    <th>رقم الفاتورة:</th>
                                    <td>#{{ $order->detailInvoice->invoice_number }}</td>
                                </tr>
                                <tr>
                                    <th>نوع التفاصيل:</th>
                                    <td>{{ $order->detailType->name ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <th>نوع القماش:</th>
                                    <td><span class="badge bg-info">{{ $order->fabric_type }}</span></td>
                                </tr>
                                <tr>
                                    <th>الصنف:</th>
                                    <td>{{ $order->item->name ?? 'غير محدد' }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <th width="40%">القصاص:</th>
                                    <td>{{ $order->cutter->name ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <th>الخياط:</th>
                                    <td>{{ $order->tailor->name ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <th>الكمية:</th>
                                    <td>{{ $order->quantity }}</td>
                                </tr>
                                <tr>
                                    <th>نوع الخدمة:</th>
                                    <td>{{ $order->service_type ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>تاريخ الإنشاء:</th>
                                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                </tr>
                                  @if($order->note)
                        <tr>
                            <th>
                                <h6 class="border-bottom pb-2 text-primary">ملاحظات الطلب</h6></th>
                                <td><p class="mb-0">{{ $order->note }}</p></td>
                                
                            </div>
                        </tr>
                    @endif
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-8 offset-md-2">
                            <div class="alert alert-info">
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <strong>سعر الوحدة</strong>
                                        <div class="fs-5 fw-bold">{{ number_format($order->price, 2) }} ر.س</div>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>سعر الخدمة</strong>
                                        <div class="fs-5 fw-bold">{{ number_format($order->service_price ?? 0, 2) }} ر.س</div>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>الإجمالي</strong>
                                        <div class="fs-5 fw-bold text-success">{{ number_format($order->total, 2) }} ر.س</div>
                                    </div>
                                    
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card table-card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">ملخص الطلب</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>الكمية:</span>
                        <strong>{{ $order->quantity }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>سعر الوحدة:</span>
                        <strong>{{ number_format($order->price, 2) }} ر.س</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>سعر الخدمة:</span>
                        <strong class="text-warning">{{ number_format($order->service_price ?? 0, 2) }} ر.س</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3 border-top pt-2">
                        <span>الإجمالي:</span>
                        <strong class="text-success">{{ number_format($order->total, 2) }} ر.س</strong>
                    </div>

                    @if($order->service_type)
                        <div class="alert alert-warning mt-3">
                            <small>
                                <strong>ملاحظة الخدمة:</strong> {{ $order->service_type }}
                            </small>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card table-card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" id="orderTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="measurements-tab" data-bs-toggle="tab"
                                    data-bs-target="#measurements" type="button" role="tab"
                                    aria-controls="measurements" aria-selected="true">
                                <i class="bi bi-rulers me-1"></i> المقاسات
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="images-tab" data-bs-toggle="tab"
                                    data-bs-target="#images" type="button" role="tab"
                                    aria-controls="images" aria-selected="false">
                                <i class="bi bi-images me-1"></i> موديلات الصور
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="accessories-tab" data-bs-toggle="tab"
                                    data-bs-target="#accessories" type="button" role="tab"
                                    aria-controls="accessories" aria-selected="false">
                                <i class="bi bi-tags me-1"></i> الإكسسوارات
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content" id="orderTabsContent">
                        {{-- المقاسات --}}
                        <div class="tab-pane fade show active" id="measurements" role="tabpanel" aria-labelledby="measurements-tab">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0 fw-bold">مقاسات الطلب</h5>
                                <button type="button" class="btn btn-success" onclick="saveMeasurements()">
                                    <i class="bi bi-save me-1"></i> حفظ المقاسات
                                </button>
                            </div>

                            <form id="measurementsForm">
                                @csrf
                                <input type="hidden" name="order_item_id" value="{{ $order->id }}">
                                <div class="row">
                                    @foreach($measurements as $measurement)
                                        <div class="col-md-6 mb-3">
                                            <div class="card table-card">
                                                <div class="card-body">
                                                    <label class="form-label fw-bold mb-2">
                                                        {{ $measurement->name }}
                                                        @if($measurement->description)
                                                            <small class="text-muted d-block mt-1">{{ $measurement->description }}</small>
                                                        @endif
                                                    </label>
                                                    <div class="input-group">
                                                        <input type="number"
                                                               class="form-control"
                                                               name="measurements[{{ $measurement->id }}]"
                                                               value="{{ $order->orderMeasurements->where('measurement_encoding_id', $measurement->id)->first()->value ?? '' }}"
                                                               step="0.01" placeholder="أدخل القيمة">
                                                        <span class="input-group-text">سم</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </form>
                        </div>

                        {{-- الصور من public/uploads عبر asset --}}
                        <div class="tab-pane fade" id="images" role="tabpanel" aria-labelledby="images-tab">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0 fw-bold">موديلات الصور</h5>
                                <button type="button" class="btn btn-success" onclick="saveModelImages()">
                                    <i class="bi bi-save me-1"></i> حفظ الموديلات
                                </button>
                            </div>

                            <form id="modelImagesForm">
                                @csrf
                                <input type="hidden" name="order_item_id" value="{{ $order->id }}">

                                <div class="row">
                                    @foreach($modelTypes as $modelType)
                                        @php
                                            $existingImage   = $order->orderItemImages->where('model_id', $modelType->id)->first();
                                            $selectedImageId = $existingImage->image_id ?? null;
                                            $selectedValue   = $existingImage->value ?? '';
                                            $images          = $modelType->images;
                                            $firstImage      = $images->first();
                                            $firstUrl        = $firstImage && $firstImage->path ? asset($firstImage->path) : asset('images/placeholder.jpg');
                                            $firstName       = $firstImage->name ?? 'صورة 1';
                                        @endphp

                                        <div class="col-md-6 mb-4">
                                            <div class="card table-card">
                                                <div class="card-body">
                                                    <label class="form-label fw-bold mb-3">{{ $modelType->name }}</label>

                                                    @if($images->count() > 0)
                                                        <div class="image-carousel mb-3" data-model-id="{{ $modelType->id }}">
                                                            <div class="carousel-container text-center">
                                                                <div class="current-image mb-3">
                                                                    <img
                                                                        src="{{ $firstUrl }}"
                                                                        alt="{{ $firstName }}"
                                                                        class="img-fluid rounded carousel-image"
                                                                        style="max-height: 250px; width: auto;"
                                                                        id="current-image-{{ $modelType->id }}"
                                                                        data-current-index="0">
                                                                </div>

                                                                <div class="image-name mb-2">
                                                                    <small class="text-muted" id="image-name-{{ $modelType->id }}">{{ $firstName }}</small>
                                                                </div>

                                                                <div class="carousel-controls d-flex justify-content-center align-items-center gap-3 mb-3">
                                                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                                                            onclick="prevImage({{ $modelType->id }})">
                                                                        <i class="bi bi-chevron-right"></i> السابق
                                                                    </button>

                                                                    <span class="carousel-counter">
                                                                        <span id="current-index-{{ $modelType->id }}">1</span> /
                                                                        <span id="total-images-{{ $modelType->id }}">{{ $images->count() }}</span>
                                                                    </span>

                                                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                                                            onclick="nextImage({{ $modelType->id }})">
                                                                        التالي <i class="bi bi-chevron-left"></i>
                                                                    </button>
                                                                </div>

                                                                <button type="button" class="btn btn-primary btn-sm mb-3"
                                                                        onclick="selectCurrentImage({{ $modelType->id }})">
                                                                    <i class="bi bi-check-circle me-1"></i> اختيار هذه الصورة
                                                                </button>

                                                                <div class="selected-image-info alert alert-info"
                                                                     id="selected-info-{{ $modelType->id }}"
                                                                     style="{{ $selectedImageId ? '' : 'display:none;' }}">
                                                                    <small>
                                                                        <i class="bi bi-check2-circle me-1"></i>
                                                                        <strong>الصورة المختارة:</strong>
                                                                        <span id="selected-image-name-{{ $modelType->id }}">
                                                                            @if($existingImage && $existingImage->image)
                                                                                {{ $existingImage->image->name ?: 'الصورة المختارة' }}
                                                                            @endif
                                                                        </span>
                                                                    </small>
                                                                    <input type="hidden"
                                                                           name="model_images[{{ $modelType->id }}][image_id]"
                                                                           id="selected-image-id-{{ $modelType->id }}"
                                                                           value="{{ $selectedImageId }}">
                                                                </div>
                                                                {{-- زر إلغاء الصورة المختارة --}}
<button type="button"
        class="btn btn-outline-danger btn-sm mb-3"
        onclick="clearModelImage({{ $modelType->id }})">
    <i class="bi bi-x-circle me-1"></i> إلغاء الصورة
</button>

{{-- حقل مخفي للتحكم في الحذف عند الحفظ --}}
<input type="hidden"
       name="model_images[{{ $modelType->id }}][clear]"
       id="clear-{{ $modelType->id }}"
       value="0">

                                                            </div>
                                                        </div>

                                                        <div class="input-group">
                                                            <input type="text"
                                                                   class="form-control"
                                                                   name="model_images[{{ $modelType->id }}][value]"
                                                                   value="{{ $selectedValue }}"
                                                                   placeholder="أدخل القيمة للموديل">
                                                            <span class="input-group-text">قيمة</span>
                                                        </div>
                                                        {{-- ملاحظة الموديل --}}
<div class="mt-3">
    <label for="note-{{ $modelType->id }}" class="form-label">ملاحظة على الموديل</label>
    <textarea
        id="note-{{ $modelType->id }}"
        name="model_images[{{ $modelType->id }}][note]"
        class="form-control"
        rows="2"
        placeholder="مثال: ياقة خاصة، خياطة مختلفة، طول إضافي">{{ old('model_images.'.$modelType->id.'.note', $existingImage->note ?? '') }}</textarea>
    <small class="text-muted">سيتم حفظها مع الصورة والقيمة.</small>
</div>

                                                    @else
                                                        <div class="text-center text-muted py-3">
                                                            <i class="bi bi-image display-6"></i>
                                                            <p class="mt-2">لا توجد صور لهذا الموديل</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </form>
                        </div>

                        {{-- الإكسسوارات --}}
                        <div class="tab-pane fade" id="accessories" role="tabpanel" aria-labelledby="accessories-tab">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0 fw-bold">إكسسوارات وتطريزات الطلب</h5>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAccessoryModal">
                                    <i class="bi bi-plus-circle me-1"></i> إضافة جديد
                                </button>
                            </div>

                            @if($order->accessories->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-header-custom">
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="25%">النوع</th>
                                            <th width="20%">الفئة</th>
                                            <th width="15%">الكمية</th>
                                            <th width="15%">سعر الوحدة</th>
                                            <th width="15%">الإجمالي</th>
                                            <th width="10%">الإجراءات</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($order->accessories as $accessory)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <strong>
                                                        @if($accessory->embroidery_type_id)
                                                            {{ $accessory->embroideryType->name ?? 'تطريز' }}
                                                        @else
                                                            {{ $accessory->accessoryType->name ?? 'إكسسوار' }}
                                                        @endif
                                                    </strong>
                                                </td>
                                                <td>
                                                    <span class="badge {{ $accessory->embroidery_type_id ? 'bg-warning' : 'bg-info' }}">
                                                        {{ $accessory->embroidery_type_id ? 'تطريز' : 'إكسسوار' }}
                                                    </span>
                                                </td>
                                                <td><span class="badge bg-secondary fs-6">{{ $accessory->quantity }}</span></td>
                                                <td><strong>{{ number_format($accessory->price, 2) }} ر.س</strong></td>
                                                <td><strong class="text-success">{{ number_format($accessory->total, 2) }} ر.س</strong></td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <button type="button" class="btn btn-sm btn-outline-warning"
                                                                onclick="editAccessory({{ $accessory->id }})"
                                                                data-bs-toggle="tooltip" title="تعديل">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                                onclick="deleteAccessory({{ $accessory->id }})"
                                                                data-bs-toggle="tooltip" title="حذف">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                        <tfoot>
                                        <tr class="table-active">
                                            <td colspan="5" class="text-end fw-bold">المجموع الكلي:</td>
                                            <td class="fw-bold text-success">
                                                {{ number_format($order->accessories->sum('total'), 2) }} ر.س
                                            </td>
                                            <td></td>
                                        </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="bi bi-tags display-4 text-muted"></i>
                                    <p class="text-muted mt-3">لا توجد إكسسوارات أو تطريزات مسجلة لهذا الطلب</p>
                                    <button type="button" class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#addAccessoryModal">
                                        <i class="bi bi-plus-circle me-1"></i> إضافة أول عنصر
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div> {{-- /tab-content --}}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal إضافة/تعديل إكسسوار --}}
<div class="modal fade" id="addAccessoryModal" tabindex="-1" aria-labelledby="addAccessoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" dir="rtl">
            <div class="modal-header">
                <h5 class="modal-title" id="addAccessoryModalLabel">إضافة عنصر جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addAccessoryForm">
                @csrf
                <input type="hidden" name="order_item_id" value="{{ $order->id }}">
                <input type="hidden" name="accessory_id" id="accessory_id" value="">

                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="form-label fw-bold">اختر نوع الفئة <span class="text-danger">*</span></label>
                            <div class="d-flex gap-4">
                                <div class="form-check card category-card flex-fill">
                                    <input class="form-check-input" type="radio" name="category_type"
                                           id="category_accessory" value="accessory" checked>
                                    <label class="form-check-label card-body text-center" for="category_accessory">
                                        <i class="bi bi-tag-fill text-primary display-6 mb-2"></i>
                                        <div class="fw-bold">إكسسوار</div>
                                        <small class="text-muted">إضافة إكسسوارات للطلب</small>
                                    </label>
                                </div>
                                <div class="form-check card category-card flex-fill">
                                    <input class="form-check-input" type="radio" name="category_type"
                                           id="category_embroidery" value="embroidery">
                                    <label class="form-check-label card-body text-center" for="category_embroidery">
                                        <i class="bi bi-thread-fill text-warning display-6 mb-2"></i>
                                        <div class="fw-bold">تطريز</div>
                                        <small class="text-muted">إضافة أنواع التطريز</small>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        {{-- نوع الإكسسوار --}}
                        <div class="col-md-12 mb-3 category-field" id="accessory_field">
                            <label for="accessory_type_id" class="form-label fw-bold">
                                <i class="bi bi-tag me-1"></i> نوع الإكسسوار <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg" id="accessory_type_id" name="accessory_type_id" required>
                                <option value="">-- اختر نوع الإكسسوار --</option>
                                @foreach($accessoryTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->type }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">اختر نوع الإكسسوار الذي ترغب في إضافته للطلب</div>
                        </div>

                        {{-- نوع التطريز --}}
                        <div class="col-md-12 mb-3 category-field" id="embroidery_field" style="display:none;">
                            <label for="embroidery_type_id" class="form-label fw-bold">
                                <i class="bi bi-thread me-1"></i> نوع التطريز <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg" id="embroidery_type_id" name="embroidery_type_id">
                                <option value="">-- اختر نوع التطريز --</option>
                                @foreach($embroideryTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->type }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">اختر نوع التطريز الذي ترغب في إضافته للطلب</div>
                        </div>
                    </div>

                    <div class="row border-top pt-3 mt-2">
                        <div class="col-md-4 mb-3">
                            <label for="quantity" class="form-label fw-bold"><i class="bi bi-123 me-1"></i> الكمية <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-lg" id="quantity" name="quantity" min="1" value="1" required>
                            <div class="form-text">عدد القطع المطلوبة</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label fw-bold"><i class="bi bi-currency-dollar me-1"></i> سعر الوحدة (ر.س) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-lg" id="price" name="price" step="0.01" min="0" value="0" required>
                            <div class="form-text">سعر القطعة الواحدة</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="total" class="form-label fw-bold"><i class="bi bi-calculator me-1"></i> الإجمالي (ر.س)</label>
                            <input type="number" class="form-control form-control-lg bg-light" id="total" name="total" step="0.01" min="0" value="0" readonly>
                            <div class="form-text">يتم الحساب تلقائياً</div>
                        </div>
                    </div>

                    <div class="alert alert-info mt-3" id="priceSummary" style="display:none;">
                        <div class="row text-center">
                            <div class="col-4"><small>الكمية</small><div class="fw-bold" id="summaryQuantity">0</div></div>
                            <div class="col-4"><small>سعر الوحدة</small><div class="fw-bold" id="summaryPrice">0 ر.س</div></div>
                            <div class="col-4"><small>الإجمالي</small><div class="fw-bold text-success" id="summaryTotal">0 ر.س</div></div>
                        </div>
                    </div>
                                      

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> إلغاء
                    </button>
                    <button type="submit" class="btn btn-primary" id="saveAccessoryBtn">
                        <i class="bi bi-check-circle me-1"></i> حفظ العنصر
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.nav-tabs .nav-link{color:#6c757d;font-weight:500;border:none;padding:.75rem 1.5rem}
.nav-tabs .nav-link.active{color:#2e8b57;font-weight:600;border-bottom:3px solid #2e8b57;background:transparent}
.nav-tabs .nav-link:hover{color:#2e8b57}
.tab-content{padding:1.5rem 0;min-height:400px}
.image-carousel .carousel-image{border:3px solid #e2e8f0;border-radius:10px;transition:all .3s}
.image-carousel .carousel-image:hover{transform:scale(1.02)}
.carousel-controls .carousel-counter{font-weight:600;color:#2e8b57;min-width:60px;text-align:center}
.carousel-controls .btn{min-width:80px}
.category-card{border:2px solid #e2e8f0;border-radius:12px;transition:all .3s;cursor:pointer;min-width:140px}
.category-card:hover{border-color:#2e8b57;transform:translateY(-2px)}
.category-card .form-check-input{position:absolute;top:10px;right:10px}
.category-card .form-check-label{cursor:pointer;padding:1.5rem 1rem !important}
@media (max-width:767.98px){.carousel-controls{flex-direction:column;gap:1rem}.carousel-controls .btn{width:100%;max-width:120px}.image-carousel .carousel-image{max-height:200px !important}}
</style>

<script>
// تفعيل تبويبات Bootstrap
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(function(btn){
        btn.addEventListener('click', function(e){ e.preventDefault(); new bootstrap.Tab(this).show(); });
    });
});

// حفظ المقاسات
function saveMeasurements(){
    const form = document.getElementById('measurementsForm');
    const btn  = document.querySelector('button[onclick="saveMeasurements()"]');
    const txt  = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> جاري الحفظ...'; btn.disabled = true;

    fetch('{{ route("order-measurements.store") }}', {
        method: 'POST',
        body: new FormData(form),
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}','Accept':'application/json'}
    })
    .then(r=>r.json())
    .then(d=> showNotification(d.success?'تم حفظ المقاسات بنجاح':'حدث خطأ أثناء الحفظ', d.success?'success':'error'))
    .catch(()=> showNotification('حدث خطأ في الاتصال','error'))
    .finally(()=> { btn.innerHTML = txt; btn.disabled = false; });
}

// بيانات صور الموديلات من السيرفر عبر asset(public/uploads)
const modelImagesData = {!! json_encode(
    $modelTypes->mapWithKeys(function($modelType){
        return [
            $modelType->id => [
                'images' => $modelType->images->map(function($img){
                    return [
                        'id'       => $img->id,
                        'name'     => $img->name,
                        'full_url' => $img->path ? asset($img->path) : asset('images/placeholder.jpg'),
                    ];
                })->values(),
                'currentIndex' => 0,
            ]
        ];
    })
) !!};

// تنقل المستعرض
function nextImage(id){ const d=modelImagesData[id]; if(!d||d.images.length===0) return; d.currentIndex=(d.currentIndex+1)%d.images.length; updateCarousel(id); }
function prevImage(id){ const d=modelImagesData[id]; if(!d||d.images.length===0) return; d.currentIndex=(d.currentIndex-1+d.images.length)%d.images.length; updateCarousel(id); }

// تحديث صورة واسم والمؤشر
function updateCarousel(id){
    const d=modelImagesData[id]; if(!d||d.images.length===0) return;
    const c=d.images[d.currentIndex];
    const img=document.getElementById(`current-image-${id}`);
    const name=document.getElementById(`image-name-${id}`);
    const idx=document.getElementById(`current-index-${id}`);
    if(img){ img.src=c.full_url; img.setAttribute('data-current-index', d.currentIndex); }
    if(name){ name.textContent=c.name || `صورة ${d.currentIndex+1}`; }
    if(idx){ idx.textContent=d.currentIndex+1; }
}

// اختيار الصورة الحالية
function selectCurrentImage(id){
    const d = modelImagesData[id];
    if (!d || d.images.length === 0) return;

    const c = d.images[d.currentIndex];
    const idEl   = document.getElementById(`selected-image-id-${id}`);
    const nameEl = document.getElementById(`selected-image-name-${id}`);
    const boxEl  = document.getElementById(`selected-info-${id}`);
    const clearEl = document.getElementById(`clear-${id}`);

    if (idEl && nameEl && boxEl){
        idEl.value = c.id;
        nameEl.textContent = c.name || `صورة ${d.currentIndex+1}`;
        boxEl.style.display = 'block';
    }

    // إلغاء وضع الحذف إذا كان مفعّل
    if (clearEl){
        clearEl.value = '0';
    }

    showNotification('تم اختيار صورة للموديل','success');
}


// تهيئة المؤشر لو كانت هناك صورة مختارة مسبقاً
document.addEventListener('DOMContentLoaded', function(){
@foreach($modelTypes as $modelType)
@if($modelType->images->count() > 0)
    @php
        $existingImage = $order->orderItemImages->where('model_id', $modelType->id)->first();
        $selectedIdx = null;
        if($existingImage){
            $selectedIdx = $modelType->images->values()->search(function($img) use ($existingImage){
                return $img->id == $existingImage->image_id;
            });
        }
    @endphp
    @if($selectedIdx !== null && $selectedIdx !== false)
        modelImagesData[{{ $modelType->id }}].currentIndex = {{ (int)$selectedIdx }};
        updateCarousel({{ $modelType->id }});
        (function(){
            const d=modelImagesData[{{ $modelType->id }}]; const c=d.images[d.currentIndex];
            const idEl=document.getElementById('selected-image-id-{{ $modelType->id }}');
            const nameEl=document.getElementById('selected-image-name-{{ $modelType->id }}');
            const boxEl=document.getElementById('selected-info-{{ $modelType->id }}');
            if(idEl && nameEl && boxEl){ idEl.value=c.id; nameEl.textContent=c.name || 'الصورة المختارة'; boxEl.style.display='block'; }
        })();
    @endif
@endif
@endforeach
});

// حفظ موديلات الصور
function saveModelImages(){
    const form = document.getElementById('modelImagesForm');
    const btn  = document.querySelector('button[onclick="saveModelImages()"]');
    const txt  = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> جاري الحفظ...'; btn.disabled = true;

    fetch('{{ route("order-model-images.store") }}', {
        method: 'POST',
        body: new FormData(form),
        headers: {'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'}
    })
    .then(r=>r.json())
    .then(d=> showNotification(d.success?'تم حفظ موديلات الصور بنجاح':'حدث خطأ أثناء الحفظ', d.success?'success':'error'))
    .catch(()=> showNotification('حدث خطأ في الاتصال','error'))
    .finally(()=> { btn.innerHTML = txt; btn.disabled = false; });
}

// تبديل الحقول حسب نوع الفئة + حساب الإجمالي
document.addEventListener('DOMContentLoaded', function(){
    const radios=document.querySelectorAll('input[name="category_type"]');
    const accessoryField=document.getElementById('accessory_field');
    const embroideryField=document.getElementById('embroidery_field');
    const accessorySelect=document.getElementById('accessory_type_id');
    const embroiderySelect=document.getElementById('embroidery_type_id');
    const quantityInput=document.getElementById('quantity');
    const priceInput=document.getElementById('price');
    const totalInput=document.getElementById('total');
    const priceSummary=document.getElementById('priceSummary');

    function toggleFields(v){
        if(v==='accessory'){
            accessoryField.style.display='block'; embroideryField.style.display='none';
            accessorySelect.required=true; embroiderySelect.required=false; embroiderySelect.value='';
        }else{
            accessoryField.style.display='none'; embroideryField.style.display='block';
            accessorySelect.required=false; embroiderySelect.required=true; accessorySelect.value='';
        }
        updatePriceSummary();
    }
    radios.forEach(r=> r.addEventListener('change', function(){ toggleFields(this.value); }));
    toggleFields(document.querySelector('input[name="category_type"]:checked').value);

    function calculate(){ const q=+quantityInput.value||0, p=+priceInput.value||0; totalInput.value=(q*p).toFixed(2); updatePriceSummary(); }
    function updatePriceSummary(){
        const q=+quantityInput.value||0, p=+priceInput.value||0, t=q*p;
        if(priceSummary){
            document.getElementById('summaryQuantity').textContent=q;
            document.getElementById('summaryPrice').textContent=p.toFixed(2)+' ر.س';
            document.getElementById('summaryTotal').textContent=t.toFixed(2)+' ر.س';
            priceSummary.style.display = (q>0 && p>0)?'block':'none';
        }
    }
    quantityInput.addEventListener('input', calculate);
    priceInput.addEventListener('input', calculate);
    calculate();

    document.querySelectorAll('.category-card').forEach(c=> c.addEventListener('click', function(){
        const r=this.querySelector('input[type="radio"]'); if(r){ r.checked=true; r.dispatchEvent(new Event('change')); }
    }));

    // أزرار التعديل للتأكد تعمل
    document.querySelectorAll('button[onclick^="editAccessory"]').forEach(b=>{
        b.addEventListener('click', function(){
            const id=this.getAttribute('onclick').match(/\d+/)[0];
            console.log('Edit accessory:', id);
        });
    });
});

// إرسال نموذج الإكسسوار
document.getElementById('addAccessoryForm').addEventListener('submit', function(e){
    e.preventDefault();
    const cat=document.querySelector('input[name="category_type"]:checked').value;
    let valid=true, error=null;

    if(cat==='accessory'){
        const s=document.getElementById('accessory_type_id'); if(!s.value){ valid=false; error=s; showNotification('يرجى اختيار نوع الإكسسوار','error'); }
    }else{
        const s=document.getElementById('embroidery_type_id'); if(!s.value){ valid=false; error=s; showNotification('يرجى اختيار نوع التطريز','error'); }
    }

    const q=parseInt(document.getElementById('quantity').value);
    const p=parseFloat(document.getElementById('price').value);
    if(q<=0){ valid=false; error=document.getElementById('quantity'); showNotification('يرجى إدخال كمية صحيحة','error'); }
    if(p<0){ valid=false; error=document.getElementById('price'); showNotification('يرجى إدخال سعر صحيح','error'); }

    if(!valid){ if(error){ error.focus(); error.classList.add('is-invalid'); } return; }

    const fd=new FormData(this);
    const btn=document.getElementById('saveAccessoryBtn');
    const txt=btn.innerHTML;
    const isEdit=document.getElementById('accessory_id').value !== '';
    btn.innerHTML='<i class="bi bi-hourglass-split me-1"></i> جاري الحفظ...'; btn.disabled=true;

    const url = isEdit ? '/order-accessories/update' : '/order-accessories/store';
    fetch(url,{ method:'POST', body:fd, headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'} })
    .then(r=>r.json())
    .then(d=>{
        if(d.success){
            showNotification(isEdit?'تم تعديل العنصر بنجاح':'تم إضافة العنصر بنجاح','success');
            const modal = bootstrap.Modal.getInstance(document.getElementById('addAccessoryModal')); modal.hide();
            setTimeout(()=> location.reload(), 1200);
        }else{
            showNotification(d.message || 'حدث خطأ أثناء الحفظ','error');
        }
    })
    .catch(()=> showNotification('حدث خطأ في الاتصال','error'))
    .finally(()=> { btn.innerHTML=txt; btn.disabled=false; });
});

// تعديل إكسسوار
function editAccessory(id){
    fetch(`/order-accessories/${id}/edit`)
    .then(r=>r.json())
    .then(d=>{
        if(d.success){
            const acc=d.data;
            $('#accessory_id').val(acc.id);
            $('#quantity').val(acc.quantity);
            $('#price').val(acc.price);
            $('#total').val(acc.total);

            if(acc.embroidery_type_id){
                $('#category_embroidery').prop('checked', true);
                $('#embroidery_type_id').val(acc.embroidery_type_id);
                $('#accessory_type_id').val('');
                $('#accessory_field').hide(); $('#embroidery_field').show();
            }else{
                $('#category_accessory').prop('checked', true);
                $('#accessory_type_id').val(acc.accessory_type_id);
                $('#embroidery_type_id').val('');
                $('#accessory_field').show(); $('#embroidery_field').hide();
            }

            $('#addAccessoryModalLabel').text('تعديل العنصر');
            new bootstrap.Modal(document.getElementById('addAccessoryModal')).show();
            showNotification('تم تحميل البيانات','success');
        }
    })
    .catch(()=> showNotification('خطأ في التحميل','error'));
}

// حذف إكسسوار
function deleteAccessory(id){
    if(!confirm('هل أنت متأكد من حذف هذا العنصر؟')) return;
    fetch(`/order-accessories/${id}/delete`, { method:'DELETE', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'} })
    .then(r=>r.json())
    .then(d=>{
        if(d.success){ showNotification('تم حذف العنصر بنجاح','success'); setTimeout(()=>location.reload(), 1000); }
        else{ showNotification(d.message || 'حدث خطأ أثناء الحذف','error'); }
    })
    .catch(()=> showNotification('حدث خطأ في الاتصال','error'));
}

// إعادة ضبط نموذج الإكسسوارات عند إغلاق/فتح المودال
document.addEventListener('DOMContentLoaded', function(){
    const modalEl=document.getElementById('addAccessoryModal');
    if(!modalEl) return;
    function resetAccessoryForm(){
        document.getElementById('addAccessoryForm').reset();
        document.getElementById('accessory_id').value='';
        document.getElementById('total').value='0';
        document.getElementById('category_accessory').checked=true;
        document.getElementById('accessory_field').style.display='block';
        document.getElementById('embroidery_field').style.display='none';
        document.getElementById('accessory_type_id').required=true;
        document.getElementById('embroidery_type_id').required=false;
        document.getElementById('priceSummary').style.display='none';
        document.getElementById('addAccessoryModalLabel').textContent='إضافة عنصر جديد';
        document.querySelectorAll('.is-invalid').forEach(el=>el.classList.remove('is-invalid'));
    }
    modalEl.addEventListener('hidden.bs.modal', resetAccessoryForm);
    modalEl.addEventListener('show.bs.modal', resetAccessoryForm);
});
function clearModelImage(id){
    const idEl     = document.getElementById(`selected-image-id-${id}`);
    const infoBox  = document.getElementById(`selected-info-${id}`);
    const clearEl  = document.getElementById(`clear-${id}`);
    const valueInp = document.querySelector(`input[name="model_images[${id}][value]"]`);
    const noteInp  = document.querySelector(`textarea[name="model_images[${id}][note]"]`);

    if (idEl)    idEl.value = '';
    if (infoBox) infoBox.style.display = 'none';
    if (valueInp) valueInp.value = '';
    if (noteInp)  noteInp.value  = '';
    if (clearEl)  clearEl.value  = '1';

    showNotification('سيتم حذف هذه الصورة عند الحفظ','success');
}

// إشعارات بسيطة
function showNotification(message, type){
    const cls = type==='success' ? 'alert-success' : 'alert-danger';
    const icon = type==='success' ? 'bi-check-circle' : 'bi-exclamation-triangle';
    const div = document.createElement('div');
    div.className = `alert ${cls} alert-dismissible fade show mt-3`;
    div.innerHTML = `<i class="bi ${icon} me-2"></i>${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
    const cont = document.querySelector('.tab-content') || document.body;
    cont.insertBefore(div, cont.firstChild);
    setTimeout(()=> { if(div.parentNode) div.parentNode.removeChild(div); }, 5000);
}
</script>
@endsection
