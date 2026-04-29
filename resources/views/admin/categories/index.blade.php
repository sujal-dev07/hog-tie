@extends('admin.layouts.app')

@section('content')
<style>
    /* ── Category Tree ── */
.category-tree {
    list-style: none;
    padding: 0;
    margin: 0;
}

/* ── Top-level item ── */
.category-item {
    padding: 14px 18px;
    border-bottom: 1px solid rgba(160, 98, 42, 0.1);
    transition: background 0.22s ease;
}

.category-item:last-child {
    border-bottom: none;
}

.category-item:hover {
    background: var(--beige-pale);
}

/* ── Category name ── */
.category-name {
    font-family: var(--font-body);
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--brown-deep);
    letter-spacing: 0.02em;
}

/* ── Child level ── */
.category-tree--child {
    margin-top: 10px;
    margin-left: 20px;
    border-left: 2px solid var(--gold);
    border-radius: 0 0 0 4px;
    padding-left: 0;
}

.category-tree--child > .category-item {
    background: var(--beige-pale);
    border-bottom: 1px solid rgba(160, 98, 42, 0.08);
    padding: 10px 16px;
}

.category-tree--child > .category-item:hover {
    background: var(--beige-light);
}

.category-tree--child .category-name {
    font-size: 0.85rem;
    font-weight: 400;
    color: var(--text-secondary);
}

/* ── Grandchild level ── */
.category-tree--grandchild {
    margin-top: 8px;
    margin-left: 20px;
    border-left: 2px solid var(--brown-pale);
    padding-left: 0;
}

.category-tree--grandchild > .category-item {
    background: var(--beige-cream);
    padding: 8px 14px;
    border-bottom: 1px solid rgba(160, 98, 42, 0.06);
}

.category-tree--grandchild > .category-item:hover {
    background: var(--beige-light);
}

.category-tree--grandchild .category-name {
    font-size: 0.8rem;
    font-weight: 300;
    color: var(--text-muted);
}

    </style>

<div class="page-header">
    <h1 class="page-title">Gift Categories</h1>
    <p class="page-subtitle">Manage your product category hierarchy</p>
</div>

<div style="margin-bottom: 24px;">
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        + Add Category
    </a>
</div>

<div class="card">
    <ul class="category-tree">
        @foreach ($categories as $category)
            <li class="category-item">
                <span class="category-name">{{ $category->name }}</span>

                @if ($category->children->count())
                    <ul class="category-tree category-tree--child">
                        @foreach ($category->children as $child)
                            <li class="category-item">
                                <span class="category-name">{{ $child->name }}</span>

                                @if ($child->children->count())
                                    <ul class="category-tree category-tree--grandchild">
                                        @foreach ($child->children as $subChild)
                                            <li class="category-item">
                                                <span class="category-name">{{ $subChild->name }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                            </li>
                        @endforeach
                    </ul>
                @endif

            </li>
        @endforeach
    </ul>
</div>

@endsection