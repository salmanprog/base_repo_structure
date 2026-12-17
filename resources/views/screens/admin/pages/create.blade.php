@extends('layouts.admin.master')

@section('title', 'Add Page')

@include('screens.admin.partials.summernote-assets')

@section('content')
    <form method="POST" action="{{ route('admin.pages.store') }}" enctype="multipart/form-data" class="aqua-form" novalidate>
        @csrf
        @include('screens.admin.pages._form')
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin/file-upload.js') }}?v=3"></script>
    <script src="{{ asset('js/admin/page-form.js') }}?v=7"></script>
@endpush
