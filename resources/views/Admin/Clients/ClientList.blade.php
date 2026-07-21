@extends('Admin.layouts.app')

@section('contentAdmin')
    <style>
        .page-header { background: #fff; padding: 20px 24px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.02); margin-bottom: 24px; }
        .stats-card { background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #eef2f6; display: flex; align-items: center; gap: 16px; transition: transform 0.2s; }
        .stats-card:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .stats-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        
        .custom-table-container { background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); overflow: hidden; }
        .custom-table thead th { background: #f8fafc; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; padding: 16px; border-bottom: 1px solid #e2e8f0; }
        .custom-table tbody td { padding: 16px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 14px; }
        .custom-table tbody tr:last-child td { border-bottom: none; }
        .custom-table tbody tr:hover { background: #f8fafc; }
        
        .client-avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; background: #e2e8f0; display: flex; align-items: center; justify-content: center; font-weight: 600; color: #64748b; font-size: 16px; }
        .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .status-active { background: #dcfce7; color: #166534; }
        .status-inactive { background: #fee2e2; color: #991b1b; }
        
        .btn-action { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; transition: all 0.2s; border: none; }
        .btn-view { background: #e0f2fe; color: #0369a1; } .btn-view:hover { background: #bae6fd; color: #0284c7; }
        .btn-edit { background: #f3e8ff; color: #7e22ce; } .btn-edit:hover { background: #e9d5ff; color: #9333ea; }
        .btn-delete { background: #fee2e2; color: #ef4444; } .btn-delete:hover { background: #fecaca; color: #dc2626; }

        .search-box { position: relative; }
        .search-box input { padding-left: 40px; border-radius: 10px; border: 1px solid #e2e8f0; height: 42px; width: 300px; }
        .search-box i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        .add-btn { background: #4f46e5; color: #fff; padding: 10px 20px; border-radius: 10px; font-weight: 500; border: none; transition: 0.2s; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
        .add-btn:hover { background: #4338ca; color: #fff; transform: translateY(-1px); }
    </style>

    <div class="container-fluid py-4">
        
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Clients Management</h4>
                <p class="text-muted mb-0">Manage your client base, projects and payments.</p>
            </div>
            <a href="{{ route('clients.create') }}" class="add-btn">
                <i class="bx bx-plus"></i> Add New Client
            </a>
        </div>

        <!-- Filter & Search -->
        <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <form action="{{ route('clients.index') }}" method="GET" class="d-flex gap-3 flex-wrap">
                <div class="search-box">
                    <i class="bx bx-search"></i>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search clients...">
                </div>
                <select name="status" class="form-select" style="width: 150px; border-radius: 10px; height: 42px;" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                </select>
            </form>
            <div class="text-muted small">
                Showing <strong>{{ $clients->firstItem() ?? 0 }}</strong> - <strong>{{ $clients->lastItem() ?? 0 }}</strong> of <strong>{{ $clients->total() }}</strong> clients
            </div>
        </div>

        <!-- Clients Table -->
        <div class="custom-table-container">
            <div class="table-responsive">
                <table class="table custom-table mb-0 w-100">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Company</th>
                            <th>Contact Info</th>
                            <th>Projects</th>
                            <th>Revenue</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clients as $client)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($client->client_photo)
                                            <img src="{{ asset($client->client_photo) }}" class="client-avatar" alt="">
                                        @else
                                            <div class="client-avatar">{{ strtoupper(substr($client->name, 0, 1)) }}</div>
                                        @endif
                                        <div>
                                            <div class="fw-bold text-dark">{{ $client->name }}</div>
                                            <div class="small text-muted">Since {{ $client->created_at->format('M Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($client->company_name)
                                        <div class="fw-medium">{{ $client->company_name }}</div>
                                    @else
                                        <span class="text-muted small">--</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <div class="d-flex align-items-center gap-2 small text-muted">
                                            <i class="bx bx-envelope"></i> {{ $client->email }}
                                        </div>
                                        <div class="d-flex align-items-center gap-2 small text-muted">
                                            <i class="bx bx-phone"></i> {{ $client->phone }}
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $client->projects_count ?? 0 }} Projects</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-success">
                                        @php
                                            $revenue = $client->projects->sum(function($p){ return $p->payments->sum('amount'); });
                                        @endphp
                                        ₹{{ number_format($revenue, 2) }}
                                    </div>
                                </td>
                                <td>
                                    @if($client->status == 1)
                                        <span class="status-badge status-active">Active</span>
                                    @else
                                        <span class="status-badge status-inactive">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('clients.show', $client->id) }}" class="btn-action btn-view" title="View Profile">
                                            <i class="bx bx-show"></i>
                                        </a>
                                        <a href="{{ route('clients.edit', $client->id) }}" class="btn-action btn-edit" title="Edit Client">
                                            <i class="bx bx-edit"></i>
                                        </a>
                                        <form action="{{ route('clients.destroy', $client->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete {{ $client->name }}?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" title="Delete Client">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted mb-2"><i class="bx bx-search fs-1"></i></div>
                                    <p class="h6 text-muted">No clients found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($clients->hasPages())
                <div class="p-4 border-top">
                    {{ $clients->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection