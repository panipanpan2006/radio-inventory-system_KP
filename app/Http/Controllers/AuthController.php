<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Mail\PasswordResetCodeMail;
use App\Mail\PendingActivationMail;
use App\Mail\AdminNewRegistrationMail;
use App\Models\Role;
use App\Models\User;

class AuthController extends Controller{
    protected $authService;
    public function __construct(AuthService $authService){
        $this->authService = $authService;
    }

    public function login(LoginRequest $request): JsonResponse{
        $result = $this->authService->login($request->validated());
        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => $result['data']
        ]);
    }

    public function register(RegisterRequest $request): JsonResponse{
        $result = $this->authService->register($request->validated());
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $result['success'] ? 201 : 400);
    }

    public function logout(): JsonResponse{
        $currentUser = Auth::user();
        $user = $currentUser;
        /** @var \App\Models\User $user */
        $user->tokens()->delete();
        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }

    public function me(): JsonResponse{
        $currentUser = Auth::user();
        $user = $currentUser;
        /** @var \App\Models\User $user */
        return response()->json([
            'success' => true,
            'data' => $user->load('role')
        ]);
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function registerWeb(RegisterRequest $request)
    {
        $result = $this->authService->register($request->validated());

        if (!$result['success']) {
            return back()->withErrors(['error' => $result['message']])->withInput();
        }

        $user = $result['data'];

        // Notify user
        Mail::to($user->email)->send(new PendingActivationMail($user));

        // Notify admins
        $adminRole = Role::where('name', 'Admin')->first();
        if ($adminRole) {
            $admins = User::where('role_id', $adminRole->id)->pluck('email')->all();
            foreach ($admins as $adminEmail) {
                Mail::to($adminEmail)->send(new AdminNewRegistrationMail($user));
            }
        }

        return redirect()->route('login')->with(
            'success',
            'Silahkan menunggu aktivasi! Apabila sudah aktif maka akan diberikan notifikasi melalui email.'
        );
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetCode()
    {
        $validator = Validator::make(request()->all(), [
            'email' => 'required|email|exists:users,email'
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.exists' => 'Email tidak terdaftar'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $email = request('email');
        $code = (string) random_int(100000, 999999);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $email],
            [
                'code' => $code,
                'expires_at' => now()->addMinutes(10),
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        Mail::to($email)->send(new PasswordResetCodeMail($code));

        return redirect()->route('password.reset.form')->with('success', 'Kode reset telah dikirim ke email Anda.');
    }

    public function showResetPassword()
    {
        return view('auth.reset-password');
    }

    public function resetPassword()
    {
        $validator = Validator::make(request()->all(), [
            'email' => 'required|email|exists:users,email',
            'code' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed'
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.exists' => 'Email tidak terdaftar',
            'code.required' => 'Kode wajib diisi',
            'code.size' => 'Kode harus 6 angka',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $reset = DB::table('password_resets')
            ->where('email', request('email'))
            ->where('code', request('code'))
            ->first();

        if (!$reset || now()->greaterThan($reset->expires_at)) {
            return back()->withErrors(['code' => 'Kode reset tidak valid atau sudah kedaluwarsa'])->withInput();
        }

        User::where('email', request('email'))
            ->update(['password' => Hash::make(request('password'))]);

        DB::table('password_resets')->where('email', request('email'))->delete();

        return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login.');
    }

    public function loginWeb(LoginRequest $request)
    {
        $result = $this->authService->login($request->validated());

        if (!$result['success']) {
            return back()->withErrors(['email' => $result['message']]);
        }

        $user = $result['data']['user'];
        Auth::login($user);
        if (Schema::hasColumn('users', 'last_activity')) {
            $user->update(['last_activity' => time()]);
        }

        return redirect()->route('dashboard')->with('success', 'Login berhasil!');
    }

    public function logoutWeb()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah logout');
    }
}
