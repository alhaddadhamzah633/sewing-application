@php
    $u = auth()->user();

    /* ----------------------------
       صلاحيات خياطة
    -----------------------------*/
    $canDetailInvoices = $u?->hasPermission('detail_invoices.read') ?? false;
    $canCutters = $u?->hasPermission('cutters.read') ?? false;
    $canDetailTypes = $u?->hasPermission('detail_types.read') ?? false;
    $canImages = $u?->hasPermission('images.read') ?? false;
    $canEmbroideryTypes = $u?->hasPermission('embroidery_types.read') ?? false;
    $canItems = $u?->hasPermission('items.read') ?? false;
    $canItemGroups = $u?->hasPermission('item_groups.read') ?? false;
    $canLengthEncodings = $u?->hasPermission('length_encodings.read') ?? false;
    $canMeasurementEncodings = $u?->hasPermission('measurement_encodings.read') ?? false;
    $canModelTypes = $u?->hasPermission('model_types.read') ?? false;
    $canTailors = $u?->hasPermission('tailors.read') ?? false;
    $canSalesInvoices = $u?->hasPermission('sales_invoices.read') ?? false;

    /* ----------------------------
       صلاحيات التهيئة
    -----------------------------*/
    $canAccessoryTypes = $u?->hasPermission('accessory_types.read') ?? false;

    /* ----------------------------
       صلاحيات إدارة المخزون
    -----------------------------*/
    $canWarehouses = $u?->hasPermission('warehouses.read') ?? false;
    $canInventoryOpeningBalance = $u?->hasPermission('inventory_opening_balance.read') ?? false;
    $canInventoryTransactions = $u?->hasPermission('inventory_transactions.read') ?? false;
    $canInventoryBalances = $u?->hasPermission('inventory_balances.read') ?? false;
    $canPurchaseInvoices = $u?->hasPermission('purchase_invoices.read') ?? false;
    $canStockTransfers = $u?->hasPermission('stock_transfers.read') ?? false;
    $canStockCount = $u?->hasPermission('stock_count.read') ?? false;
    $canInventoryReports = $u?->hasPermission('reports.inventory') ?? false;

    $hasInventory = $canWarehouses || $canInventoryOpeningBalance || $canInventoryTransactions 
        || $canInventoryBalances || $canPurchaseInvoices || $canItemGroups || $canItems
        || $canStockTransfers || $canStockCount || $canInventoryReports;

    /* ----------------------------
       صلاحيات إدارة الحسابات
    -----------------------------*/
    $canOperationTypes = $u?->hasPermission('operation_types.read') ?? false;
    $canCostCenters    = $u?->hasPermission('cost_centers.read') ?? false;
    $canSettings = $u?->hasPermission('settings.read') ?? false;
    $canCashBoxes = $u?->hasPermission('cashboxes.read') ?? false;
    $canCurrencies = $u?->hasPermission('currencies.read') ?? false;
    $canCustomers = $u?->hasPermission('customers.read') ?? false;
    $canExpenseTypes = $u?->hasPermission('expense_types.read') ?? false;
    $canEmployees = $u?->hasPermission('employees.read') ?? false;
    $canPaymentMethods = $u?->hasPermission('payment_methods.read') ?? false;
    $canSuppliers = $u?->hasPermission('suppliers.read') ?? false;
    $canAccountTypes   = $u?->hasPermission('account_types.read') ?? false;
    $canAccounts      = $u?->hasPermission('accounts.read') ?? false;
    $canOpeningBalance = $u?->hasPermission('opening_balance.read') ?? false;
    $canFiscalYears = $u?->hasPermission('fiscal_years.read') ?? false;

    $hasAccounts = $canCashBoxes || $canCurrencies || $canCustomers || $canExpenseTypes
        || $canEmployees || $canPaymentMethods || $canSuppliers || $canAccountTypes
        || $canAccounts || $canSettings || $canOperationTypes || $canCostCenters
        || $canOpeningBalance || $canFiscalYears || $canSalesInvoices;

    /* ----------------------------
       صلاحيات إدارة النظام
    -----------------------------*/
    $canUsers    = $u?->hasPermission('users.read') ?? false;
    $canRoles    = $u?->hasPermission('roles.read') ?? false;
    $canPerms    = $u?->hasPermission('permissions.read') ?? false;
    $canBranches = $u?->hasPermission('branches.read') ?? false;
    $canCompanies = $u?->hasPermission('companies.read') ?? false;

    /* ----------------------------
        مجموعات العرض
    -----------------------------*/
    $hasSetup  = $canAccessoryTypes || $canCutters || $canDetailTypes || $canImages || $canEmbroideryTypes || $canTailors
        || $canModelTypes || $canMeasurementEncodings || $canLengthEncodings || $canItemGroups || $canItems;
    $hasSewing = $canDetailInvoices || $hasSetup;
    $hasAuth = $canUsers || $canRoles || $canPerms || $canBranches || $canCompanies;
