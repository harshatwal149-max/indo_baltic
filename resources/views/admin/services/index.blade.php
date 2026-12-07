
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
    }

    .btn-delete {
        background: #feecec;
        color: #c62828;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    th, td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid #edf0f4;
        font-size: 14px;
    }

    th {
        background: #f8fafc;
        color: #526174;
        font-size: 12px;
        text-transform: uppercase;
    }

    .service-image {
        width: 55px;
        height: 45px;
        object-fit: cover;
        border-radius: 5px;
    }

    .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-active {
        background: #e5f7ed;
        color: #16834a;
    }

    .status-inactive {
        background: #feecec;
        color: #c62828;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .actions form {
        margin: 0;
    }

    .empty-state {
        text-align: center;
        padding: 40px 15px;
        color: #64748b;
    }

    .alert {
        padding: 13px 16px;
        margin-bottom: 20px;
        border-radius: 7px;
        background: #e5f7ed;
        color: #16834a;
    }

    .pagination {
        margin-top: 20px;
    }

    .pagination nav > div:first-child {
        display: none;
    }

    .pagination nav > div:last-child {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .pagination a,
    .pagination span {
        display: inline-block;
        padding: 7px 11px;
        border: 1px solid #e2e8f0;
        border-radius: 5px;
        text-decoration: none;
        color: #092c59;
        font-size: 13px;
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

    <section class="content-card">

        <div class="card-heading">
            <h2>All Services</h2>

            <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                + Add New Service
            </a>
        </div>

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @if($services->count())

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th>Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($services as $service)
                            <tr>
                                <td>
                                    @if($service->image)
                                        <img
                                            src="{{ asset('storage/' . $service->image) }}"
                                            alt="{{ $service->title }}"
                                            class="service-image"
                                        >
                                    @else
                                        <span style="color:#94a3b8;">No Image</span>
                                    @endif
                                </td>

                                <td>
                                    <strong>{{ $service->title }}</strong>
                                </td>

                                <td>{{ $service->slug }}</td>

                                <td>
                                    @if($service->is_active)
                                        <span class="status status-active">Active</span>
                                    @else
                                        <span class="status status-inactive">Inactive</span>
                                    @endif
                                </td>

                                <td>{{ $service->sort_order }}</td>

                                <td>
                                    <div class="actions">
                                        <a
                                            href="{{ route('admin.services.edit', $service) }}"
                                            class="btn btn-edit"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.services.destroy', $service) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this service?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-delete">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $services->links() }}
            </div>

        @else

            <div class="empty-state">
                <h3>No Services Found</h3>
                <p style="margin-top:8px;">Start by adding your first service.</p>
            </div>

        @endif

    </section>

@endsection
