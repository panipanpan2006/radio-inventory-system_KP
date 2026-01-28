<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\ActivationApprovedMail;
use App\Mail\RegistrationRejectedMail;

class UserController extends Controller{
    protected $userService;
    public function __construct(UserService $userService){
        $this->userService = $userService;
    }

    public function index(Request $request): JsonResponse{
        $users = $this->userService->getAllUsers($request->all());
        return response()->json([
            'success' => true,
            'data' => $users,
            'pending_count' => \App\Models\User::where('is_active', false)->count()
        ]);
    }

    public function store(Request $request): JsonResponse{
        $result = $this->userService->createUser($request->all());
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $result['success'] ? 201 : 400);
    }

    public function show($id): JsonResponse{
        $user = $this->userService->getUserById($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    public function update(Request $request, $id): JsonResponse{
        $result = $this->userService->updateUser($id, $request->all());
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $result['success'] ? 200 : 400);
    }

    public function destroy($id): JsonResponse{
        $result = $this->userService->deleteUser($id);
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message']
        ], $result['success'] ? 200 : 400);
    }

    public function activate($id): JsonResponse{
        $result = $this->userService->activateUser($id);
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message']
        ], $result['success'] ? 200 : 400);
    }

    // Web View Methods
    public function indexView()
    {
        $roles = \App\Models\Role::all();
        return view('users.index', compact('roles'));
    }

    public function showCreate()
    {
        $roles = \App\Models\Role::all();
        return view('users.create', compact('roles'));
    }

    public function showDetail($id)
    {
        $user = \App\Models\User::with('role')->findOrFail($id);
        return view('users.show', compact('user'));
    }

    public function showEdit($id)
    {
        $user = \App\Models\User::with('role')->findOrFail($id);
        $roles = \App\Models\Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    public function storeWeb(Request $request)
    {
        $result = $this->userService->createUser($request->all());

        if (!$result['success']) {
            return back()->withErrors($result['errors'] ?? ['error' => $result['message']]);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function updateWeb(Request $request, $id)
    {
        $data = $request->only(['name', 'nik', 'phone', 'role_id']);
        $data['is_active'] = $request->has('is_active');

        $result = $this->userService->updateUser($id, $data);

        if (!$result['success']) {
            return back()->withErrors($result['errors'] ?? ['error' => $result['message']]);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate');
    }

    public function activateUser(Request $request, $id)
    {
        $action = $request->input('action');
        $roleId = $request->input('role_id');
        $reason = trim((string) $request->input('reason'));

        $user = \App\Models\User::find($id);
        if (!$user) {
            $message = 'User tidak ditemukan';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 404);
            }
            return back()->with('error', $message);
        }

        if ($action === 'approve') {
            if (empty($roleId)) {
                $message = 'Role wajib dipilih sebelum aktivasi.';
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $message], 422)
                    : back()->with('error', $message);
            }

            $result = $this->userService->updateUser($id, [
                'role_id' => $roleId,
                'is_active' => true
            ]);

            if (!$result['success']) {
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $result['message']], 400)
                    : back()->with('error', $result['message']);
            }

            try {
                Mail::to($user->email)->send(new ActivationApprovedMail($user));
            } catch (\Exception $e) {
                Log::warning('Failed to send activation email: ' . $e->getMessage());
            }

            $successMessage = 'Akun berhasil diaktifkan';
            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => $successMessage])
                : back()->with('success', $successMessage);
        }

        if ($action === 'reject') {
            if ($reason === '') {
                $message = 'Alasan wajib diisi.';
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $message], 422)
                    : back()->with('error', $message);
            }

            $this->userService->updateUser($id, ['is_active' => false]);

            try {
                Mail::to($user->email)->send(new RegistrationRejectedMail($user, $reason));
            } catch (\Exception $e) {
                Log::warning('Failed to send rejection email: ' . $e->getMessage());
            }

            $message = 'Pendaftaran ditolak dan akun tetap nonaktif.';
            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => $message])
                : back()->with('success', $message);
        }

        if ($action === 'delete') {
            if ($user->is_active) {
                $message = 'Akun aktif tidak dapat dihapus.';
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $message], 422)
                    : back()->with('error', $message);
            }
            if ($reason === '') {
                $message = 'Alasan wajib diisi.';
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $message], 422)
                    : back()->with('error', $message);
            }

            $result = $this->userService->deleteUser($id);
            if (!$result['success']) {
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $result['message']], 400)
                    : back()->with('error', $result['message']);
            }

            $message = 'Akun berhasil dihapus.';
            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => $message])
                : back()->with('success', $message);
        }

        $message = 'Aksi tidak valid.';
        return $request->expectsJson()
            ? response()->json(['success' => false, 'message' => $message], 422)
            : back()->with('error', $message);
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $userId = Auth::id();
        $data = $request->only(['phone']);

        $result = $this->userService->updateUser($userId, $data);

        if (!$result['success']) {
            return back()->withErrors($result['errors'] ?? ['error' => $result['message']]);
        }

        $message = session('locale') === 'en' ? 'Profile updated successfully' : 'Profil berhasil diperbarui';
        return back()->with('success', $message);
    }

    public function showChangePassword()
    {
        return view('profile.change-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'min:6', 'confirmed'],
        ]);

        $user = Auth::user();

        if (!$user || !Hash::check($request->current_password, $user->password)) {
            $errorMessage = session('locale') === 'en' ? 'Current password is incorrect.' : 'Password lama tidak sesuai.';
            return back()->withErrors([
                'current_password' => $errorMessage
            ]);
        }

        User::where('id', $user->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        $successMessage = session('locale') === 'en' ? 'Password updated successfully' : 'Password berhasil diubah';
        return back()->with('success', $successMessage);
    }
}
