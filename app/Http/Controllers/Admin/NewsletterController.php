<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;

class NewsletterController extends Controller
{
    /**
     * Display a listing of newsletter subscribers.
     */
    public function index()
    {
        $newsletters = NewsletterSubscriber::latest()->paginate(15);

        return view('admin.newsletters.index', compact('newsletters'));
    }

    /**
     * Remove the specified newsletter subscriber.
     */
    public function destroy($id)
    {
        $subscriber = NewsletterSubscriber::findOrFail($id);
        $subscriber->delete();

        return redirect()->route('admin.newsletter.index')->with('success', 'Newsletter subscriber deleted successfully.');
    }
}
