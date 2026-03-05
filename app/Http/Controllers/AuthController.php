<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\AuthLoginRequest;
use App\Http\Requests\Auth\AuthRegisterRequest;
use App\Http\Requests\Auth\AuthVerifyEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
   public function register(AuthRegisterRequest $request){
       $verificationCode = random_int(100000, 999999);

       $user = User::create([
           "name" => $request->name,
           "email" => $request->email,
           "password" => Hash::make($request->password),
           "verification_code" => $verificationCode,
           "verification_expires_at" => now()->addMinutes(15),
       ]);

       Mail::raw("Twój kod weryfikacyjny to: $verificationCode (ważny 15 minut)", function ($message) use ($user) {
           $message->to($user->email)
               ->subject('Weryfikacja adresu e-mail');
       });
       return response()->json([
           'success' => true,
           'email' => $user->email,
           'message' => 'User registered. Check your email for the verification code.',
       ]);
   }
   public function verifyEmail(AuthVerifyEmail $request){
       $user = User::where('email', $request->email)->where('verification_code', $request->code)->first();

       if(!$user){
           return response()->json(['message' => 'Invalid verification code.'], 400);
       }

       if($user->email_verified_at){
           return response()->json(['message' => 'Email already verified.'], 400);
       }


       if($user->verification_expires_at->isPast()){
           return response()->json(['message' => 'Verification code expired. Please request a new one.'], 400);
       }

       $user->update([
           "email_verified_at" => now(),
           "verification_code" => null,
           "verification_expires_at" => null,
       ]);

       return response()->json(['message' => 'Email verified successfully.', 'success' => true]);
   }
   public function login(AuthLoginRequest $request){
       $user = User::where('email', $request->email)->first();

       if(!$user){
           return response()->json(['message' => 'Invalid login credentials.'], 401);
       }

       if(!$user->email_verified_at){
           return response()->json(['email' => $user->email, 'message' => 'Email not verified.'], 403);
       }

       if(!Hash::check($request->password, $user->password)){
           return response()->json(['message' => 'Invalid login credentials.'], 401);
       }

       $token = $user->createToken('auth_token')->plainTextToken;

       return response()->json([
           "success" => true,
           "message" => 'Logged in successfully.',
           "token" => $token,
           "user" => $user,
       ]);
   }
   public function resendCode(Request $request){
       $user = User::where('email', $request->email)->first();
       if(!$user){
           return response()->json(['message' => 'Invalid login credentials.'], 401);
       }
       $verificationCode = random_int(100000, 999999);
       $user->update([
           'verification_code' => $verificationCode,
           "verification_expires_at" => now()->addMinutes(15),
       ]);
       Mail::raw("Twój kod weryfikacyjny to: $verificationCode (ważny 15 minut)", function ($message) use ($user) {
           $message->to($user->email)
               ->subject('Weryfikacja adresu e-mail');
       });

       return response()->json([
           "message" => 'Code resend successfully.',
           "success" => true
       ]);
   }
    public function getUser(Request $request)
    {
        $user = $request->user();
        if ($user) {
            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    "gender" => $user->gender?->name,
                    "birthDate" => $user->birth_date,
                    'email' => $user->email,
                    'activeTrainingSessionID' => $user->activeTrainingSessionID(),
                ]
            ]);
        }

        return response()->json([
            'message' => 'Unauthorized. Invalid or expired token.'
        ], 401);
    }

   public function logout(){
       return response()->json('test');
   }
}
