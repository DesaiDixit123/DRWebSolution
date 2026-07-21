<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Client;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inquiry::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('subject', 'like', '%' . $request->search . '%');
        }

        $enquiries = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('Admin.Pages.Enquiries.index', compact('enquiries'));
    }

    public function show($id)
    {
        $enquiry = Inquiry::findOrFail($id);
        // Mark as reviewed if pending
        if ($enquiry->status == 'pending') {
            $enquiry->status = 'reviewed';
            $enquiry->save();
        }
        
        // Check if client exists
        $existingClient = Client::where('email', $enquiry->email)->first();

        return view('Admin.Pages.Enquiries.show', compact('enquiry', 'existingClient'));
    }

    public function update(Request $request, $id)
    {
        $enquiry = Inquiry::findOrFail($id);
        $enquiry->status = $request->status;
        $enquiry->save();

        return redirect()->back()->with('success', 'Status updated successfully.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact_mail' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255', // LinkedIn URL from form
            'message' => 'required|string',
        ]);

        $inquiry = new Inquiry();
        $inquiry->name = $request->name;
        $inquiry->email = $request->contact_mail;
        $inquiry->subject = 'Hiring Application';
        
        $msg = '';
        if ($request->filled('phone')) {
            $msg .= "LinkedIn / Portfolio: " . $request->phone . "\n\n";
        }
        $msg .= "Cover Note:\n" . $request->message;
        $inquiry->message = $msg;
        $inquiry->status = 'pending';
        $inquiry->save();

        return redirect()->back()->with('success', 'Your application has been submitted successfully.');
    }

    public function destroy($id)
    {
        $enquiry = Inquiry::findOrFail($id);
        $enquiry->delete();

        return redirect()->route('enquiries.index')->with('success', 'Enquiry deleted successfully.');
    }
}
