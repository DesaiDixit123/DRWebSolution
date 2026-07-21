@extends('Admin.layouts.app')

@section('contentAdmin')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Notifications</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title">All Notifications</h4>
                    @if(auth()->guard('admin')->user()->unreadNotifications->count() > 0)
                        <a href="{{ route('notifications.markAllRead') }}" class="btn btn-primary btn-sm">Mark All as Read</a>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table table-nowrap table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Type</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($notifications as $notification)
                                <tr class="{{ $notification->read_at ? '' : 'bg-light' }}">
                                    <td>
                                        @if($notification->data['type'] == 'success')
                                            <span class="badge bg-success">Success</span>
                                        @elseif($notification->data['type'] == 'info')
                                            <span class="badge bg-info">Info</span>
                                        @elseif($notification->data['type'] == 'warning')
                                            <span class="badge bg-warning">Warning</span>
                                        @elseif($notification->data['type'] == 'danger')
                                            <span class="badge bg-danger">Danger</span>
                                        @else
                                            <span class="badge bg-secondary">Notification</span>
                                        @endif
                                    </td>
                                    <td>
                                        <h6 class="mb-1">{{ $notification->data['title'] ?? 'Notification' }}</h6>
                                        <p class="mb-0 text-muted font-size-13">{{ $notification->data['message'] ?? '' }}</p>
                                    </td>
                                    <td>{{ $notification->created_at->diffForHumans() }}</td>
                                    <td>
                                        @if($notification->read_at)
                                            <span class="badge bg-soft-secondary text-secondary">Read</span>
                                        @else
                                            <span class="badge bg-soft-primary text-primary">Unread</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            @if(!$notification->read_at)
                                                <a href="{{ route('notifications.read', $notification->id) }}" class="btn btn-sm btn-outline-primary" title="Mark as Read"><i class="fas fa-check"></i></a>
                                            @endif
                                            @if(isset($notification->data['url']))
                                                 <a href="{{ $notification->data['url'] }}" class="btn btn-sm btn-outline-info" title="View"><i class="fas fa-eye"></i></a>
                                            @endif
                                            <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" onsubmit="return confirm('Delete notification?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">No notifications found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $notifications->links('pagination::bootstrap-4') }}
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
