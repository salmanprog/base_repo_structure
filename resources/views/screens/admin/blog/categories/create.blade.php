@extends('layouts.admin.master')

@section('title', 'Add Category')

@include('screens.admin.partials.summernote-assets')

@section('content')
    <form method="POST" action="{{ route('admin.blog.categories.store') }}" enctype="multipart/form-data" class="aqua-form" novalidate>
        @csrf
        @include('screens.admin.blog.categories._form', ['category' => null, 'statuses' => $statuses])
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin/file-upload.js') }}?v=4"></script>
@endpush
