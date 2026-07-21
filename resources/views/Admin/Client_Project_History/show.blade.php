@extends('Admin.layouts.app')
@section('contentAdmin')

    <div class="container-fluid py-5" style="background:#eef2f7; min-height:100vh; font-family: 'Segoe UI', sans-serif;">

        <!-- PAGE HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark" style="font-size:24px;">
                {{ $project->project_name }}
                <span class="text-muted" style="font-size:16px;">– Project Details</span>
            </h2>
            <a href="{{ route('project-history.index') }}" class="btn btn-outline-primary btn-sm"
                style="border-radius:8px; padding:6px 14px; font-weight:600;">← Back to Projects</a>
        </div>

        <!-- NAVIGATION TABS -->
        <ul class="nav nav-pills shadow-sm p-2 bg-white rounded" style="gap:12px; border-radius:12px;">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#overview"
                    style="border-radius:8px; font-weight:600;">
                    <i class="bi bi-info-circle"></i> Overview
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#payments" style="border-radius:8px; font-weight:600;">
                    <i class="bi bi-currency-rupee"></i> Payments
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#updates" style="border-radius:8px; font-weight:600;">
                    <i class="bi bi-clipboard-check"></i> Updates
                </a>
            </li>
        </ul>

        <div class="tab-content mt-4">

            <!-- OVERVIEW TAB -->
            <div class="tab-pane fade show active" id="overview">
                <div class="card border-0 shadow-sm p-4" style="border-radius:14px; background:#fff;">
                    <h5 class="mb-3 text-secondary" style="font-weight:600;">Project Overview</h5>
                    <dl class="row mb-0">
                        <dt class="col-sm-3 fw-bold text-dark">Client Name:</dt>
                        <dd class="col-sm-9">{{ $project->client->name }}</dd>

                        <dt class="col-sm-3 fw-bold text-dark">Budget:</dt>
                        <dd class="col-sm-9">₹{{ number_format($project->budget, 2) }}</dd>

                        <dt class="col-sm-3 fw-bold text-dark">Pending Amount:</dt>
                        <dd class="col-sm-9 text-danger">₹{{ number_format($pendingAmount, 2) }}</dd>
                    </dl>
                </div>
            </div>

            <!-- PAYMENTS TAB -->
            <!-- PAYMENTS TAB -->
            <div class="tab-pane fade" id="payments">
                <div class="card"
                    style="background:#ffffff; border:1px solid #e3e6ef; border-radius:10px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 style="color:#555; font-weight:600;">Manage Payments</h5>
                        <div style="font-weight:600; color:#28a745;">
                            Total Paid: ₹{{ number_format($project->payments->sum('amount'), 2) }}
                        </div>
                    </div>

                    <form method="POST" action="{{ route('project-payments.store', $project->id) }}"
                        style="display:flex; gap:10px; margin-bottom:15px;">
                        @csrf
                        <input type="date" name="payment_date"
                            style="flex:1; padding:8px; border:1px solid #dcdfe6; border-radius:6px;">
                        <input type="number" name="amount" step="0.01" placeholder="Amount"
                            style="flex:1; padding:8px; border:1px solid #dcdfe6; border-radius:6px;">
                        <button type="submit"
                            style="background:#28a745; color:#fff; border:none; padding:8px 15px; border-radius:6px; font-weight:600;">+
                            Add Payment</button>
                    </form>

                    <div style="overflow-x:auto;">
                        <table style="width:100%; border-collapse:collapse; background:#fff; font-size:14px;">
                            <thead>
                                <tr
                                    style="background:#f8f9fc; color:#333; text-align:left; border-bottom:1px solid #e3e6ef;">
                                    <th style="padding:10px; font-weight:600;">Date</th>
                                    <th style="padding:10px; font-weight:600;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($project->payments as $p)
                                    <tr style="border-bottom:1px solid #f0f0f0;">
                                        <td style="padding:10px;">{{ \Carbon\Carbon::parse($p->payment_date)->format('d-m-Y') }}
                                        </td>
                                        <td style="padding:10px; color:#444;">₹{{ number_format($p->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" style="padding:10px; text-align:center; color:#999;">No payments
                                            recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


            <!-- UPDATES TAB -->
            <div class="tab-pane fade" id="updates">
                <div class="card"
                    style="background:#ffffff; border:1px solid #e3e6ef; border-radius:10px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                    <h5 style="color:#555; font-weight:600; margin-bottom:15px;">Project Progress Updates</h5>

                    <form action="{{ route('project-updates.store', $project->id) }}" method="POST"
                        style="display:flex; gap:10px; margin-bottom:15px;">
                        @csrf
                        <select name="status" style="flex:1; padding:8px; border:1px solid #dcdfe6; border-radius:6px;">
                            <option value="">Select Status</option>
                            <option value="Pending">Pending</option>
                            <option value="Ongoing">Ongoing</option>
                            <option value="Completed">Completed</option>
                            <option value="On Hold">On Hold</option>
                        </select>
                        <input type="number" name="progress_percent" max="100" min="0" placeholder="Progress %"
                            style="flex:1; padding:8px; border:1px solid #dcdfe6; border-radius:6px;">
                        <input type="text" name="note" placeholder="Note"
                            style="flex:1; padding:8px; border:1px solid #dcdfe6; border-radius:6px;">
                        <button type="submit"
                            style="background:#5b47f6; color:#fff; border:none; padding:8px 15px; border-radius:6px; font-weight:600;">+
                            Add Update</button>
                    </form>

                    <div style="overflow-x:auto;">
                        <table style="width:100%; border-collapse:collapse; background:#fff; font-size:14px;">
                            <thead>
                                <tr
                                    style="background:#f8f9fc; color:#333; text-align:left; border-bottom:1px solid #e3e6ef;">
                                    <th style="padding:10px; font-weight:600;">Date</th>
                                    <th style="padding:10px; font-weight:600;">Progress</th>
                                    <th style="padding:10px; font-weight:600;">Status</th>
                                    <th style="padding:10px; font-weight:600;">Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($project->updates as $u)
                                    <tr style="border-bottom:1px solid #f0f0f0;">
                                        <td style="padding:10px;">{{ $u->created_at->format('d-m-Y') }}</td>
                                        <td style="padding:10px;">
                                            <div
                                                style="background:#f1f3f9; border-radius:10px; overflow:hidden; height:18px; width:100%;">
                                                <div
                                                    style="width: {{ $u->progress_percent }}%; background:#4caf50; color:#fff; text-align:center; font-size:12px; height:100%; line-height:18px;">
                                                    {{ $u->progress_percent }}%
                                                </div>
                                            </div>
                                        </td>
                                        <td style="padding:10px;">
                                            @php
                                                $statusColors = [
                                                    'Pending' => '#ffc107',
                                                    'Ongoing' => '#17a2b8',
                                                    'Completed' => '#28a745',
                                                    'On Hold' => '#6c757d'
                                                ];
                                            @endphp
                                            <span
                                                style="background:{{ $statusColors[$u->status] ?? '#6c757d' }}; color:#fff; padding:4px 8px; border-radius:4px; font-size:12px;">
                                                {{ $u->status }}
                                            </span>
                                        </td>
                                        <td style="padding:10px;">{{ $u->note }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="padding:10px; text-align:center; color:#999;">No updates added
                                            yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

@endsection