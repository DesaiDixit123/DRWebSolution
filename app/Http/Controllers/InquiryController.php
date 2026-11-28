<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Client;
use App\Mail\InquiryNotificationMail;
use App\Mail\InquiryAutoReplyMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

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
            'phone' => 'nullable|string|max:255', // Phone or LinkedIn URL from form
            'message' => 'required|string',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $inquiry = new Inquiry();
        $inquiry->name = $request->name;
        $inquiry->email = $request->contact_mail;
        $inquiry->subject = $request->input('subject', $request->input('service_needed', 'Project Inquiry'));

        $msg = '';
        if ($request->filled('company')) {
            $msg .= "Company: " . $request->company . "\n";
        }
        if ($request->filled('phone')) {
            $msg .= "Phone / Link: " . $request->phone . "\n";
        }
        if ($request->filled('service_needed')) {
            $msg .= "Role / Service: " . $request->service_needed . "\n";
        }
        $resumeAbsolutePath = null;
        $resumeOriginalName = null;
        $resumePublicUrl = null;

        if ($request->hasFile('resume')) {
            $resumeFile = $request->file('resume');
            $resumeOriginalName = $resumeFile->getClientOriginalName();
            $resumeName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $resumeOriginalName);
            $dest = public_path('storage/resumes');
            if (!file_exists($dest)) {
                mkdir($dest, 0777, true);
            }
            $resumeFile->move($dest, $resumeName);
            $resumeAbsolutePath = $dest . DIRECTORY_SEPARATOR . $resumeName;
            $resumePublicUrl = asset('storage/resumes/' . $resumeName);
            $msg .= "Resume: " . $resumePublicUrl . "\n";
        }
        if ($msg !== '') {
            $msg .= "\n";
        }
        $msg .= "Message:\n" . $request->message;
        $inquiry->message = $msg;
        $inquiry->status = 'pending';
        $inquiry->save();

        // Prepare structured payload for Admin Email + Auto-Reply + WhatsApp
        $payload = [
            'subject' => $inquiry->subject,
            'name' => $request->name,
            'email' => $request->contact_mail,
            'phone' => $request->phone,
            'company' => $request->company,
            'service_needed' => $request->service_needed,
            'resume_url' => $resumePublicUrl,
            'raw_message' => $request->message,
            'submitted_at' => now()->timezone('Asia/Kolkata')->format('d M Y, h:i A'),
        ];

        // 1. Send instant email to DnrCodex Admin (with Resume attached if uploaded)
        try {
            $adminEmail = env('MAIL_ADMIN_TO', config('mail.from.address', 'info@dnrcodex.in'));
            Mail::to($adminEmail)->send(
                new InquiryNotificationMail($payload, $resumeAbsolutePath, $resumeOriginalName)
            );
            // 2. Send instant confirmation auto-reply to visitor / applicant
            Mail::to($request->contact_mail)->send(new InquiryAutoReplyMail($payload));
        } catch (\Throwable $e) {
            Log::error('DnrCodex Mail send failed: ' . $e->getMessage());
        }

        // 3. Build instant pre-filled WhatsApp message link for +91 97370 80195
        $waNumber = preg_replace('/[^0-9]/', '', (string) env('WHATSAPP_NOTIFY_NUMBER', '919737080195'));
        $waLines = [
            "*" . $inquiry->subject . " — DnrCodex*",
            "Name: " . $request->name,
            "Email: " . $request->contact_mail,
        ];
        if ($request->filled('phone')) {
            $waLines[] = "Phone / Link: " . $request->phone;
        }
        if ($request->filled('company')) {
            $waLines[] = "Company: " . $request->company;
        }
        if ($request->filled('service_needed')) {
            $waLines[] = "Role / Service: " . $request->service_needed;
        }
        if ($resumePublicUrl) {
            $waLines[] = "Resume: " . $resumePublicUrl;
        }
        $waLines[] = "Message: " . $request->message;
        $whatsappUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode(implode("\n", $waLines));

        return redirect()->back()
            ->with('success', 'Thank you! Your submission has been emailed to our team. You can also send an instant copy on WhatsApp below.')
            ->with('whatsapp_url', $whatsappUrl);
    }

    public function destroy($id)
    {
        $enquiry = Inquiry::findOrFail($id);
        $enquiry->delete();

        return redirect()->route('enquiries.index')->with('success', 'Enquiry deleted successfully.');
    }
}
