@extends('layouts.admin.master')

@section('title', 'Add Product')

@include('screens.admin.partials.summernote-assets')

@section('content')
    <form method="POST" action="{{ route('admin.ecommerce.products.store') }}" enctype="multipart/form-data" class="aqua-form" novalidate>
        @csrf
        @include('screens.admin.ecommerce.products._form', ['product' => null, 'categories' => $categories])
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin/file-upload.js') }}?v=4"></script>
    <script src="{{ asset('js/admin/product-form.js') }}?v=2"></script>
@endpush
