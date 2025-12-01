<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ config('app.name', 'Laravel') }}</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
<div class="min-h-screen">
@include('layouts.navigation')
<!-- Header opcional de Breeze -->
@isset($header)
<header class="bg-white shadow">
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
{{ $header }}
</div>
</header>
@endisset
<!-- Contenido de la página -->
<main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
@if (isset($slot))
{{ $slot }} {{-- Cuando la vista usa <x-app-layout> --}}
@else
@yield('content') {{-- Cuando la vista usa @extends('layouts.app') --}}
@endif
</main>
</div>
</body>
</html>