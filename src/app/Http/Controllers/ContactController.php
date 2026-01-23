<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function confirm(Request $request)
    {
    $contact = $request->only(['name', 'email', 'tell', 'content']);
    return view('confirm', ['contact' => $contact]);
    }

    public function store(Request $request)
    {
        $contact = $request->only(['name', 'email', 'tell', 'content']);
        Contact::create($contact);
        return view('thanks');
    }
}