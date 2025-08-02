<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

use App\Mail\MessageReceived;




class MailController extends Controller
{
    public function store(Request $request)
    {
        $msg = request()->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required|min:3',
        ]);

        Mail::to('trituradoraelzulia@hotmail.com')->send(new MessageReceived($msg));
        return 'Mensaje enviado';
        
    }


}
