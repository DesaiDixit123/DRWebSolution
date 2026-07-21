<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Statistic Cards
        $totalClients = \App\Models\Client::count();
        $totalProjects = \App\Models\Project::count();
        
        // Revenue: Sum of all payments
        $totalRevenue = \App\Models\ProjectPayment::sum('amount');
        
        $pendingInquiries = \App\Models\Inquiry::where('status', 'pending')->count();

        // 2. Monthly Earnings (Last 12 Months) for Chart.js
        $monthlyEarnings = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = \Carbon\Carbon::now()->subMonths($i);
            $year = $month->year;
            $monthNum = $month->month;
            
            $amount = \App\Models\ProjectPayment::whereYear('payment_date', $year)
                        ->whereMonth('payment_date', $monthNum)
                        ->sum('amount');
            
            $monthlyEarnings['labels'][] = $month->format('M Y');
            $monthlyEarnings['data'][] = $amount;
        }

        // 3. Recent Messages
        $recentInquiries = \App\Models\Inquiry::latest()->take(5)->get();

        // 4. Recent Activity (Merging Clients, Projects, Payments)
        $recentClients = \App\Models\Client::latest()->take(3)->get()->map(function($item) {
            $item->type = 'Client';
            $item->activity_description = 'New Client Added: ' . $item->name;
            $item->activity_date = $item->created_at;
            return $item;
        });

        $recentProjects = \App\Models\Project::latest()->take(3)->get()->map(function($item) {
            $item->type = 'Project';
            $item->activity_description = 'New Project: ' . $item->name;
            $item->activity_date = $item->created_at;
            return $item;
        });
        
        $recentPayments = \App\Models\ProjectPayment::latest()->take(3)->get()->map(function($item) {
            $item->type = 'Payment';
            $item->activity_description = 'Payment Received: ₹' . number_format($item->amount);
            $item->activity_date = $item->created_at;
            return $item;
        });

        $recentActivity = $recentClients->concat($recentProjects)->concat($recentPayments)->sortByDesc('activity_date')->take(10);

        return view('Admin.dashboard', compact(
            'totalClients', 
            'totalProjects', 
            'totalRevenue', 
            'pendingInquiries', 
            'monthlyEarnings', 
            'recentInquiries', 
            'recentActivity'
        ));
    }
}
