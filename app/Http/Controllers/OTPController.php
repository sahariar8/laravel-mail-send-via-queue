<?php

namespace App\Http\Controllers;

use App\Jobs\SendOtpJob;
use App\Mail\OTPMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OTPController extends Controller
{
   public function sendOTP(Request $request)
   {
       $email = $request->email;
       $otp = rand(100000, 999999);
       dispatch(new SendOtpJob($otp, $email));
       return response()->json(
        [
            'message' => 'OTP sent successfully',
            'otp' => $otp
            ]
        );
   }
}
