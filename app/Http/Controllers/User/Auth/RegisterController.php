<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\User;
use App\Models\UserLogin;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
        $this->middleware('regStatus')->except('registrationNotAllowed');
    }

    public function showRegistrationForm()
    {
        if (! isTrue(gs()->registration ?? false)) {
            $notify[] = ['error', __('User registration is disabled')];

            return redirect()->route('user.login')->withNotify($notify);
        }

        $info = getIpInfo();
        $mobileCode = implode(',', (array) ($info['code'] ?? []));
        $countries = json_decode(file_get_contents(resource_path('views/partials/country.json')));

        return view('frontend.user.auth.register', compact('mobileCode', 'countries'));
    }

    protected function validator(array $data)
    {
        $general = gs();
        $passwordValidation = Password::min(6);
        if ($general->secure_password ?? false) {
            $passwordValidation = $passwordValidation->mixedCase()->numbers()->symbols()->uncompromised();
        }
        $agree = ($general->agree ?? false) ? 'required' : 'nullable';

        $countryData = (array) json_decode(file_get_contents(resource_path('views/partials/country.json')));
        $countryCodes = implode(',', array_keys($countryData));
        $mobileCodes = implode(',', array_column($countryData, 'dial_code'));
        $countries = implode(',', array_column($countryData, 'country'));

        return Validator::make($data, [
            'email' => 'required|string|email|unique:users',
            'mobile' => 'required|min:8|max:15|regex:/^([0-9]*)$/',
            'password' => ['required', 'confirmed', $passwordValidation],
            'username' => 'required|unique:users|min:4',
            'captcha' => 'sometimes|required',
            'mobile_code' => 'required|in:'.$mobileCodes,
            'country_code' => 'required|in:'.$countryCodes,
            'country' => 'required|in:'.$countries,
            'agree' => $agree,
        ], [
            'email.email' => 'Please provide a valid email address',
            'email.unique' => 'Email is already in use',
            'username.unique' => 'Username is already in use',
            'username.min' => 'Username must be >= 4 characters long',
            'captcha.required' => 'Captcha is required',
        ]);
    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        if (preg_match('/[^a-z0-9_]/', trim((string) $request->username))) {
            $notify[] = ['info', 'Username can contain only small letters, numbers and underscore.'];
            $notify[] = ['error', 'No special character, space or capital letters in username.'];

            return back()->withNotify($notify)->withInput($request->except('password', 'password_confirmation'));
        }

        if (! verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];

            return back()->withNotify($notify);
        }

        $mobileNormalized = $request->mobile_code.ltrim((string) $request->mobile, '0');
        if (User::where('mobile', $mobileNormalized)->exists()) {
            $notify[] = ['error', 'The mobile number already exists'];

            return back()->withNotify($notify)->withInput($request->except('password', 'password_confirmation'));
        }

        $user = $this->create($request->all());
        event(new Registered($user));

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return to_route('user.home');
    }

    protected function create(array $data): User
    {
        $general = gs();
        $user = new User;
        $user->email = strtolower(trim($data['email']));
        $user->password = Hash::make($data['password']);
        $user->username = trim($data['username']);
        $user->country_code = $data['country_code'];
        $user->mobile = $data['mobile_code'].ltrim($data['mobile'], '0');
        $user->address = [
            'address' => '',
            'state' => '',
            'zip' => '',
            'country' => $data['country'] ?? null,
            'city' => '',
        ];
        $user->status = 1;
        $user->ev = ($general->ev ?? false) ? 0 : 1;
        $user->sv = ($general->sv ?? false) ? 0 : 1;
        $user->save();

        $adminNotification = new AdminNotification;
        $adminNotification->user_id = $user->id;
        $adminNotification->title = 'New member registered';
        $adminNotification->click_url = urlPath('admin.users.detail', $user->id);
        $adminNotification->save();

        $ip = getRealIP();
        $exist = UserLogin::where('user_ip', $ip)->first();
        $userLogin = new UserLogin;

        if ($exist) {
            $userLogin->longitude = $exist->longitude;
            $userLogin->latitude = $exist->latitude;
            $userLogin->city = $exist->city;
            $userLogin->country_code = $exist->country_code;
            $userLogin->country = $exist->country;
        } else {
            $info = getIpInfo();
            $userLogin->longitude = implode(',', (array) ($info['long'] ?? []));
            $userLogin->latitude = implode(',', (array) ($info['lat'] ?? []));
            $userLogin->city = implode(',', (array) ($info['city'] ?? []));
            $userLogin->country_code = implode(',', (array) ($info['code'] ?? []));
            $userLogin->country = implode(',', (array) ($info['country'] ?? []));
        }

        $userAgent = osBrowser();
        $userLogin->user_id = $user->id;
        $userLogin->user_ip = $ip;
        $userLogin->browser = $userAgent['browser'] ?? '';
        $userLogin->os = $userAgent['os_platform'] ?? '';
        $userLogin->save();

        return $user;
    }

    public function checkUser(Request $request)
    {
        $exist = ['data' => false, 'type' => null];
        if ($request->email) {
            $exist['data'] = User::where('email', $request->email)->exists();
            $exist['type'] = 'email';
        }
        if ($request->mobile) {
            $exist['data'] = User::where('mobile', $request->mobile)->exists();
            $exist['type'] = 'mobile';
        }
        if ($request->username) {
            $exist['data'] = User::where('username', $request->username)->exists();
            $exist['type'] = 'username';
        }

        return response()->json($exist);
    }
}
