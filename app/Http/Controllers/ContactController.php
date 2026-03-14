<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function contact()
    {
        return view(view: 'contact');
    }


    public function send(Request $request)
    {

        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'subject'=>'required',
            'message'=>'required',
        ]);

        Mail::raw(
            "Name: ".$request->name."\n".
            "Email: ".$request->email."\n".
            "Phone: ".$request->phone."\n".
            "Message: ".$request->message,
            
            function($message) use ($request){

                $message->to('ahmedabulkher7@gmail.com')
                ->subject($request->subject);

            }
        );

        return back()->with('success','Message sent successfully');
    }
}

