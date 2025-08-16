<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Referral;
use App\Models\Settings;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Auth;

class RegisterController extends Controller
{
    protected $redirectTo = '/user/dashboard';

    public function __construct() {}

    public function register()
    {
        $data['title'] = 'Register';
        if (Auth::user()) {
            return redirect()->intended('user/dashboard');
        } else {
            return view('/auth/register', $data);
        }
    }

    public function referral($id)
    {
        $data['title'] = 'Affiliate system';
        $data['ref'] = $id;
        if (Auth::user()) {
            return redirect()->intended('user/dashboard');
        } else {
            return view('/auth/referral', $data);
        }
    }

    public function submitregister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|min:5|unique:users|regex:/^\S*$/u',
            'email' => 'required|string|email|max:255|unique:users',
            'address' => 'nullable|string|max:100',
            'ether_address' => 'nullable|string|max:100',
            'perfect_address' => 'nullable|string|max:100',
            'bcash_address' => 'nullable|string|max:100',
            'xrp' => 'nullable|string|max:100',
            'tron' => 'nullable|string|max:100',
            'link_chain' => 'nullable|string|max:100',
            'phone' => 'nullable|numeric|min:8|unique:users',
            'password' => 'required|string|min:4|confirmed',
            'captcha' => 'required|in:7',
        ]);

        $submissionTime = $request->input('submission_time');
        $currentTime = now()->timestamp;
        $timeDifference = $currentTime - $submissionTime;

        if ($timeDifference < 3) {
            return redirect()->back()->withErrors(['registration' => 'Something went wrong.']);
        }

        if ($validator->fails()) {
            $data['title'] = 'Register';
            $data['errors'] = $validator->errors();
            return view('/auth/register', $data);
        }

        $basic = Settings::first();
        $email_verify = $basic->email_verification == 1 ? 0 : 1;
        $phone_verify = $basic->sms_verification == 1 ? 0 : 1;
        $verification_code = strtoupper(Str::random(6));
        $sms_code = strtoupper(Str::random(6));
        $email_time = Carbon::now()->addMinutes(5);
        $phone_time = Carbon::now()->addMinutes(5);
        $acct = '2' . rand(100000000, 999999999);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->username = $request->username;
        $user->email_verify = $email_verify;
        $user->verification_code = $verification_code;
        $user->sms_code = $sms_code;
        $user->email_time = $email_time;
        $user->phone_verify = $phone_verify;
        $user->phone_time = $phone_time;
        $user->address = $request->address;
        $user->ether_address = $request->ether_address;
        $user->perfect_address = $request->perfect_address;
        $user->bcash_address = $request->bcash_address;
        $user->xrp = $request->xrp;
        $user->tron = $request->tron;
        $user->link_chain = $request->link_chain;
        $user->balance = $basic->balance_reg;
        $user->ip_address = user_ip();
        $user->pin = '0000';
        $user->password = $request->password; // 🔴 No Hashing Here!
        $user->save();

        send_email(
            $user->email,
            $user->username,
            'Welcome Aboard',
            "Thank you for registering on our website <br> Login details: <br> Email:  {$user->email} <br> Password: {$request->password} <br> You can login here <a href='https://monotradester.com/login'>monotradester </a>"
        );

        if ($basic->email_verification == 1) {
            send_email($user->email, $user->name, 'Email verification', "Your Email Verification Code Is: <b>$verification_code</b>");
        }

        if ($basic->sms_verification == 1) {
            send_sms($user->phone, "Your phone verification code is: $sms_code");
        }

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            return redirect()->intended('user/dashboard');
        }
    }

    public function submitreferral(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|min:5|unique:users|regex:/^\S*$/u',
            'email' => 'required|string|email|max:255|unique:users',
            'address' => 'nullable|string|max:100',
            'ether_address' => 'nullable|string|max:100',
            'perfect_address' => 'nullable|string|max:100',
            'bcash_address' => 'nullable|string|max:100',
            'xrp' => 'nullable|string|max:100',
            'tron' => 'nullable|string|max:100',
            'link_chain' => 'nullable|string|max:100',
            'phone' => 'nullable|numeric|min:8|unique:users',
            'password' => 'required|string|min:4|confirmed',
            'captcha' => 'required|in:7',
        ]);

        if ($validator->fails()) {
            $data['title'] = 'Register';
            $data['errors'] = $validator->errors();
            $data['ref'] = $request->ref;
            return view('/auth/referral', $data);
        }

        $basic = Settings::first();
        $email_verify = $basic->email_verification == 1 ? 0 : 1;
        $phone_verify = $basic->sms_verification == 1 ? 0 : 1;
        $verification_code = strtoupper(Str::random(6));
        $sms_code = strtoupper(Str::random(6));
        $email_time = Carbon::now()->addMinutes(5);
        $phone_time = Carbon::now()->addMinutes(5);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->username = $request->username;
        $user->email_verify = $email_verify;
        $user->verification_code = $verification_code;
        $user->sms_code = $sms_code;
        $user->email_time = $email_time;
        $user->phone_verify = $phone_verify;
        $user->phone_time = $phone_time;
        $user->address = $request->address;
        $user->ether_address = $request->ether_address;
        $user->perfect_address = $request->perfect_address;
        $user->bcash_address = $request->bcash_address;
        $user->xrp = $request->xrp;
        $user->tron = $request->tron;
        $user->link_chain = $request->link_chain;
        $user->balance = $basic->balance_reg;
        $user->ip_address = user_ip();
        $user->pin = '0000';
        $user->password = $request->password; // 🔴 No Hashing Here!
        $user->save();

        $main = User::whereUsername($request->ref)->first();
        $ref = User::whereUsername($request->username)->first();

        Referral::create([
            'user_id' => $ref->id,
            'ref_id' => $main->id,
        ]);

        send_email(
            $user->email,
            $user->username,
            'Welcome Aboard',
            "Thank you for registering on our website <br> Login details: <br> Email:  {$user->email} <br> Password: {$request->password} <br> You can login here <a href='https://monotradester.com/login'>monotradester </a>"
        );

        send_email($main->email, $main->username, 'New Referral', "A new user has registered using your referral link.");

        if ($basic->email_verification == 1) {
            send_email($user->email, $user->name, 'Email verification', "Your Email Verification Code Is: <b>$verification_code</b>");
        }

        if ($basic->sms_verification == 1) {
            send_sms($user->phone, "Your phone verification code is: $sms_code");
        }

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            return redirect()->intended('user/dashboard');
        }
    }
}
