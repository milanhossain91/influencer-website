<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;

class ContactSubmissionController extends Controller
{
    /**
     * Display a listing of contact submissions.
     */
    public function index(Request $request)
    {
        $query = ContactSubmission::latest();

        if ($request->has('filter')) {
            if ($request->input('filter') === 'read') {
                $query->where('is_read', true);
            } elseif ($request->input('filter') === 'unread') {
                $query->where('is_read', false);
            }
        }

        $submissions = $query->paginate(15);

        return view('admin.contact-submissions.index', compact('submissions'));
    }

    /**
     * Display the specified contact submission.
     */
    public function show($id)
    {
        $contact = ContactSubmission::findOrFail($id);

        if (!$contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('admin.contact-submissions.show', compact('contact'));
    }

    /**
     * Toggle the read status of the specified contact submission.
     */
    public function toggleRead($id)
    {
        $contact = ContactSubmission::findOrFail($id);
        $contact->update(['is_read' => !$contact->is_read]);

        return redirect()->back()->with('success', 'Contact submission status updated.');
    }

    /**
     * Remove the specified contact submission.
     */
    public function destroy($id)
    {
        $contact = ContactSubmission::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contact-submissions.index')->with('success', 'Contact submission deleted successfully.');
    }
}
