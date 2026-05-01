<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Traits\QueryTraits;
use App\Mail\ForgetPasswordEmail;
use App\Mail\OtpEmail;
use App\Models\User;
use App\Models\UserIp;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Session;

use Illuminate\Support\Facades\DB;


class LoginController extends Controller
{
    use QueryTraits;

    // Define the maximum login attempts for non-admin accounts
    // protected $maxAttempts = 5;

    // Define the lockout duration in minutes for non-admin accounts
    // protected $decayMinutes = 15;

    public function index()
    {
        if (Auth::check() && Auth::user()->type == "client") {

            return redirect()->route('dashboard');
        }

        // return redirect()->route('login');

        return view('admin.login');
    }


    public function customLogin(Request $request)
    {
        // Handle the "remember me" functionality
        $remember = $request->has('remember') ? true : false;

        // Validate the request inputs
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
                //  'g-recaptcha-response' => 'required|captcha'
            ]);
        } catch (ValidationException $e) {
            return redirect()->route('login')->withErrors($e->errors());
        }

        // Find user by email
        $user = User::with('roles')->where('email', $request->email)->orWhere('type', '==', 'client')->first();

        // dd($user);

        if ($user) {
            // Check if the user's account is locked due to too many login attempts
            if ($user->lockout_time && $user->lockout_time > Carbon::now()) {
                return redirect()->route('login')->withErrors(['message' => 'Your account is locked. Try again later.']);
            }

            // Get credentials
            $credentials = $request->only('email', 'password');

            if (Auth::validate($credentials)) {
                // Generate OTP
                $otp = rand(100000, 999999);

                // Save OTP to database
                $user->otp = $otp;
                $user->otp_expiry = Carbon::now()->addMinutes(5);
                $user->save();

                // Send OTP email
                Mail::to($user->email)->send(new OtpEmail($otp));

                // Store email in session for OTP verification
                Session::put('auth_email', $request->email);

                return redirect()->route('otp.verify')->with('success', 'OTP has been sent to your email');
            }

            // Attempt login
            if (Auth::attempt($credentials, $remember)) {
                // Reset login attempts and lockout time on successful login
                $user->update(['login_attempts' => 0, 'lockout_time' => null]);

                // Call the authenticated method to handle the session logic
                return $this->authenticated($request, $user);
            } else {
                // Handle failed login attempt
                if (!$user->roles->contains('name', 'super_admin')) {
                    $user->increment('login_attempts');

                    // Lock the account if attempts exceed limit
                    if ($user->login_attempts >= 3) {
                        $user->lockout_time = Carbon::now()->addMinutes(15);
                        $user->save();

                        return redirect()->route('login')->withErrors([
                            'message' => 'Too many login attempts. Your account is locked for 15 minutes.'
                        ]);
                    }
                }

                return redirect()->route('login')->withErrors([
                    'message' => 'Login details are not valid.'
                ]);
            }
        } else {
            // If user not found, return an error
            return redirect()->route('login')->withErrors([
                'message' => 'User not found.'
            ]);
        }
    }


    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric'
        ]);

        $email = Session::get('auth_email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login')->withErrors(['message' => 'User not found']);
        }

        if ($user->otp != $request->otp) {
            return redirect()->route('otp.verify')->withErrors(['message' => 'Invalid OTP']);
        }

        if (Carbon::now() > $user->otp_expiry) {
            return redirect()->route('otp.verify')->withErrors(['message' => 'OTP has expired']);
        }

        // Clear OTP
        $user->otp = null;
        $user->otp_expiry = null;
        $user->save();

        // Login user
        Auth::login($user);

        return $this->authenticated($request, $user);
    }

    protected function authenticated(Request $request, $user)
    {
        // Check if user already has an active session
        $activeSession = DB::table('user_sessions')
            ->where('user_id', $user->id)
            ->where('session_id', '!=', Session::getId()) // Ignore the current session
            ->first();

        if ($activeSession) {
            // Drop the existing session
            DB::table('sessions')->where('id', $activeSession->session_id)->delete();

            // Terminate the other session
            DB::table('user_sessions')->where('user_id', $user->id)->where('session_id', $activeSession->session_id)->delete();

            // Force re-login
            // Auth::logout();
            // Session::flush();

            // return redirect(route('login'))->withErrors(['Session has been terminated, please log in again.']);
        }

        // Store the session if no other session exists
        DB::table('user_sessions')->insert([
            'user_id' => $user->id,
            'session_id' => Session::getId(),
            'ip_address' => $request->ip(),
            'device_type' => $request->header('User-Agent'),
            'last_active_time' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // dd("Session ID: " . Session::getId() );

        // Redirect to dashboard
        return redirect()->route('dashboard');
    }




    public function dashboard()
    {
        if (Auth::check()) {
            $data['user'] = $this->getUser();
            $data['username'] = $this->getUserName();
            $data['total_pages'] = $this->getTotalPages();
            $data['total_users'] = $this->getTotalUsers();
            $data['total_normal_users'] = $this->getTotalNormalUsers();
            $data['total_rcic'] = $this->getTotalRCIC();
            $data['total_admin'] = $this->getTotalAdmin();
            $data['total_service_purchases'] = $this->getTotalServicePurchases();
            $data['monthly_revenue'] = $this->getMonthlyRevenue();
            $data['pending_rcic_approvals'] = $this->getPendingRCICApprovals();
            $data['total_form_submissions'] = $this->getTotalFormSubmissions();
            $data['consultations_today'] = $this->getConsultationsToday();
            $data['ongoing_rcic_applications'] = $this->getOngoingRCICApplications();
            $data['total_categories'] = $this->getTotalCategories();

            $expiresAt = now()->addSeconds(59);
            Cache::put('user-is-online-' . Auth::user()->id, true, $expiresAt);
            $user = auth()->user();
            $abilities = $user->getAbilities();
            // dd($abilities);
            // dump(auth()->user()->isA('admin'), auth()->user()->isA('super_admin'));
            return view('admin.dashboard', $data);
        }


        return redirect()->route('login')->withSuccess('You are not allowed to access');
    }

    public function signOut(Request $request)
    {
        $userid = Auth::user()->id;

        Auth::logout();
        Session::flush();
        return redirect()->route('login');
    }


    public function checkUserExists(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if ($user) {
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    public function forgot()
    {
        return view('admin.user.forgot');
    }

    public function forgotsubmit(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'question' => 'required',
            'answer' => 'required',
        ]);
        $user = User::where('email', $request->email)->first();

        if ($user) {
            if (($user->question == null && $user->answer == null) || ($user->question == $request->question && $user->answer == $request->answer)) {

                $user->verification_code = Str::random(8);
                $user->save();

                Mail::to($user->email)->send(new ForgetPasswordEmail($user));

                return response()->json(
                    [
                        'success' => true,
                        'message' => "The password reset link for your ID ($user->name$user->id) has been sent to you email"
                    ]
                );
            } else {
                return response()->json(['success' => false, 'message' => 'Secret question and answer do not match.']);
            }
        }
    }


    /**
     * Returns view for user reset
     *
     * @return void
     */
    public function user_page_reset(Request $request)
    {
        $user = User::findOrFail($request->user);
        $code = $request->code;

        if ($user->verification_code != $code) {

            return redirect(route('password.forgot'));
        }
        return view('admin.user.reset');
    }

    /**
     * Handles user password reset request
     *
     * @param Request $request
     * @return void
     */
    public function reset(Request $request)
    {
        // dd($request->all());
        $user = User::where('id', $request->user)->first();

        if (Str::of($user->name)->lower()->contains(Str::of($request->password)->lower())) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Password should not contain username',
                ],
                422
            );
        }

        try {

            // $validator = Validator::make($request->all(), [
            //     'password' => [
            //         'required',
            //         'string',
            //         'min:8',
            //         'regex:/[0-9]/', // At least one number
            //         'regex:/[A-Z]/', // At least one uppercase letter
            //         'regex:/[a-z]/', // At least one lowercase letter
            //         'regex:/[@$!%*#?&]/', // At least one special character
            //     ]
            // ], [
            //     'password.required' => 'Password is required',
            //     'password.min' => 'Password should be 10 characters at least',
            //     'password.regex' => 'Password should contain at least one number, one uppercase letter, one lowercase letter and one special character',
            // ]);

            // if ($validator->fails()) {
            //     return response()->json([
            //         'message' => $validator->errors(),
            //     ], 400);
            // }
            $user->password = bcrypt($request->password);
            $user->verification_code = '';
            $user->save();

            return response()->json(
                [
                    'success'  => true,
                    'message'  => 'Password reset successfully',
                    'redirect' => route('login')
                ],
                200
            );
        } catch (\Exception $e) {
            return response()->json([
                'error'       => true,
                'message'       => $e->getMessage(),
            ], 400);
        }
    }
}
