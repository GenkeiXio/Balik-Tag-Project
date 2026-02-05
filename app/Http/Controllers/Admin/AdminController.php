<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Show all admins
     */
    public function index()
    {
        $admins = Admin::all();
        return view('admin.admins', compact('admins'));
    }

    /**
     * Store new admin
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:admins,email',
            'password' => 'required|min:6',
            'role'     => 'required',
        ]);

        Admin::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status'   => 'active',
        ]);

        return back()->with('success', 'New admin added successfully!');
    }

    /**
     * Activate / Deactivate admin
     */
    public function toggleStatus($id)
    {
        $admin = Admin::findOrFail($id);

        // Prevent self-deactivation
        if ($admin->admin_id == auth('admin')->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $admin->status = $admin->status === 'active'
            ? 'inactive'
            : 'active';

        $admin->save();

        return back()->with('success', 'Admin status updated.');
    }

    /**
     * Reset admin password
     */
    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'new_password' => 'required|min:6',
        ]);

        $admin = Admin::findOrFail($id);

        if ($admin->admin_id == auth('admin')->id()) {
            return back()->with('error', 'You cannot reset your own password.');
        }

        $admin->password = Hash::make($request->new_password);
        $admin->save();

        return back()->with('success', 'Password reset successfully!');
    }
}
