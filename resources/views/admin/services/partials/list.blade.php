<div id="services-content">

    @if($services->count() > 0)

        <div class="table-responsive">
            <table class="services-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Service Title</th>
                        <th>Short Description</th>
                        <th>Status</th>
                        <th>Sort Order</th>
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
                                        class="service-thumb"
                                    >
                                @else
                                    <span class="no-image">No Image</span>
                                @endif
                            </td>

                            <td>
                                <strong>{{ $service->title }}</strong>
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($service->short_description, 65) }}
                            </td>

                            <td>
                                @if($service->is_active)
                                    <span class="status-badge active">Active</span>
                                @else
                                    <span class="status-badge inactive">Inactive</span>
                                @endif
                            </td>

                            <td>{{ $service->sort_order }}</td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('admin.services.edit', $service) }}"
                                        class="btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.services.destroy', $service) }}"
                                        method="POST"
                                        class="ajax-delete-form"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-delete"
                                        >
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

        <div class="services-pagination">
            {{ $services->links() }}
        </div>

    @else

        <div class="empty-state">
            <h3>No Services Found</h3>
            <p>Click Add New Service to create your first service.</p>
        </div>

    @endif

</div>
