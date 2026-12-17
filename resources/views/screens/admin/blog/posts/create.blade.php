@extends('layouts.admin.master')

@section('title', 'Add Post')

@include('screens.admin.partials.summernote-assets')

@section('content')
    <form method="POST" action="{{ route('admin.blog.posts.store') }}" enctype="multipart/form-data" class="aqua-form" novalidate>
        @csrf
        @include('screens.admin.blog.posts._form', [
            'post' => null,
            'categories' => $categories,
            'statuses' => $statuses,
        ])
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin/file-upload.js') }}?v=4"></script>
@endpush
