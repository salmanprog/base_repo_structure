@extends('layouts.admin.master')

@section('title', 'Add Product Category')

@include('screens.admin.partials.summernote-assets')

@section('content')
    <form method="POST" action="{{ route('admin.ecommerce.categories.store') }}" enctype="multipart/form-data" class="aqua-form" novalidate>
        @csrf
        @include('screens.admin.ecommerce.categories._form', ['category' => null, 'parents' => $parents])
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin/file-upload.js') }}?v=4"></script>
@endpush
