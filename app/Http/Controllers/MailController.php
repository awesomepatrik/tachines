<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\User;

class MailController extends Controller
{
    
    use AuthenticatesUsers;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function contactByEmail(Request $request)
    {
        try {
            $cc = User::where('id', $request->user()->id)->first();
            $to = User::where('id', $request->get('user_id'))->first();

            Mail::send([], [], function ($message) use ($request, $to, $cc)  {
                $message->to($to['email'], $to['name'])->subject('Sales Inquiry');
                $message->from(env('MAIL_USERNAME'), env('MAIL_FROM_NAME'));
                $message->cc($cc['email'], $cc['name']);
                $message->setBody($request->get('message'), 'text/html');
            });

            return $this->baseResponse(true, "Email sent", null);
        } catch (\Exception $e) {
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    public function sendReceipt(Request $request)
    {
        try {
            $toinfo = User::where('id', $request->user()->id)->first();

            Mail::send([], [], function ($message) use ($request, $toinfo)  {
                $message->to($request->get('email'), $toinfo['name'])->subject($request->get('title'));
                $message->from(env('MAIL_USERNAME'), env('MAIL_FROM_NAME'));
                $message->setBody($request->get('message'), 'text/html');
            });

            return $this->baseResponse(true, "Email sent", null);
        } catch (\Exception $e) {
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    public function contactPost(Request $request){

        try{
            $this->validate($request, [
                'name' => 'required',
                'email' => 'required|email',
                'message' => 'required',
            ]);


            Mail::send('email.contact', [
                'name' => $request->get('name'),
                'email' => $request->get('email'),
                'bodyMessage' => $request->get('message') ],
                function ($message) use($request) {
                    $message->from('admin@tachines.com');
                    $message->to($request->email_to, 'Admin')
                        ->subject('Tachines - Inquiry Message');
                });


            return $this->baseResponse(true, "Thanks for contacting us, We will get back to you soon!",null);
        }catch (\Exception $e){
            return $this->baseResponse(false, "", null, $e);
        }


    }
}
