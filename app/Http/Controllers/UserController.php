<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        // Chỉ admin mới được xem danh sách user
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin only.');
        }

        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        // Chỉ admin mới được tạo user
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin only.');
        }

        return view('users.create');
    }

    public function store(Request $request)
    {
        // Chỉ admin mới được tạo user
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin only.');
        }

        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,user',
            'active' => 'boolean',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['active'] = $request->has('active');

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        // Admin có thể xem chi tiết bất kỳ user nào, user chỉ xem được chính mình
        if (Auth::user()->role !== 'admin' && Auth::id() !== $user->id) {
            abort(403, 'Access denied.');
        }

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        // Chỉ admin mới được sửa user
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin only.');
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Chỉ admin mới được sửa user
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin only.');
        }

        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,user',
            'active' => 'boolean',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $validated['active'] = $request->has('active');

        if ($request->hasFile('avatar')) {
            // Xóa avatar cũ nếu có
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        // Chỉ admin mới được xóa user
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin only.');
        }

        // Không cho phép admin xóa chính mình
        if ($user->id === Auth::id()) {
            return redirect()->route('users.index')->with('error', 'You cannot delete your own account.');
        }

        // Xóa avatar nếu có
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    public function toggleActive(User $user)
    {
        // Chỉ admin mới được thay đổi trạng thái user
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Admin only.');
        }

        // Không cho phép admin tự vô hiệu hóa chính mình
        if ($user->id === Auth::id()) {
            return redirect()->route('users.index')->with('error', 'You cannot deactivate your own account.');
        }

        // Toggle trạng thái active
        $user->active = !$user->active;
        $user->save();

        $status = $user->active ? 'activated' : 'deactivated';
        return redirect()->route('users.index')->with('success', "User {$user->fullname} has been {$status}.");
    }

    public function showChangePassword(User $user)
    {
        // Admin có thể đổi mật khẩu bất kỳ user nào, user chỉ đổi được mật khẩu của chính mình
        if (Auth::user()->role !== 'admin' && Auth::id() !== $user->id) {
            abort(403, 'Access denied.');
        }

        return view('users.change-password', compact('user'));
    }

    public function updatePassword(Request $request, User $user)
    {
        // Admin có thể đổi mật khẩu bất kỳ user nào, user chỉ đổi được mật khẩu của chính mình
        if (Auth::user()->role !== 'admin' && Auth::id() !== $user->id) {
            abort(403, 'Access denied.');
        }

        $rules = [
            'password' => 'required|string|min:6|confirmed',
        ];

        // Nếu user thường đổi mật khẩu của chính mình, yêu cầu mật khẩu cũ
        if (Auth::user()->role !== 'admin' && Auth::id() === $user->id) {
            $rules['current_password'] = 'required|string';
        }

        $validated = $request->validate($rules);

        // Kiểm tra mật khẩu cũ nếu cần
        if (isset($validated['current_password'])) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
        }

        $user->update([
            'password' => Hash::make($validated['password'])
        ]);

        $message = Auth::user()->role === 'admin' ? 
            "Password for {$user->fullname} has been updated successfully." :
            "Your password has been updated successfully.";

        return redirect()->route('users.index')->with('success', $message);
    }
}
