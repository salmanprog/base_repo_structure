@php
    $adminFavicon = \App\Models\SiteSetting::current()->faviconUrl();
@endphp
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="{{ config('app.name') }} admin panel.">
<meta name="author" content="{{ config('app.name') }}">
<title>@yield('title', $pageTitle ?? 'Admin') · {{ config('app.name', 'Admin') }}</title>
@if ($adminFavicon)
    <link rel="icon" href="{{ $adminFavicon }}">
@endif

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://api.fontshare.com" crossorigin>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
<link rel="stylesheet" href="{{ asset('css/admin/aqua.css') }}?v=64">
@stack('styles')
