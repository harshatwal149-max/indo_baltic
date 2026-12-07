@extends('layouts.admin')

@section('title', 'Enquiry Details | Indo Baltic Trade')

@section('page-heading', 'Enquiry Details')

@push('styles')
<style>
    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .page-heading h1 {
        font-size: 25px;
        color: #092c59;
        margin-bottom: 7px;
    }

    .page-heading p {
        font-size: 13px;
        color: #78869a;
    }

    .back-btn {
        display: inline-block;
        padding: 11px 17px;
        background: #edf1f6;
        color: #092c59;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    .details-card {
        max-width: 950px;
        background: #fff;
        padding: 28px;
        border: 1px solid #edf0f4;
        border-radius: 11px;
        box-shadow: 0 3px 12px rgba(0,0,0,.025);
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .detail-item {
        padding-bottom: 17px;
        border-bottom: 1px solid #edf0f4;
    }

    .detail-label {
        display: block;
        color: #8490a0;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .detail-value {
        color: #243247;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .message-section {
        margin-top: 25px;
    }

    .message-section h3,
    .status-section h3 {
        color: #092c59;
        font-size: 16px;
        margin-bottom: 13px;
    }

    .message-box {
        background: #f5f7fb;
        padding: 18px;
        border-radius: 8px;
        color: #34445a;
        font-size: 14px;
        line-height: 1.8;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .status-section {
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid #edf0f4;
    }

    .status-form {
        display: flex;
        align-items: flex-end;
        gap: 13px;
        flex-wrap: wrap;
    }

    .status-form .form-group {
        flex: 1;
        min-width: 200px;
    }

    .status-form label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #34445a;
        margin-bottom: 8px;
    }

    .status-form select {
        width: 100%;
        padding: 12px;
        border: 1px solid #dce3ec;
        border-radius: 7px;
        background: #fff;
        color: #243247;
        font-size: 13px;
    }

    .update-btn,
    .delete-btn {
        padding: 12px 19px;
        border: none;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .update-btn {
        background: #ffb900;
        color: #092c59;
    }

    .delete-section {
        margin-top: 25px;
        padding-top: 22px;
        border-top: 1px solid #edf0f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .delete-section p {
        color: #78869a;
        font-size: 12px;
    }

    .delete-btn {
        background: #dc3545;
        color: #fff;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
        background: #fee2e2;
        color: #991b1b;
        font-size: 13px;
    }

    .alert.success {
        background: #dcfce7;
        color: #166534;
    }

    @media(max-width: 550px) {
        .details-card {
            padding: 18px;
        }

        .details-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .delete-section {
            align-items: flex-start;
            flex-direction: column;
        }

        .status-form {
            align-items: stretch;
            flex-direction: column;
        }

        .status-form .form-group {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

    <div class="page-heading">
        <div>
            <h1>Enquiry Details</h1>
            <p>View customer information and manage this enquiry.</p>
        </div>

        <a href="{{ route('admin.enquiries.index') }}" class="back-btn">
            ← Back to Enquiries
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert">
            Please correct the errors below.
        </div>
    @endif

    <div class="details-card">

        <div class="details-grid">

            <div class="detail-item">
                <span class="detail-label">Customer Name</span>
                <div class="detail-value">{{ $enquiry->name }}</div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Email Address</span>
                <div class="detail-value">{{ $enquiry->email }}</div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Phone Number</span>
                <div class="detail-value">{{ $enquiry->phone ?: 'N/A' }}</div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Subject</span>
                <div class="detail-value">{{ $enquiry->subject ?: 'N/A' }}</div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Received Date</span>
                <div class="detail-value">
                    {{ $enquiry->created_at->format('d M Y, h:i A') }}
                </div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Current Status</span>
                <div class="detail-value">
                    {{ ucfirst($enquiry->status) }}
                </div>
            </div>

        </div>

        <div class="message-section">
            <h3>Customer Message</h3>

            <div class="message-box">{{ $enquiry->message }}</div>
        </div>

        <div class="status-section">
            <h3>Update Enquiry Status</h3>

            <form
                action="{{ route('admin.enquiries.update', $enquiry) }}"
                method="POST"
                class="status-form"
            >
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="status">Select Status</label>

                    <select name="status" id="status" required>
                        <option value="new" {{ old('status', $enquiry->status) === 'new' ? 'selected' : '' }}>
                            New
                        </option>

                        <option value="read" {{ old('status', $enquiry->status) === 'read' ? 'selected' : '' }}>
                            Read
                        </option>

                        <option value="replied" {{ old('status', $enquiry->status) === 'replied' ? 'selected' : '' }}>
                            Replied
                        </option>

                        <option value="closed" {{ old('status', $enquiry->status) === 'closed' ? 'selected' : '' }}>
                            Closed
                        </option>
                    </select>

                    @error('status')
                        <span style="display:block;color:#dc3545;font-size:12px;margin-top:6px;">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <button type="submit" class="update-btn">
                    Update Status
                </button>
            </form>
        </div>

        <div class="delete-section">
            <div>
                <strong style="color:#dc3545;font-size:14px;">Delete Enquiry</strong>
                <p>Deleting this enquiry cannot be undone.</p>
            </div>

            <form
                action="{{ route('admin.enquiries.destroy', $enquiry) }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this enquiry?');"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="delete-btn">
                    Delete Enquiry
                </button>
            </form>
        </div>

    </div>

@endsection
