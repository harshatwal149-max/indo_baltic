
@extends('layouts.admin')

@section('title', 'Admin Dashboard | Indo Baltic Trade')

@section('page-heading', 'Admin Dashboard')

@push('styles')
<style>
    .welcome {
        margin-bottom: 28px;
    }

    .welcome h1 {
        font-size: 26px;
        color: #092c59;
        margin-bottom: 9px;
    }

    .welcome p {
        font-size: 13px;
        color: #78869a;
    }

    .section-title {
        font-size: 16px;
        font-weight: 800;
        color: #092c59;
        margin-bottom: 17px;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .card {
        background: #fff;
        padding: 23px;
        border-radius: 11px;
        border: 1px solid #edf0f4;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .025);
    }

    .card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 19px;
    }

    .card h3 {
        font-size: 13px;
        color: #7c8999;
    }

    .card-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: #edf3fa;
        color: #092c59;
        font-size: 20px;
    }

    .card h2 {
        font-size: 29px;
        color: #092c59;
    }

    .status {
        color: #16834e !important;
        font-size: 22px !important;
    }

    .quick-section {
        margin-top: 30px;
    }

    .quick-card {
        background: #fff;
        border: 1px solid #edf0f4;
        padding: 23px;
        border-radius: 11px;
    }

    .quick-card p {
        font-size: 13px;
        color: #78869a;
        line-height: 1.7;
    }

    @media (max-width: 850px) {
        .cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 550px) {
        .welcome h1 {
            font-size: 22px;
        }

        .cards {
            grid-template-columns: 1fr;
            gap: 13px;
        }
    }
</style>
@endpush

@section('content')

    <div class="welcome">
        <h1>Welcome, {{ auth()->user()->name }}!</h1>
        <p>Manage your Indo Baltic Trade website from one place.</p>
    </div>

    <h3 class="section-title">Dashboard Overview</h3>

    <div class="cards">

        <div class="card">
            <div class="card-top">
                <h3>Total Services</h3>
                <div class="card-icon">◇</div>
            </div>
            <h2>{{ $totalServices }}</h2>
        </div>

        <div class="card">
            <div class="card-top">
                <h3>Total Enquiries</h3>
                <div class="card-icon">✉</div>
            </div>
            <h2>{{ $totalEnquiries }}</h2>
        </div>

        <div class="card">
            <div class="card-top">
                <h3>Website Status</h3>
                <div class="card-icon">✓</div>
            </div>
            <h2 class="status">Active</h2>
        </div>

    </div>

    <div class="quick-section">
        <h3 class="section-title">Welcome to Indo Baltic Trade Admin</h3>

        <div class="quick-card">
            <p>
                From this dashboard, you will be able to manage your
                website services, enquiries, branding, logo, favicon,
                contact details and other website settings.
            </p>
        </div>
    </div>

@endsection