@endphp

<!-- ========================== DESKTOP SIDEBAR ========================== -->

<aside class="sidebar d-none d-md-block p-3"
       style="position: fixed; top: 64px; right: 0; bottom: 0; width: 260px; z-index: 1020; overflow-y: auto;">

    <nav class="nav flex-column">

        <!-- لوحة التحكم -->
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i> لوحة التحكم
        </a>


        <!-- ========================= إدارة الخياطة ========================= -->
        @if($hasSewing)
            <hr class="my-2">

            <div class="nav-link d-flex justify-content-between align-items-center"
                 data-bs-toggle="collapse" data-bs-target="#sewingMenu" style="cursor:pointer;">
                <span><i class="bi bi-scissors me-2"></i> إدارة الخياطة</span>
                <i class="bi bi-chevron-down"></i>
            </div>

            <div class="collapse show" id="sewingMenu">

                @if($canDetailInvoices)
                    <a class="nav-link ps-4" href="{{ route('detail-invoices.index') }}">
                        <i class="bi bi-bag-check me-2"></i> فواتير التفصيل
                    </a>
                @endif


                <!-- ========== التهيئة داخل الخياطة ========== -->
                @if($hasSetup)
                    <div class="nav-link ps-4 d-flex justify-content-between align-items-center"
                         data-bs-toggle="collapse" data-bs-target="#setupMenu"
                         style="cursor:pointer;">
                        <span><i class="bi bi-gear me-2"></i> التهيئة</span>
                        <i class="bi bi-chevron-down"></i>
                    </div>

                    <div class="collapse" id="setupMenu">

                        @if($canAccessoryTypes)
                            <a class="nav-link ps-5" href="{{ route('accessory-types.index') }}">
                                <i class="bi bi-stars me-2"></i> أنواع الإكسسوارات
                            </a>
                        @endif

                        @if($canDetailTypes)
                            <a class="nav-link ps-5" href="{{ route('detail-types.index') }}">
                                <i class="bi bi-diagram-3-fill me-2"></i> أنواع التفصيل
                            </a>
                        @endif

                        @if($canEmbroideryTypes)
                            <a class="nav-link ps-5" href="{{ route('embroidery-types.index') }}">
                                <i class="bi bi-palette-fill me-2"></i> أنواع التطريز
                            </a>
                        @endif

                        @if($canModelTypes)
                            <a class="nav-link ps-5" href="{{ route('model-types.index') }}">
                                <i class="bi bi-ui-checks-grid me-2"></i> أنواع الموديلات
                            </a>
                        @endif

                        @if($canImages)
                            <a class="nav-link ps-5" href="{{ route('model-images.index') }}">
                                <i class="bi bi-image me-2"></i> صور الموديلات
                            </a>
                        @endif

                        @if($canMeasurementEncodings)
                            <a class="nav-link ps-5" href="{{ route('measurement-encodings.index') }}">
                                <i class="bi bi-list-ol me-2"></i> ترميز القياسات
                            </a>
                        @endif

                        @if($canLengthEncodings)
                            <a class="nav-link ps-5" href="{{ route('length-encodings.index') }}">
                                <i class="bi bi-code-square me-2"></i> ترميز الأطوال
                            </a>
                        @endif

                        @if($canItemGroups)
                            <a class="nav-link ps-5" href="{{ route('item-groups.index') }}">
                                <i class="bi bi-collection me-2"></i> مجموعات الأصناف
                            </a>
                        @endif

                        @if($canItems)
                            <a class="nav-link ps-5" href="{{ route('items.index') }}">
                                <i class="bi bi-box-seam me-2"></i> الأصناف
                            </a>
                        @endif

                    </div>
                @endif

                @if($canCutters)
                    <a class="nav-link ps-4" href="{{ route('cutters.index') }}">
                        <i class="bi bi-scissors me-2"></i> القصاصين
                    </a>
                @endif

                @if($canTailors)
                    <a class="nav-link ps-4" href="{{ route('tailors.index') }}">
                        <i class="bi bi-person-workspace me-2"></i> الخياطين
                    </a>
                @endif

            </div>

        @endif


        <!-- ========================= إدارة المخزون ========================= -->
        @if($hasInventory)
            <hr class="my-2">

            <div class="nav-link d-flex justify-content-between align-items-center"
                 data-bs-toggle="collapse" data-bs-target="#inventoryMenu" style="cursor:pointer;">
                <span><i class="bi bi-box-seam me-2"></i> إدارة المخزون</span>
                <i class="bi bi-chevron-down"></i>
            </div>

            <div class="collapse show" id="inventoryMenu">

                @if($canWarehouses)
                    <a class="nav-link ps-4" href="{{ route('warehouses.index') }}">
                        <i class="bi bi-building me-2"></i> المستودعات
                    </a>
                @endif

                @if($canItemGroups)
                    <a class="nav-link ps-4" href="{{ route('item-groups.index') }}">
                        <i class="bi bi-collection me-2"></i> مجموعات الأصناف
                    </a>
                @endif

                @if($canItems)
                    <a class="nav-link ps-4" href="{{ route('items.index') }}">
                        <i class="bi bi-box me-2"></i> الأصناف
                    </a>
                @endif

                @if($canInventoryOpeningBalance)
                    <a class="nav-link ps-4" href="{{ route('inventory.opening-balance.index') }}">
                        <i class="bi bi-journal-arrow-up me-2"></i> الرصيد الافتتاحي
                    </a>
                @endif

                @if($canPurchaseInvoices)
                    <a class="nav-link ps-4" href="{{ route('purchase-invoices.index') }}">
                        <i class="bi bi-receipt me-2"></i> فواتير الشراء
                    </a>
                @endif

                @if($canInventoryTransactions)
                    <a class="nav-link ps-4" href="{{ route('inventory-transactions.index') }}">
                        <i class="bi bi-arrow-left-right me-2"></i> حركات المخزون
                    </a>
                @endif

                @if($canInventoryBalances)
                    <a class="nav-link ps-4" href="{{ route('inventory-balances.index') }}">
                        <i class="bi bi-graph-up me-2"></i> أرصدة المخزون
                    </a>
                @endif

                @if($canStockTransfers)
                    <a class="nav-link ps-4" href="{{ route('stock-transfers.index') }}">
                        <i class="bi bi-arrow-repeat me-2"></i> تحويلات المخزون
                    </a>
                @endif

                @if($canStockCount)
                    <a class="nav-link ps-4" href="{{ route('stock-count.index') }}">
                        <i class="bi bi-clipboard-check me-2"></i> جرد المخزون
                    </a>
                @endif

                @if($canInventoryReports)
                    <a class="nav-link ps-4" href="{{ route('inventory-reports.index') }}">
                        <i class="bi bi-file-earmark-bar-graph me-2"></i> تقارير المخزون
                    </a>
                @endif

            </div>
        @endif


        <!-- ========================= إدارة الحسابات ========================= -->
        @if($hasAccounts)
            <hr class="my-2">

            <div class="nav-link d-flex justify-content-between align-items-center"
                 data-bs-toggle="collapse" data-bs-target="#accountsMenu"
                 style="cursor:pointer;">
                <span><i class="bi bi-wallet2 me-2"></i> إدارة الحسابات</span>
                <i class="bi bi-chevron-down"></i>
            </div>

            <div class="collapse" id="accountsMenu">

                <!-- ========== التهيئة المحاسبية ========== -->
                <div class="nav-link ps-4 d-flex justify-content-between align-items-center"
                     data-bs-toggle="collapse" data-bs-target="#accountsSetupMenu"
                     style="cursor:pointer;">
                    <span><i class="bi bi-gear me-2"></i> التهيئة المحاسبية</span>
                    <i class="bi bi-chevron-down"></i>
                </div>

                <div class="collapse" id="accountsSetupMenu">
                    @if($canSettings)
                        <a class="nav-link ps-5" href="{{ route('settings.accounts.index') }}">
                            <i class="bi bi-gear-fill me-2"></i> إعدادات الحسابات
                        </a>
                    @endif

                    @if($canOperationTypes)
                        <a class="nav-link ps-5" href="{{ route('operation-types.index') }}">
                            <i class="bi bi-diagram-3-fill me-2"></i> أنواع العمليات المحاسبية
                        </a>
                    @endif

                    @if($canCostCenters)
                        <a class="nav-link ps-5" href="{{ route('cost-centers.index') }}">
                            <i class="bi bi-pin-map-fill me-2"></i> مراكز التكلفة
                        </a>
                    @endif

                    @if($canFiscalYears)
                        <a class="nav-link ps-5" href="{{ route('fiscal-years.index') }}">
                            <i class="bi bi-calendar-range me-2"></i> السنوات المالية
                        </a>
                    @endif

                    @if($canExpenseTypes)
                        <a class="nav-link ps-5" href="{{ route('expense-types.index') }}">
                            <i class="bi bi-list-ul me-2"></i> أنواع المصروفات
                        </a>
                    @endif

                    @if($canAccountTypes)
                        <a class="nav-link ps-5" href="{{ route('account-types.index') }}">
                            <i class="bi bi-journal-richtext me-2"></i> أنواع الحسابات
                        </a>
                    @endif

                    @if($canCurrencies)
                        <a class="nav-link ps-5" href="{{ route('currencies.index') }}">
                            <i class="bi bi-cash-coin me-2"></i> العملات
                        </a>
                    @endif

                    @if($canPaymentMethods)
                        <a class="nav-link ps-5" href="{{ route('payment-methods.index') }}">
                            <i class="bi bi-credit-card-2-back me-2"></i> طرق الدفع
                        </a>
                    @endif
                </div>

                <!-- ========== المدخلات المحاسبية ========== -->
                <div class="nav-link ps-4 mt-2 d-flex justify-content-between align-items-center"
                     data-bs-toggle="collapse" data-bs-target="#accountsEntriesMenu"
                     style="cursor:pointer;">
                    <span><i class="bi bi-journal-text me-2"></i> المدخلات المحاسبية</span>
                    <i class="bi bi-chevron-down"></i>
                </div>

                <div class="collapse" id="accountsEntriesMenu">
                    @if($canAccounts)
                        <a class="nav-link ps-5" href="{{ route('accounts.index') }}">
                            <i class="bi bi-diagram-3 me-2"></i> دليل الحسابات
                        </a>
                    @endif

                    @if($canCashBoxes)
                        <a class="nav-link ps-5" href="{{ route('cashboxes.index') }}">
                            <i class="bi bi-safe me-2"></i> الصناديق/البنوك
                        </a>
                    @endif

                    @if($canCustomers)
                        <a class="nav-link ps-5" href="{{ route('customers.index') }}">
                            <i class="bi bi-person-lines-fill me-2"></i> العملاء
                        </a>
                    @endif

                    @if($canSuppliers)
                        <a class="nav-link ps-5" href="{{ route('suppliers.index') }}">
                            <i class="bi bi-truck me-2"></i> الموردين
                        </a>
                    @endif

                    @if($canEmployees)
                        <a class="nav-link ps-5" href="{{ route('employees.index') }}">
                            <i class="bi bi-person-badge me-2"></i> الموظفون
                        </a>
                    @endif

                    @if($canOpeningBalance)
                        <a class="nav-link ps-5" href="{{ route('opening_balance.create') }}">
                            <i class="bi bi-journal-arrow-up me-2"></i> الرصيد الافتتاحي
                        </a>
                    @endif

                    @if($u?->hasPermission('journal_entries.read') ?? false)
                        <a class="nav-link ps-5" href="{{ route('journal-entries.index') }}">
                            <i class="bi bi-pencil-square me-2"></i> قيود اليومية
                        </a>
                    @endif

                    @if($canSalesInvoices)
                        <a class="nav-link ps-5" href="{{ route('sales-invoices.index') }}">
                            <i class="bi bi-receipt me-2"></i> فواتير البيع
                        </a>
                    @endif

                    @if($u?->hasPermission('journal_postings.read') ?? false)
                        <a class="nav-link ps-5" href="{{ route('journal-postings.index') }}">
                            <i class="bi bi-arrow-up-circle me-2"></i> الترحيل المحاسبي
                        </a>
                    @endif

                    @if($u?->hasPermission('reports.accounting') ?? false)
                        <a class="nav-link ps-5" href="{{ route('reports.financial') }}">
                            <i class="bi bi-file-earmark-bar-graph me-2"></i> التقارير المحاسبية
                        </a>
                    @endif
                </div>

            </div>
        @endif


        <!-- ========================= إدارة الصلاحيات ========================= -->
        @if($hasAuth)
            <hr class="my-2">

            <div class="nav-link d-flex justify-content-between align-items-center"
                 data-bs-toggle="collapse" data-bs-target="#authMenu" style="cursor:pointer;">
                <span><i class="bi bi-shield-lock me-2"></i> إدارة الصلاحيات</span>
                <i class="bi bi-chevron-down"></i>
            </div>

            <div class="collapse" id="authMenu">

                @if($canUsers)
                    <a class="nav-link ps-4" href="{{ route('users.index') }}">
                        <i class="bi bi-people me-2"></i> المستخدمون
                    </a>
                @endif

                @if($canRoles)
                    <a class="nav-link ps-4" href="{{ route('roles.index') }}">
                        <i class="bi bi-person-badge me-2"></i> الأدوار
                    </a>
                @endif

                @if($canPerms)
                    <a class="nav-link ps-4" href="{{ route('permissions.index') }}">
                        <i class="bi bi-key me-2"></i> الصلاحيات
                    </a>
                @endif

                @if($canBranches)
                    <a class="nav-link ps-4" href="{{ route('branches.index') }}">
                        <i class="bi bi-diagram-3 me-2"></i> الفروع
                    </a>
                @endif

                @if($canCompanies)
                    <a class="nav-link ps-4" href="{{ route('companies.index') }}">
                        <i class="bi bi-building me-2"></i> الشركات
                    </a>
                @endif

            </div>
        @endif

    </nav>
