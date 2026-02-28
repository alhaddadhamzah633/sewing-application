{{-- resources/views/accounts/_tree_node.blade.php --}}

@php
    $hasChildren = $node->childrenRecursive && $node->childrenRecursive->count() > 0;
@endphp

<li class="account-tree-item"
    data-code="{{ $node->code }}"
    data-name="{{ $node->name }}">

    <div class="d-flex align-items-center tree-node-row mb-1">

        @if($hasChildren)
            <button type="button"
                    class="btn btn-sm btn-link p-0 me-1 tree-toggle"
                    data-node-id="{{ $node->id }}">
                <i class="bi bi-plus-square"></i>
            </button>
        @else
            {{-- مساحة فارغة بدل الزر للحفاظ على المحاذاة --}}
            <span class="me-3"></span>
        @endif

        <span class="fw-bold">{{ $node->code }}</span>
        <span class="ms-1">{{ $node->name }}</span>

        @if(!$node->is_active)
            <span class="badge bg-danger ms-2">معطّل</span>
        @endif
    </div>

    @if($hasChildren)
        <ul class="list-unstyled ms-3 tree-children"
            data-parent-id="{{ $node->id }}"
            style="display: none;">
            @foreach($node->childrenRecursive as $child)
                @include('accounts._tree_node', ['node' => $child])
            @endforeach
        </ul>
    @endif

</li>
