<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Contact List
    public function contactList()
    {
        $contacts = Contact::latest()->get();

        return view('admin.contact.index', compact('contacts'));
    }

    // Delete Contact
    public function contactDelete($id)
    {
        $contact = Contact::findOrFail($id);

        $contact->delete();

        return redirect()->back()
            ->with('success', 'Contact deleted successfully');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255',
            'mobile'      => 'required|digits:10',
            'requirement' => 'nullable|string',
            'message'     => 'required',
        ]);

        Contact::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'mobile'      => $request->mobile,
            'requirement' => $request->requirement,
            'message'     => $request->message,
        ]);

        return redirect()
            ->back()
            ->with('success', ' Thank you! Your message has been received successfully. Our team will get back to you very soon.')
            ->withFragment('contact-form');
    }
}
