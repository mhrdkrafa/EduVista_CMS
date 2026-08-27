@props([
    'title' => null,
    'description' => 'Platform Portal dan Sistem Manajemen Konten EduVista untuk Institusi Pendidikan Modern.',
    'canonical' => null,
    'image' => null,
    'robots' => 'index, follow',
    'type' => 'website',
])

@php
    $siteName = config('app.name', 'EduVista CMS');
    $pageTitle = $title ? "{$title} — {$siteName}" : "{$siteName} — Platform Portal Pendidikan Modern";
    $currentUrl = $canonical ?? url()->current();
    $ogImage = $image ?? asset('images/default-og.jpg');
@endphp

<!-- Primary Meta Tags -->
<title>{{ $pageTitle }}</title>
<meta name="title" content="{{ $pageTitle }}">
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $currentUrl }}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $currentUrl }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:site_name" content="{{ $siteName }}">

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ $currentUrl }}">
<meta property="twitter:title" content="{{ $pageTitle }}">
<meta property="twitter:description" content="{{ $description }}">
<meta property="twitter:image" content="{{ $ogImage }}">
