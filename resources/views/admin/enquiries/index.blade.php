@extends('layouts.admin')

@section('title', 'Manage Enquiries | Indo Baltic Trade')

@section('page-heading', 'Manage Enquiries')

@push('styles')
<style>
    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .page-heading h1 {
        font-size: 26px;
        color: #092c59;
    }

    .subtitle {
        color: #7b8798;
        font-size: 13px;
        margin-top: 7px;
    }

    .count {
        background: #fff;
        padding: 12px 20px;
        border-radius: 8px;
        border: 1px solid #e5eaf1;
        font-size: 14px;
    }

    .count strong {
        color: #092c59;
        font-size: 20px;
        margin-left: 8px;
    }

    .alert {
        background: #e8f7ed;
        color: #237443;
        padding: 13px 16px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .table-card {
        background: #fff;
        border-radius: 10px;
        padding: 22px;
        box-shadow: 0 2px 12px rgba(0,0,0,.04);
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    th {
        text-align: left;
        padding: 14px 12px;
        background: #f5f7fb;
        color: #64748b;
        font-size: 12px;
        text-transform: uppercase;
    }

    td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0f5;
        font-size: 13px;
        vertical-align: middle;
    }

    .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        text-transform: capitalize;
    }

    .status-new {
        background: #fff3d6;
        color: #946200;
    }

    .status-read {
        background: #e5efff;
        color: #2455a0;
    }

    .status-replied {
        background: #e5f7ed;
        color: #237443;
    }

    .status-closed {
        background: #edf0f4;
        color: #596579;
    }

    .view-btn {
        display: inline-block;
        padding: 7px 12px;
        background: #092c59;
        color: #fff;
        border-radius: 5px;
        text-decoration: none;
        font-size: 12px;
    }

    .view-btn:hover {
        background: #174778;
    }

    .empty {
        text-align: center;
        padding: 45px 15px;
        color: #8994a5;
    }

    .empty h3 {
        color: #092c59;
        margin-bottom: 8px;
    }

    .empty p {
        font-size: 13px;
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
        .page-heading h1 {
            font-size: 21px;
        }

        .table-card {
            padding: 16px;
        }

        .count {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

    <div class="page-heading">
        <div>
            <h1>Enquiries</h1>
            <p class="subtitle">Manage and respond to website enquiries</p>
        </div>

        <div class="count">
            Total Enquiries
            <strong>{{ $enquiries->total() }}</strong>
        </div>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-card">

        @if($enquiries->count() > 0)

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($enquiries as $enquiry)
                        <tr>
                            <td>{{ $enquiries->firstItem() + $loop->index }}</td>

                            <td>{{ $enquiry->name }}</td>

                            <td>{{ $enquiry->email }}</td>

                            <td>{{ $enquiry->phone ?: 'N/A' }}</td>

                            <td>{{ $enquiry->subject ?: 'N/A' }}</td>

                            <td>
                                <span class="status status-{{ $enquiry->status }}">
                                    {{ $enquiry->status }}
                                </span>
                            </td>

                            <td>{{ $enquiry->created_at->format('d M Y') }}</td>

                            <td>
                                <a href="{{ route('admin.enquiries.show', $enquiry) }}"
                                   class="view-btn">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $enquiries->links() }}
            </div>

        @else

            <div class="empty">
                <h3>No Enquiries Found</h3>
                <p>Website enquiries will appear here when submitted.</p>
            </div>

        @endif

    </div>

@endsection
