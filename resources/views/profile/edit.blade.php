@extends('layouts.admin.master')

@section('title', 'Profile')

@section('content')
    <section class="dash-welcome">
        <h2>Profile</h2>
    </section>

    <section class="dash-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));gap:16px">
        <div class="aqua-panel">
            <div class="aqua-panel__head">
                <h3>Profile information</h3>
            </div>
            <div class="aqua-panel__body">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="aqua-panel">
            <div class="aqua-panel__head">
                <h3>Update password</h3>
            </div>
            <div class="aqua-panel__body">
                @include('profile.partials.update-password-form')
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/admin/profile-ajax.js') }}?v=7"></script>
@endpush
