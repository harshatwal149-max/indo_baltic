@php
    $websiteSettings = \App\Models\WebsiteSetting::first();
@endphp

<aside class="sidebar" id="sidebar">

    <div class="brand">
        @if($websiteSettings && $websiteSettings->logo)
            <img
                src="{{ asset('storage/' . $websiteSettings->logo) }}"
                alt="Indo-Baltic Trade"
                style="
                    width: 42px;
                    height: 42px;
                    object-fit: contain;
                    background: transparent;
                    border: none;
                    padding: 0;
                    display: block;
                "
            >
        @else
            <div class="brand-logo">IB</div>
        @endif

        <div>
            <div class="brand-name">INDO-BALTIC</div>
            <div class="brand-subtitle">TRADE SIA</div>
        </div>
    </div>

    <div class="menu-label">MAIN MENU</div>

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
       title="Dashboard">
        <span class="nav-icon">▦</span>
        <span class="nav-text">Dashboard</span>
    </a>

    <div class="menu-label">WEBSITE MANAGEMENT</div>

    <a href="{{ route('admin.services.index') }}"
       class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}"
       title="Services">
        <span class="nav-icon">◇</span>
        <span class="nav-text">Services</span>
    </a>

    <a href="{{ route('admin.enquiries.index') }}"
       class="{{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}"
       title="Enquiries">
        <span class="nav-icon">✉</span>
        <span class="nav-text">Enquiries</span>
    </a>

    <a href="{{ route('admin.website-settings.index') }}"
       class="{{ request()->routeIs('admin.website-settings.*') ? 'active' : '' }}"
       title="Website Settings">
        <span class="nav-icon">⚙</span>
        <span class="nav-text">Website Settings</span>
    </a>

    <div class="menu-label">ACCOUNT</div>

    <a href="#profile" title="Admin Profile">
        <span class="nav-icon">♙</span>
        <span class="nav-text">Admin Profile</span>
    </a>

    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf

        <button type="submit" class="logout-btn">
            <span class="nav-icon">↪</span>
            <span class="nav-text">Logout</span>
        </button>
    </form>

</aside>
