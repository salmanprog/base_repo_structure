<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Admin') }} · Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/admin/portal.css') }}?v=6">
</head>
<body class="portal-body">
    <canvas id="portal-ai-canvas" class="portal-canvas" aria-hidden="true"></canvas>
    <div class="portal-veil" aria-hidden="true"></div>

    <div class="portal">
        <div class="portal-shell">
            <section class="portal-brand" aria-label="Brand">
                <div
                    class="portal-brand__media"
                    role="img"
                    aria-label="Admin portal"
                    style="background-image: url('{{ asset('images/portal/ro-plant-login.jpg') }}');"
                ></div>
                <div class="portal-brand__overlay" aria-hidden="true"></div>
                <div class="portal-brand__scan" aria-hidden="true"></div>

                <a href="{{ url('/') }}" class="portal-logo">
                    <span class="portal-logo__mark">
                        <i class="fa-solid fa-droplet"></i>
                    </span>
                    <span class="portal-logo__text">
                        <strong>{{ config('app.name', 'Admin') }}</strong>
                        <span>Secure portal</span>
                    </span>
                </a>

                <div class="portal-brand__hero">
                    <div class="portal-brand__badge">
                        <i class="fa-solid fa-shield-halved"></i>
                        Secure access
                    </div>
                    <h1>One portal for your admin operations.</h1>
                    <p>Sign in to manage modules, users, and day-to-day control from a single place.</p>
                </div>

                <div class="portal-brand__foot">
                    <div>
                        <strong>Role</strong>
                        Based access
                    </div>
                    <div>
                        <strong>CMS</strong>
                        Modules
                    </div>
                    <div>
                        <strong>Aqua</strong>
                        Theme
                    </div>
                </div>
            </section>

            <section class="portal-panel">
                <div class="portal-card">
                    {{ $slot }}
                </div>
            </section>
        </div>
    </div>

    <script src="{{ asset('js/admin/portal-ai.js') }}?v=5"></script>
    <script src="{{ asset('js/admin/portal-login.js') }}?v=5"></script>
</body>
</html>
