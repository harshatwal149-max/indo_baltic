@php
    $websiteSettings = \App\Models\WebsiteSetting::first();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Indo-Baltic Trade | Connecting Europe & Asia</title>

    @if($websiteSettings && $websiteSettings->favicon)
        <link
            rel="icon"
            type="image/png"
            href="{{ asset('storage/' . $websiteSettings->favicon) }}?v={{ $websiteSettings->updated_at->timestamp }}"
        >
        <link
            rel="shortcut icon"
            href="{{ asset('storage/' . $websiteSettings->favicon) }}?v={{ $websiteSettings->updated_at->timestamp }}"
        >
        <link
            rel="apple-touch-icon"
            href="{{ asset('storage/' . $websiteSettings->favicon) }}?v={{ $websiteSettings->updated_at->timestamp }}"
        >
    @endif

    @vite('src/main.js')
</head>
<body>
    <div id="app"></div>
</body>
</html>
