@php
    $websiteSettings = \App\Models\WebsiteSetting::first();
@endphp

<style>
    .website-menu {
        margin-bottom: 7px;
    }

    .website-menu summary {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 13px 14px;
        color: #dce6f2;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        list-style: none;
        transition: .2s;
    }

    .website-menu summary::-webkit-details-marker {
        display: none;
    }

    .website-menu summary:hover,
    .website-menu[open] summary {
        background: #174778;
        color: #fff;
    }

    .website-menu .dropdown-arrow {
        margin-left: auto;
        font-size: 11px;
        transition: transform .2s;
    }

    .website-menu[open] .dropdown-arrow {
        transform: rotate(180deg);
    }

    .website-submenu {
        padding: 5px 0 2px 22px;
    }

    .website-submenu a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 12px;
        margin-bottom: 5px;
        color: #c5d4e7;
        text-decoration: none;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .website-submenu a:hover,
    .website-submenu a.active {
        background: #174778;
        color: #fff;
    }

    .website-submenu a.active {
        border-left: 3px solid #ffb900;
    }

    .sidebar.collapsed .website-menu summary {
        justify-content: center;
        padding: 14px 5px;
    }

    .sidebar.collapsed .website-menu .nav-text,
    .sidebar.collapsed .website-menu .dropdown-arrow,
    .sidebar.collapsed .website-submenu {
        display: none;
    }

    @media (max-width: 850px) {
        .sidebar.collapsed .website-menu summary {
            justify-content: flex-start;
            padding: 13px 14px;
        }

        .sidebar.collapsed .website-menu .nav-text,
        .sidebar.collapsed .website-menu .dropdown-arrow {
            display: inline;
        }

        .sidebar.collapsed .website-submenu {
            display: block;
        }
    }
</style>

<aside class="sidebar" id="sidebar">

    {{-- Admin Branding --}}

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


    {{-- Main Menu --}}

    <div class="menu-label">MAIN MENU</div>

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
       title="Dashboard">

        <span class="nav-icon">▦</span>
        <span class="nav-text">Dashboard</span>

    </a>


    {{-- Website Management --}}

    <div class="menu-label">WEBSITE MANAGEMENT</div>


    {{-- Homepage Hero Banner --}}

    <a href="{{ route('admin.hero-banner.index') }}"
       class="{{ request()->routeIs('admin.hero-banner.*') ? 'active' : '' }}"
       title="Hero Banner">

        <span class="nav-icon">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                width="19"
                height="19"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
                style="vertical-align: middle;"
            >
                <rect x="3" y="3" width="18" height="18" rx="2"/>
                <circle cx="8.5" cy="8.5" r="1.5"/>
                <path d="m21 15-5-5L5 21"/>
            </svg>
        </span>

        <span class="nav-text">Hero Banner</span>

    </a>


    {{-- About Us --}}

    <a href="{{ route('admin.about.edit') }}"
       class="{{ request()->routeIs('admin.about.*') ? 'active' : '' }}"
       title="About Us">

        <span class="nav-icon">▣</span>
        <span class="nav-text">About Us</span>

    </a>


    {{-- Our Services --}}

    <a href="{{ route('admin.services.index') }}"
       class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}"
       title="Our Services">

        <span class="nav-icon">◇</span>
        <span class="nav-text">Our Services</span>

    </a>


    {{-- Enquiries --}}

    <a href="{{ route('admin.enquiries.index') }}"
       class="{{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}"
       title="Enquiries">

        <span class="nav-icon">✉</span>
        <span class="nav-text">Enquiries</span>

    </a>


    {{-- Website Management Dropdown --}}

    <details class="website-menu"
        {{ request()->routeIs(
            'admin.website-settings.*',
            'admin.footer-settings.*',
            'admin.contact-settings.*'
        ) ? 'open' : '' }}>

        <summary title="Website Management">

            <span class="nav-icon">⚙</span>
            <span class="nav-text">Website Management</span>
            <span class="dropdown-arrow">▼</span>

        </summary>

        <div class="website-submenu">


            {{-- Website Settings --}}

            <a href="{{ route('admin.website-settings.index') }}"
               class="{{ request()->routeIs('admin.website-settings.*') ? 'active' : '' }}">

                <span>◇</span>
                <span class="nav-text">Website Settings</span>

            </a>


            {{-- Footer Settings --}}

            <a href="{{ route('admin.footer-settings.index') }}"
               class="{{ request()->routeIs('admin.footer-settings.*') ? 'active' : '' }}">

                <span>▤</span>
                <span class="nav-text">Footer Settings</span>

            </a>

        </div>

    </details>


    {{-- Account Menu --}}

    <div class="menu-label">ACCOUNT</div>

    <a href="#profile" title="Admin Profile">

        <span class="nav-icon">♙</span>
        <span class="nav-text">Admin Profile</span>

    </a>


    {{-- Admin Logout --}}

    <form method="POST" action="{{ route('admin.logout') }}">

        @csrf

        <button type="submit" class="logout-btn">

            <span class="nav-icon">↪</span>
            <span class="nav-text">Logout</span>

        </button>

    </form>

</aside>
