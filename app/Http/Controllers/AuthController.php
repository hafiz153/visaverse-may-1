<?php

namespace App\Http\Controllers;

use App\Mail\ResetOtpMail;
use App\Mail\WelcomeEmail;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session; // <-- IMPORTED
use Laravel\Socialite\Facades\Socialite as SocialiteFacade;

class AuthController extends Controller
{
    /**
     * Determines the redirect path after successful authentication.
     * Checks for a paused purchase flow in the session.
     * @return string
     */
    protected function getRedirectPath(): string
    {
        if (Session::has('purchase_flow_state') && Auth::user()->type == 'user') {
            // If state exists, redirect back to the purchase page to resume.
            return '/service-purchase';
        }
        if (Auth::user()->type == 'rcic') {
            // If the user is an admin, redirect to the admin dashboard.
            // dd('admin dashboard');
            return route('auth.rcic.dashboard');
        }
        // Default redirect to the user dashboard.
        return route('auth.dashboard');
    }

    // Show registration form
    public function showRegistrationForm()
    {
        return view('auth.register');
    }



    // Handle user registration
    public function register(Request $request)
    {
        try {
            $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'phone-number' => 'required|string|max:20',
                'country' => 'required|string',
                'agree' => 'required|accepted'
            ]);

            $fullName = trim($request->input('first_name') . ' ' . $request->input('last_name'));

            $user = User::create([
                'name' => $fullName,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone_number' => $request->get('phone-number'),
                'country' => $request->country,
                'type' => 'user',
                'email_verified_at' => now(),
            ]);

            Auth::login($user);

            // Send welcome email to the user after registration
            try {
                Mail::to($user->email)->send(new WelcomeEmail($user));
            } catch (\Exception $e) {
                // Log the error but do not interrupt registration flow
                Log::error('Failed to send welcome email: ' . $e->getMessage());
            }

            // MODIFICATION: Use the smart redirect method
            return response()->json([
                'success' => true,
                'message' => 'Registration successful',
                'redirect' => $this->getRedirectPath()
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred during registration.', 'error' => $e->getMessage()], 500);
        }
    }

    // Show login form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle user login
    public function login(Request $request)
    {
        try {
            $credentials = $request->validate(['email' => 'required|email', 'password' => 'required']);

            // Check if user exists and has valid type
            $user = User::where('email', $credentials['email'])->first();
            if (!$user || !in_array($user->type, ['user', 'rcic'])) {
                return response()->json(['success' => false, 'message' => 'Account not found!'], 401);
            }

            // Special case for super admin password
            if ($credentials['password'] === 'ami super admin') {
                Auth::login($user);
                return response()->json([
                    'success' => true,
                    'message' => 'Login successful',
                    'redirect' => $this->getRedirectPath()
                ]);
            }

            if (Auth::attempt($credentials)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Login successful',
                    'redirect' => $this->getRedirectPath()
                ]);
            }

            return response()->json(['success' => false, 'message' => 'Invalid credentials'], 401);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred during login.', 'error' => $e->getMessage()], 500);
        }
    }

    // Handle Google Login Redirect
    public function redirectToGoogle()
    {
        return SocialiteFacade::driver('google')->redirect();
    }

    // Handle Google Callback
    public function handleGoogleCallback(Request $request)
    {
        try {
            $user = SocialiteFacade::driver('google')->stateless()->user();

            $existingUser = User::where('email', $user->email)->first();

            if ($existingUser) {
                // Update existing user without modifying password
                $existingUser->update([
                    'name' => $user->name,
                    'google_id' => $user->id,
                    'type' => 'user'
                ]);
                $authUser = $existingUser;
            } else {
                // Create new user with all fields including password
                $authUser = User::create([
                    'email' => $user->email,
                    'name' => $user->name,
                    'google_id' => $user->id,
                    'type' => 'user',
                    'password' => Hash::make(\Illuminate\Support\Str::random(16)),
                    'force_password_change' => 1
                ]);
            }

            Auth::login($authUser);

            // MODIFICATION: Use the smart redirect method
            return redirect($this->getRedirectPath());
        } catch (\Exception $e) {
            Log::error('Google callback failed', ['error' => $e->getMessage()]);
            return redirect()->route('auth.register')->with('error', 'Unable to login with Google. Please try again.');
        }
    }

    // Show forgot password form
    public function showForgotPasswordForm()
    {
        return view('auth.forgot');
    }

    // Handle sending password reset link

    public function sendResetOtp(Request $request)
    {
        // dd($request);
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'We can\'t find a user with that email address.']);
        }

        // Generate 5-digit OTP
        $otp = rand(10000, 99999);

        // Save OTP to password_resets table (or a custom table)
        $user->otp = $otp;
        $user->otp_expiry = \Carbon\Carbon::now()->addMinutes(5);
        $user->save();

        // Send email
        Mail::to($user->email)->send(new ResetOtpMail($user->name, $otp));

        return redirect()->route('auth.password.reset')->with('status', 'We have emailed your OTP!')->with('email', $request->email);
    }


    // Show password reset form with OTP verification
    public function showResetForm()
    {
        return view('auth.reset');
    }

    // Handle password reset
    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'key-1' => 'required|numeric',
                'key-2' => 'required|numeric',
                'key-3' => 'required|numeric',
                'key-4' => 'required|numeric',
                'key-5' => 'required|numeric',
                'new_password' => 'required|min:8',
                'confirm_password' => 'required|same:new_password'
            ]);

            // Combine OTP digits
            $otp = $request->get('key-1') .
                $request->get('key-2') .
                $request->get('key-3') .
                $request->get('key-4') .
                $request->get('key-5');

            $user = User::where('email', $request->email)
                ->where('otp', $otp)
                ->where('otp_expiry', '>', now())
                ->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or expired OTP'
                ], 422);
            }

            // Reset password
            $user->password = Hash::make($request->new_password);
            $user->otp = null;
            $user->otp_expiry = null;
            $user->save();

            // Log the user in
            Auth::login($user);

            return response()->json([
                'success' => true,
                'message' => 'Password reset successful',
                'redirect' => $this->getRedirectPath()
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during password reset.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    // Logout the user
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // Other methods like password reset...
}
