<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;

class RoleAccessController extends Controller
{
    /**
     * Tampilkan halaman manage access (Admin only)
     */
    public function index()
    {
        // Cek apakah user login
        if (!Auth()->check()) {
            return redirect()->route('login');
        }

        // Cek apakah user punya akses manage
        if (!Auth()->user()->canManageAccess()) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini');
        }

        $roles = Role::all();
        $users = User::with('role')->orderBy('created_at', 'desc')->get();
        
        // ✅ SESUAIKAN dengan menu yang ada di route
        $availableMenus = [
            'dashboard' => 'Dashboard Home',
            'sales' => 'Sales',
            'production' => 'Production',
            'inventory' => 'Inventory',
            'daily'     => 'Daily',
        ];

        return view('admin.role-access', compact('roles', 'availableMenus', 'users'));
    }

    // ==================== ROLE MANAGEMENT ====================
    
    /**
     * Update akses menu untuk role tertentu
     */
    public function updateAccess(Request $request, $id)
    {
        if (!Auth()->check()) {
            return response()->json(['error' => 'Unauthorized', 'success' => false], 401);
        }

        if (!Auth()->user()->canManageAccess()) {
            return response()->json(['error' => 'Unauthorized', 'success' => false], 403);
        }

        $role = Role::findOrFail($id);

        // ✅ Tambahkan validasi: tidak bisa edit Administrator
        if ($role->nama_role === 'Administrator') {
            return response()->json([
                'success' => false,
                'message' => 'Role Administrator tidak dapat diubah'
            ], 403);
        }

        $request->validate([
            'menu_access' => 'required|array|min:1',
            'menu_access.*' => 'string|in:dashboard,sales,production,inventory,daily',
        ]);

        $role->menu_access = $request->menu_access;
        $role->save();

        return response()->json([
            'success' => true,
            'message' => 'Akses menu untuk role ' . $role->nama_role . ' berhasil diupdate'
        ]);
    }

    /**
     * Tambah role baru
     */
    public function storeRole(Request $request)
    {
        if (!Auth::check() || !Auth::user()->canManageAccess()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'nama_role' => 'required|string|max:255|unique:tb_role,nama_role', // ✅ CHANGED
            'can_upload' => 'required|boolean',
            'can_manage_access' => 'required|boolean',
            'menu_access' => 'required|array|min:1',
            'menu_access.*' => 'string|in:dashboard,sales,production,inventory,daily',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $role = Role::create([
                'nama_role' => $request->nama_role,
                'can_upload' => $request->can_upload,
                'can_manage_access' => $request->can_manage_access,
                'menu_access' => $request->menu_access,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil ditambahkan',
                'data' => $role
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan role: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus role
     */
    public function deleteRole($id)
    {
        if (!Auth::check() || !Auth::user()->canManageAccess()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $role = Role::findOrFail($id);

            // Tidak bisa hapus Administrator
            if ($role->nama_role === 'Administrator') {
                return response()->json([
                    'success' => false,
                    'message' => 'Role Administrator tidak dapat dihapus'
                ], 403);
            }

            // Cek apakah ada user yang menggunakan role ini
            $userCount = User::where('id_role', $id)->count();
            if ($userCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus role yang masih digunakan oleh ' . $userCount . ' user'
                ], 400);
            }

            $roleName = $role->nama_role;
            $role->delete();

            return response()->json([
                'success' => true,
                'message' => 'Role ' . $roleName . ' berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus role: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==================== USER MANAGEMENT ====================
    
    /**
     * Tambah user baru
     */
    public function storeUser(Request $request)
    {
        // ✅ TAMBAHKAN LOG
        \Log::info('Request data:', $request->all());

        if (!Auth::check() || !Auth::user()->canManageAccess()) {
            \Log::error('Unauthorized access attempt');
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'nama_user' => 'required|string|max:255|unique:tb_user,nama_user', // ✅ CHANGED
            'password' => 'required|string|min:6',
            'id_role' => 'required|exists:tb_role,id_role', // ✅ CHANGED
        ]);

        if ($validator->fails()) {
            \Log::error('Validation failed:', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::create([
                'nama_user' => $request->nama_user,
                'password' => Hash::make($request->password),
                'id_role' => $request->id_role,
                'is_active' => true,
            ]);

            \Log::info('User created successfully:', ['user_id' => $user->id_user]);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil ditambahkan',
                'data' => $user->load('role')
            ]);

        } catch (\Exception $e) {
            \Log::error('Error creating user: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan user: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update role user
     */
    public function updateUserRole(Request $request, $id)
    {
        if (!Auth::check() || !Auth::user()->canManageAccess()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'id_role' => 'required|exists:tb_role,id_role', // ✅ CHANGED
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::findOrFail($id);

            // Cek apakah user yang mau diubah adalah diri sendiri
            if ($user->id_user == Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak bisa mengubah role diri sendiri'
                ], 403);
            }

            $user->id_role = $request->id_role;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Role user berhasil diubah',
                'data' => $user->load('role')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah role: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reset password user
     */
    public function resetPassword(Request $request, $id)
    {
        if (!Auth::check() || !Auth::user()->canManageAccess()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'new_password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Password minimal 6 karakter',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::findOrFail($id);

            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil direset untuk user: ' . $user->nama_user
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal reset password: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle user active status
     */
    public function toggleUserStatus(Request $request, $id)
    {
        if (!Auth::check() || !Auth::user()->canManageAccess()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::findOrFail($id);

            // Cek apakah user yang mau diubah adalah diri sendiri
            if ($user->id_user == Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak bisa mengubah status akun diri sendiri'
                ], 403);
            }

            $user->is_active = $request->is_active;
            $user->save();

            $status = $request->is_active ? 'diaktifkan' : 'dinonaktifkan';

            return response()->json([
                'success' => true,
                'message' => 'User ' . $user->nama_user . ' berhasil ' . $status
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete user
     */
    public function deleteUser($id)
    {
        if (!Auth::check() || !Auth::user()->canManageAccess()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $user = User::findOrFail($id);

            // Cek apakah user yang mau dihapus adalah diri sendiri
            if ($user->id_user == Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak bisa menghapus akun diri sendiri'
                ], 403);
            }

            $userName = $user->nama_user;
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User ' . $userName . ' berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus user: ' . $e->getMessage()
            ], 500);
        }
    }
}