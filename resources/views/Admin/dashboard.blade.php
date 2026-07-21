@extends('Admin.layouts.app')

@section('contentAdmin')
<div class="dashboard-area">
    <div class="container-fluid">
        <!-- Dashboard Header -->
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="dashboard-header-title">
                        <h4 class="mb-0">Dashboard Overview</h4>
                        <p class="mb-0 text-muted">Welcome back! Here's your summary.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistic Cards -->
        <div class="row g-4">
            <!-- Total Clients -->
            <div class="col-sm-6 col-lg-3">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted mb-1">Total Clients</h6>
                                <h3 class="mb-0 fw-bold">{{ $totalClients }}</h3>
                            </div>
                            <div class="icon-shape bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bx bx-user fs-4"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-light text-primary">Clients</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Projects -->
            <div class="col-sm-6 col-lg-3">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted mb-1">Total Projects</h6>
                                <h3 class="mb-0 fw-bold">{{ $totalProjects }}</h3>
                            </div>
                            <div class="icon-shape bg-purple text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #6f42c1;">
                                <i class="bx bx-briefcase fs-4"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-light text-purple" style="color: #6f42c1;">Active & Completed</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="col-sm-6 col-lg-3">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted mb-1">Total Revenue</h6>
                                <h3 class="mb-0 fw-bold text-success">₹{{ number_format($totalRevenue, 2) }}</h3>
                            </div>
                            <div class="icon-shape bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bx bx-rupee fs-4"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-light text-success">Paid Invoices</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Inquiries -->
            <div class="col-sm-6 col-lg-3">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted mb-1">Pending Inquiries</h6>
                                <h3 class="mb-0 fw-bold text-warning">{{ $pendingInquiries }}</h3>
                            </div>
                            <div class="icon-shape bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bx bx-message-square-detail fs-4"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-light text-warning">Needs Attention</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <!-- Monthly Earnings Chart -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Monthly Earnings</h5>
                         <canvas id="earningsChart" style="max-height: 400px;"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Timeline -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Recent Activity</h5>
                        <ul class="list-group list-group-flush">
                            @forelse($recentActivity as $activity)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            @if($activity->type == 'Client')
                                                <i class="bx bx-user-plus text-primary fs-4"></i>
                                            @elseif($activity->type == 'Project')
                                                <i class="bx bx-briefcase-alt text-purple fs-4" style="color: #6f42c1;"></i>
                                            @elseif($activity->type == 'Payment')
                                                <i class="bx bx-rupee text-success fs-4"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="mb-0 fw-semibold">{{ $activity->activity_description }}</p>
                                            <small class="text-muted">{{ $activity->activity_date->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="list-group-item text-center text-muted">No recent activity.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Inquiries Table -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Recent Inquiries</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Subject</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentInquiries as $inquiry)
                                        <tr>
                                            <td>{{ $inquiry->name }}</td>
                                            <td>{{ $inquiry->email }}</td>
                                            <td>{{Str::limit($inquiry->subject, 30)}}</td>
                                            <td>{{ $inquiry->created_at->format('d M Y') }}</td>
                                            <td>
                                                @if($inquiry->status == 'pending')
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @else
                                                    <span class="badge bg-success">Processed</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary">View</button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No recent inquiries found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var ctx = document.getElementById('earningsChart').getContext('2d');
        var earningsChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($monthlyEarnings['labels']) !!},
                datasets: [{
                    label: 'Revenue',
                    data: {!! json_encode($monthlyEarnings['data']) !!},
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f0f0f0'
                        },
                        ticks: {
                            callback: function(value, index, values) {
                                return '₹' + value;
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += '₹' + context.parsed.y;
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
