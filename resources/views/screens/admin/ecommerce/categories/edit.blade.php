@extends('layouts.admin.master')

@section('title', 'Edit Product Category')

@include('screens.admin.partials.summernote-assets')

@section('content')
    @if (session('success'))
        <div class="aqua-flash success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.ecommerce.categories.update', $category) }}" enctype="multipart/form-data" class="aqua-form" novalidate>
        @csrf
        @method('PUT')
        @include('screens.admin.ecommerce.categories._form', ['category' => $category, 'parents' => $parents])
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin/file-upload.js') }}?v=4"></script>
@endpush
