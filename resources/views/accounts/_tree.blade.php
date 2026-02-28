{{-- resources/views/accounts/_tree.blade.php --}}

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>الشجرة المحاسبية</strong>

        <div class="btn-group btn-group-sm">
            <button type="button" class="btn btn-outline-secondary" id="expandAllTree">
                <i class="bi bi-plus-square"></i> توسيع الكل
            </button>
            <button type="button" class="btn btn-outline-secondary" id="collapseAllTree">
                <i class="bi bi-dash-square"></i> طي الكل
            </button>
        </div>
    </div>

    <div class="card-body" style="max-height: 550px; overflow-y: auto;">

        @if($treeRoots->isEmpty())
            <p class="text-muted mb-0">لا توجد حسابات في الشجرة.</p>
        @else
            <ul class="list-unstyled account-tree-root">
                @foreach($treeRoots as $node)
                    @include('accounts._tree_node', ['node' => $node])
                @endforeach
            </ul>
        @endif

    </div>
</div>
