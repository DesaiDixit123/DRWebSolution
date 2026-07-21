<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\ClientProjectHistoryController;
use App\Models\ClientProjectHistory;

class ProjectPaymentController extends Controller
{
  // ProjectPaymentController.php
public function store(Request $request, ClientProjectHistory $project)
{
    $request->validate([
        'payment_date' => 'required|date',
        'amount'       => ['required','numeric','min:1',
            function($attr,$value,$fail) use ($project){
                $received = (float) $project->payments()->sum('amount');
                $budget   = (float) ($project->budget ?? 0);
                if ($received + $value > $budget) {
                    $fail('Amount exceeds remaining budget.');
                }
            }
        ],
        'mode'      => 'nullable|in:Cash,UPI,Bank,Card,Other',
        'reference' => 'nullable|string|max:255',
        'note'      => 'nullable|string',
    ]);

    $project->payments()->create($request->only('payment_date','amount','mode','reference','note'));

    // (optional) cache column update if you still use amount_received column
    $project->update([
        'amount_received' => $project->payments()->sum('amount'),
    ]);

    return back()->with('success','Payment added.');
}

}
