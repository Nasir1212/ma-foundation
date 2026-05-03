<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Newsletter;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{

     public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletters,email',
        ]);

        Newsletter::create([
            'email' => $request->email,
            'name' => $request->name,
        ]);

        return back()->with('success', 'Thank you for subscribing to our newsletter!');
    }

     public function index()
    {
        $subscribers = Newsletter::latest()->paginate(20);
        return view('pages.admin.newsletters.index', compact('subscribers'));
    }

    public function create()
    {
        return view('pages.admin.newsletters.create');
    }

    public function send(Request $request)
    {
        $request->validate([
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);

        $subscribers = Newsletter::pluck('email');

        foreach ($subscribers as $email) {
            Mail::raw($request->message, function ($mail) use ($email, $request) {
                $mail->to($email)
                     ->subject($request->subject);
            });
        }

        return redirect()
            ->route('admin.newsletters.index')
            ->with('success', 'Newsletter sent successfully!');
    }

    public function destroy($id)
    {
        Newsletter::findOrFail($id)->delete();
        return back()->with('success', 'Subscriber removed!');
    }
}
