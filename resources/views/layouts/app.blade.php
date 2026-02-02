<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Gudang SaaS')</title>
    @vite('resources/js/app.js')
    <link href="/css/app.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-100">
    <div class="flex">
        @include('layouts.sidebar')
        <div class="flex-1 p-6">
            @yield('content')
        </div>
    </div>

    <x-toast />

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            @if(session('status'))
                window.dispatchEvent(new CustomEvent('show-toast', { detail: "{{ addslashes(session('status')) }}" }));
            @endif
            @if(session('error'))
                window.dispatchEvent(new CustomEvent('show-toast', { detail: "{{ addslashes(session('error')) }}" }));
            @endif
        });
    </script>
</body>
</html>
