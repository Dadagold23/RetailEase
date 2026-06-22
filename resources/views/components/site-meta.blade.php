@props([
    'title' => config('branding.app_name'),
    'description' => config('branding.description'),
    'image' => asset(config('branding.og_image')),
])

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="theme-color" content="{{ config('branding.theme_color') }}">

<link rel="icon" type="image/x-icon" href="{{ asset(config('branding.favicon')) }}">
<link rel="apple-touch-icon" href="{{ asset(config('branding.apple_touch_icon')) }}">

<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('branding.app_name') }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:url" content="{{ url()->current() }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">
