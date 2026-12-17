@extends('layouts.admin.master')

@section('title', 'Edit Product')

@include('screens.admin.partials.summernote-assets')

@section('content')
    @if (session('success'))
        <div class="aqua-flash success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.ecommerce.products.update', $product) }}" enctype="multipart/form-data" class="aqua-form" novalidate>
        @csrf
        @method('PUT')
        @include('screens.admin.ecommerce.products._form', ['product' => $product, 'categories' => $categories])
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin/file-upload.js') }}?v=4"></script>
    <script src="{{ asset('js/admin/product-form.js') }}?v=2"></script>
@endpush