</aside>



<!-- ========================== MOBILE SIDEBAR ========================== -->

<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas">

    <div class="offcanvas-header">
        <h5 class="offcanvas-title">القائمة</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body p-0">

        <nav class="nav flex-column">

            <!-- Dashboard -->
            <a class="nav-link px-3" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> لوحة التحكم
            </a>

            <!-- إدارة الخياطة -->
            @if($hasSewing)
                <hr class="my-2">

                <a class="nav-link px-3 d-flex justify-content-between"
                   data-bs-toggle="collapse" href="#mSewingMenu">
                    <span><i class="bi bi-scissors me-2"></i> إدارة الخياطة</span>
                    <i class="bi bi-chevron-down"></i>
                </a>

                <div class="collapse" id="mSewingMenu">

                    @if($canDetailInvoices)
                        <a class="nav-link px-4" href="{{ route('detail-invoices.index') }}">
                            <i class="bi bi-bag-check me-2"></i> فواتير التفصيل
                        </a>
                    @endif

                    @if($hasSetup)
                        <a class="nav-link px-4 d-flex justify-content-between"
                           data-bs-toggle="collapse" href="#mSetupMenu">
                            <span><i class="bi bi-gear me-2"></i> التهيئة</span>
                            <i class="bi bi-chevron-down"></i>
                        </a>

                        <div class="collapse" id="mSetupMenu">
                            @if($canAccessoryTypes)
                                <a class="nav-link px-5" href="{{ route('accessory-types.index') }}">
                                    <i class="bi bi-stars me-2"></i> أنواع الإكسسوارات
                                </a>
                            @endif

                            @if($canDetailTypes)
                                <a class="nav-link px-5" href="{{ route('detail-types.index') }}">
                                    <i class="bi bi-diagram-3-fill me-2"></i> أنواع التفصيل
                                </a>
                            @endif

                            @if($canEmbroideryTypes)
                                <a class="nav-link px-5" href="{{ route('embroidery-types.index') }}">
                                    <i class="bi bi-palette-fill me-2"></i> أنواع التطريز
                                </a>
                            @endif

                            @if($canModelTypes)
                                <a class="nav-link px-5" href="{{ route('model-types.index') }}">
                                    <i class="bi bi-ui-checks-grid me-2"></i> أنواع الموديلات
                                </a>
                            @endif

                            @if($canImages)
                                <a class="nav-link px-5" href="{{ route('model-images.index') }}">
                                    <i class="bi bi-image me-2"></i> صور الموديلات
                                </a>
                            @endif

                            @if($canMeasurementEncodings)
                                <a class="nav-link px-5" href="{{ route('measurement-encodings.index') }}">
                                    <i class="bi bi-list-ol me-2"></i> ترميز القياسات
                                </a>
                            @endif

                            @if($canLengthEncodings)
                                <a class="nav-link px-5" href="{{ route('length-encodings.index') }}">
                                    <i class="bi bi-code-square me-2"></i> ترميز الأطوال
                                </a>
                            @endif

                            @if($canItemGroups)
                                <a class="nav-link px-5" href="{{ route('item-groups.index') }}">
                                    <i class="bi bi-collection me-2"></i> مجموعات الأصناف
                                </a>
                            @endif

                            @if($canItems)
                                <a class="nav-link px-5" href="{{ route('items.index') }}">
                                    <i class="bi bi-box-seam me-2"></i> الأصناف
                                </a>
                            @endif
                        </div>
                    @endif

                    @if($canCutters)
                        <a class="nav-link px-4" href="{{ route('cutters.index') }}">
                            <i class="bi bi-scissors me-2"></i> القصاصين
                        </a>
                    @endif

                    @if($canTailors)
                        <a class="nav-link px-4" href="{{ route('tailors.index') }}">
                            <i class="bi bi-person-workspace me-2"></i> الخياطين
                        </a>
                    @endif

                </div>
            @endif

            {{-- إدارة المخزون - موبايل --}}
            @if($hasInventory)
                <hr class="my-2">

                <a class="nav-link px-3 d-flex justify-content-between"
                   data-bs-toggle="collapse" href="#mInventoryMenu">
                    <span><i class="bi bi-box-seam me-2"></i> إدارة المخزون</span>
                    <i class="bi bi-chevron-down"></i>
                </a>

                <div class="collapse" id="mInventoryMenu">
                    @if($canWarehouses)
                        <a class="nav-link px-4" href="{{ route('warehouses.index') }}">
                            <i class="bi bi-building me-2"></i> المستودعات
                        </a>
                    @endif

                    @if($canItemGroups)
                        <a class="nav-link px-4" href="{{ route('item-groups.index') }}">
                            <i class="bi bi-collection me-2"></i> مجموعات الأصناف
                        </a>
                    @endif

                    @if($canItems)
                        <a class="nav-link px-4" href="{{ route('items.index') }}">
                            <i class="bi bi-box me-2"></i> الأصناف
                        </a>
                    @endif

                    @if($canInventoryOpeningBalance)
                        <a class="nav-link px-4" href="{{ route('inventory.opening-balance.index') }}">
                            <i class="bi bi-journal-arrow-up me-2"></i> الرصيد الافتتاحي
                        </a>
                    @endif

                    @if($canPurchaseInvoices)
                        <a class="nav-link px-4" href="{{ route('purchase-invoices.index') }}">
                            <i class="bi bi-receipt me-2"></i> فواتير الشراء
                        </a>
                    @endif

                    @if($canInventoryTransactions)
                        <a class="nav-link px-4" href="{{ route('inventory-transactions.index') }}">
                            <i class="bi bi-arrow-left-right me-2"></i> حركات المخزون
                        </a>
                    @endif

                    @if($canInventoryBalances)
                        <a class="nav-link px-4" href="{{ route('inventory-balances.index') }}">
                            <i class="bi bi-graph-up me-2"></i> أرصدة المخزون
                        </a>
                    @endif

                    @if($canStockTransfers)
                        <a class="nav-link px-4" href="{{ route('stock-transfers.index') }}">
                            <i class="bi bi-arrow-repeat me-2"></i> تحويلات المخزون
                        </a>
                    @endif

                    @if($canStockCount)
                        <a class="nav-link px-4" href="{{ route('stock-count.index') }}">
                            <i class="bi bi-clipboard-check me-2"></i> جرد المخزون
                        </a>
                    @endif

                    @if($canInventoryReports)
                        <a class="nav-link px-4" href="{{ route('inventory-reports.index') }}">
                            <i class="bi bi-file-earmark-bar-graph me-2"></i> تقارير المخزون
                        </a>
                    @endif
                </div>
            @endif

            {{-- إدارة الحسابات - موبايل --}}
            @if($hasAccounts)
                <hr class="my-2">

                <a class="nav-link px-3 d-flex justify-content-between"
                   data-bs-toggle="collapse" href="#mAccountsMenu">
                    <span><i class="bi bi-wallet2 me-2"></i> إدارة الحسابات</span>
                    <i class="bi bi-chevron-down"></i>
                </a>

                <div class="collapse" id="mAccountsMenu">
                    <!-- التهيئة -->
                    <a class="nav-link px-4 d-flex justify-content-between" data-bs-toggle="collapse" href="#mAccountsSetupMenu">
                        <span><i class="bi bi-gear me-2"></i> التهيئة المحاسبية</span>
                        <i class="bi bi-chevron-down"></i>
                    </a>
                    <div class="collapse" id="mAccountsSetupMenu">
                        @if($canSettings)
                            <a class="nav-link px-5" href="{{ route('settings.accounts.index') }}">
                                <i class="bi bi-gear-fill me-2"></i> إعدادات الحسابات
                            </a>
                        @endif

                        @if($canOperationTypes)
                            <a class="nav-link px-5" href="{{ route('operation-types.index') }}">
                                <i class="bi bi-diagram-3-fill me-2"></i> أنواع العمليات المحاسبية
                            </a>
                        @endif

                        @if($canCostCenters)
                            <a class="nav-link px-5" href="{{ route('cost-centers.index') }}">
                                <i class="bi bi-pin-map-fill me-2"></i> مراكز التكلفة
                            </a>
                        @endif

                        @if($canFiscalYears)
                            <a class="nav-link px-5" href="{{ route('fiscal-years.index') }}">
                                <i class="bi bi-calendar-range me-2"></i> السنوات المالية
                            </a>
                        @endif

                        @if($canExpenseTypes)
                            <a class="nav-link px-5" href="{{ route('expense-types.index') }}">
                                <i class="bi bi-list-ul me-2"></i> أنواع المصروفات
                            </a>
                        @endif

                        @if($canAccountTypes)
                            <a class="nav-link px-5" href="{{ route('account-types.index') }}">
                                <i class="bi bi-journal-richtext me-2"></i> أنواع الحسابات
                            </a>
                        @endif

                        @if($canCurrencies)
                            <a class="nav-link px-5" href="{{ route('currencies.index') }}">
                                <i class="bi bi-cash-coin me-2"></i> العملات
                            </a>
                        @endif

                        @if($canPaymentMethods)
                            <a class="nav-link px-5" href="{{ route('payment-methods.index') }}">
                                <i class="bi bi-credit-card-2-back me-2"></i> طرق الدفع
                            </a>
                        @endif
                    </div>

                    <!-- المدخلات -->
                    <a class="nav-link px-4 d-flex justify-content-between mt-2" data-bs-toggle="collapse" href="#mAccountsEntriesMenu">
                        <span><i class="bi bi-journal-text me-2"></i> المدخلات المحاسبية</span>
                        <i class="bi bi-chevron-down"></i>
                    </a>
                    <div class="collapse" id="mAccountsEntriesMenu">
                        @if($canAccounts)
                            <a class="nav-link px-5" href="{{ route('accounts.index') }}">
                                <i class="bi bi-diagram-3 me-2"></i> دليل الحسابات
                            </a>
                        @endif

                        @if($canCashBoxes)
                            <a class="nav-link px-5" href="{{ route('cashboxes.index') }}">
                                <i class="bi bi-safe me-2"></i> الصناديق/البنوك
                            </a>
                        @endif

                        @if($canCustomers)
                            <a class="nav-link px-5" href="{{ route('customers.index') }}">
                                <i class="bi bi-person-lines-fill me-2"></i> العملاء
                            </a>
                        @endif

                        @if($canSuppliers)
                            <a class="nav-link px-5" href="{{ route('suppliers.index') }}">
                                <i class="bi bi-truck me-2"></i> الموردين
                            </a>
                        @endif

                        @if($canEmployees)
                            <a class="nav-link px-5" href="{{ route('employees.index') }}">
                                <i class="bi bi-person-badge me-2"></i> الموظفون
                            </a>
                        @endif

                        @if($canOpeningBalance)
                            <a class="nav-link px-5" href="{{ route('opening_balance.create') }}">
                                <i class="bi bi-journal-arrow-up me-2"></i> الرصيد الافتتاحي
                            </a>
                        @endif

                        @if($u?->hasPermission('journal_entries.read') ?? false)
                            <a class="nav-link px-5" href="{{ route('journal-entries.index') }}">
                                <i class="bi bi-pencil-square me-2"></i> قيود اليومية
                            </a>
                        @endif

                        @if($canSalesInvoices)
                            <a class="nav-link px-5" href="{{ route('sales-invoices.index') }}">
                                <i class="bi bi-receipt me-2"></i> فواتير البيع
                            </a>
                        @endif

                        @if($u?->hasPermission('journal_postings.read') ?? false)
                            <a class="nav-link px-5" href="{{ route('journal-postings.index') }}">
                                <i class="bi bi-arrow-up-circle me-2"></i> الترحيل المحاسبي
                            </a>
                        @endif

                        @if($u?->hasPermission('reports.accounting') ?? false)
                            <a class="nav-link px-5" href="{{ route('reports.financial') }}">
                                <i class="bi bi-file-earmark-bar-graph me-2"></i> التقارير المحاسبية
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <!-- إدارة الصلاحيات -->
            @if($hasAuth)
                <hr class="my-2">

                <a class="nav-link px-3 d-flex justify-content-between" data-bs-toggle="collapse" href="#mAuthMenu">
                    <span><i class="bi bi-shield-lock me-2"></i> إدارة الصلاحيات</span>
                    <i class="bi bi-chevron-down"></i>
                </a>

                <div class="collapse" id="mAuthMenu">
                    @if($canUsers)
                        <a class="nav-link px-4" href="{{ route('users.index') }}">
                            <i class="bi bi-people me-2"></i> المستخدمون
                        </a>
                    @endif

                    @if($canRoles)
                        <a class="nav-link px-4" href="{{ route('roles.index') }}">
                            <i class="bi bi-person-badge me-2"></i> الأدوار
                        </a>
                    @endif

                    @if($canPerms)
                        <a class="nav-link px-4" href="{{ route('permissions.index') }}">
                            <i class="bi bi-key me-2"></i> الصلاحيات
                        </a>
                    @endif

                    @if($canBranches)
                        <a class="nav-link px-4" href="{{ route('branches.index') }}">
                            <i class="bi bi-diagram-3 me-2"></i> الفروع
                        </a>
                    @endif

                    @if($canCompanies)
                        <a class="nav-link px-4" href="{{ route('companies.index') }}">
                            <i class="bi bi-building me-2"></i> الشركات
                        </a>
                    @endif
                </div>
            @endif

        </nav>

    </div>

</div>