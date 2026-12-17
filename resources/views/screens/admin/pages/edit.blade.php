@extends('layouts.admin.master')

@section('title', 'Edit Page')

@include('screens.admin.partials.summernote-assets')

@section('content')
    @if (session('success'))
        <div class="aqua-flash success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data" class="aqua-form" novalidate>
        @csrf
        @method('PUT')
        @include('screens.admin.pages._form', ['page' => $page, 'customFields' => $customFields])
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin/file-upload.js') }}?v=3"></script>
    <script src="{{ asset('js/admin/page-form.js') }}?v=7"></script>
@endpush
