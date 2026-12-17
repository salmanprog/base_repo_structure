@extends('layouts.admin.master')

@section('title', 'Edit Post')

@include('screens.admin.partials.summernote-assets')

@section('content')
    @if (session('success'))
        <div class="aqua-flash success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.blog.posts.update', $post) }}" enctype="multipart/form-data" class="aqua-form" novalidate>
        @csrf
        @method('PUT')
        @include('screens.admin.blog.posts._form', [
            'post' => $post,
            'categories' => $categories,
            'statuses' => $statuses,
        ])
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin/file-upload.js') }}?v=4"></script>
@endpush
