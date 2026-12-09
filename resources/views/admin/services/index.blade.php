@extends('layouts.admin')

@section('title', 'Manage Services | Indo Baltic Trade')

@section('page-heading', 'Manage Services')

@push('styles')
<style>
    .content-card {
        background: #fff;
        padding: 25px;
        border-radius: 11px;
        border: 1px solid #edf0f4;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .025);
    }

    .card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .card-heading h2 {
        font-size: 19px;
        color: #092c59;
    }

    .btn {
        display: inline-block;
        border: 0;
        border-radius: 6px;
        padding: 11px 16px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-primary {
        background: #ffb900;
        color: #092c59;
    }

    .btn-edit {
        background: #e8f1ff;
        color: #1754a1;
        padding: 8px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .btn-delete {
        background: #feecec;
        color: #c62828;
        padding: 8px 12px;
        border: 0;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn:disabled,
    .btn-delete:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .services-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .services-table th,
    .services-table td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid #edf0f4;
        font-size: 14px;
    }

    .services-table th {
        background: #f8fafc;
        color: #526174;
        font-size: 12px;
        text-transform: uppercase;
    }

    .service-thumb {
        width: 55px;
        height: 45px;
        object-fit: cover;
        border-radius: 5px;
    }

    .no-image {
        color: #94a3b8;
        font-size: 12px;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-badge.active {
        background: #e5f7ed;
        color: #16834a;
    }

    .status-badge.inactive {
        background: #feecec;
        color: #c62828;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .action-buttons form {
        margin: 0;
    }

    .empty-state {
        text-align: center;
        padding: 40px 15px;
        color: #64748b;
    }

    .empty-state h3 {
        color: #092c59;
        margin-bottom: 8px;
    }

    .alert {
        padding: 13px 16px;
        margin-bottom: 20px;
        border-radius: 7px;
        background: #e5f7ed;
        color: #16834a;
        font-size: 13px;
    }

    .ajax-error {
        background: #feecec;
        color: #c62828;
    }

    .services-pagination {
        margin-top: 20px;
    }

    .services-pagination nav > div:first-child {
        display: none;
    }

    .services-pagination nav > div:last-child {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .services-pagination a,
    .services-pagination span {
        display: inline-block;
        padding: 7px 11px;
        border: 1px solid #e2e8f0;
        border-radius: 5px;
        text-decoration: none;
        color: #092c59;
        font-size: 13px;
    }

    .ajax-loading {
        opacity: .55;
        pointer-events: none;
    }

    @media (max-width: 550px) {
        .content-card {
            padding: 16px;
        }

        .card-heading {
            align-items: flex-start;
        }

        .card-heading h2 {
            font-size: 17px;
        }

        .btn-primary {
            padding: 10px 12px;
        }
    }
</style>
@endpush

@section('content')

    <section class="content-card" id="services-card">

        <div class="card-heading">
            <h2>All Services</h2>

            <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                + Add New Service
            </a>
        </div>

        <div id="services-alert">
            @if(session('success'))
                <div class="alert">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        {{-- Services listing partial already contains services-content wrapper --}}
        @include('admin.services.partials.list')

    </section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const card = document.getElementById('services-card');

    if (!card) {
        return;
    }

    const alertBox = document.getElementById('services-alert');

    // Display success or error message
    function showMessage(message, type = 'success') {

        alertBox.innerHTML = '';

        const alert = document.createElement('div');

        alert.className = type === 'error'
            ? 'alert ajax-error'
            : 'alert';

        alert.textContent = message;

        alertBox.appendChild(alert);
    }

    // Update listing without reloading the page
    function updateListing(html) {

        const parser = new DOMParser();

        const documentPage = parser.parseFromString(html, 'text/html');

        const newCard = documentPage.querySelector('#services-card');

        if (!newCard) {
            throw new Error('Unable to update services listing.');
        }

        const newContent = newCard.querySelector('#services-content');

        const newAlert = newCard.querySelector('#services-alert');

        const currentContent = card.querySelector('#services-content');

        if (!newContent || !currentContent) {
            throw new Error('Services content not found.');
        }

        currentContent.innerHTML = newContent.innerHTML;

        alertBox.innerHTML = newAlert ? newAlert.innerHTML : '';
    }

    // Fetch and update listing
    async function fetchListing(url) {

        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            },
            credentials: 'same-origin'
        });

        if (!response.ok) {
            throw new Error('Unable to load services.');
        }

        return await response.text();
    }

    // AJAX pagination
    card.addEventListener('click', async function (event) {

        const link = event.target.closest('.services-pagination a');

        if (!link) {
            return;
        }

        event.preventDefault();

        try {

            card.classList.add('ajax-loading');

            const html = await fetchListing(link.href);

            updateListing(html);

            window.history.pushState({}, '', link.href);

        } catch (error) {

            showMessage(error.message, 'error');

        } finally {

            card.classList.remove('ajax-loading');
        }
    });

    // AJAX delete
    card.addEventListener('submit', async function (event) {

        const form = event.target.closest('.ajax-delete-form');

        if (!form) {
            return;
        }

        event.preventDefault();

        if (!confirm('Are you sure you want to delete this service?')) {
            return;
        }

        const button = form.querySelector('button[type="submit"]');

        const originalButtonText = button
            ? button.textContent
            : 'Delete';

        try {

            if (button) {
                button.disabled = true;
                button.textContent = 'Deleting...';
            }

            card.classList.add('ajax-loading');

            // Send delete request and receive JSON
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || 'Unable to delete service.'
                );
            }

            // Refresh current page through AJAX
            let listingUrl = new URL(window.location.href);

            let html = await fetchListing(listingUrl.toString());

            // If current page becomes empty after deletion,
            // load the previous page when available.
            let parser = new DOMParser();

            let parsedPage = parser.parseFromString(html, 'text/html');

            let remainingRows = parsedPage.querySelectorAll(
                '#services-content .services-table tbody tr'
            );

            const currentPage = parseInt(
                listingUrl.searchParams.get('page') || '1',
                10
            );

            if (remainingRows.length === 0 && currentPage > 1) {

                listingUrl.searchParams.set('page', String(currentPage - 1));

                html = await fetchListing(listingUrl.toString());

                window.history.replaceState(
                    {},
                    '',
                    listingUrl.toString()
                );
            }

            updateListing(html);

            showMessage(
                data.message || 'Service deleted successfully.'
            );

        } catch (error) {

            showMessage(error.message, 'error');

            if (button) {
                button.disabled = false;
                button.textContent = originalButtonText;
            }

        } finally {

            card.classList.remove('ajax-loading');
        }
    });

    // Browser back and forward pagination
    window.addEventListener('popstate', async function () {

        try {

            card.classList.add('ajax-loading');

            const html = await fetchListing(window.location.href);

            updateListing(html);

        } catch (error) {

            showMessage(error.message, 'error');

        } finally {

            card.classList.remove('ajax-loading');
        }
    });

});
</script>
@endpush
