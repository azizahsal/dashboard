<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100">
    
    <div class="min-h-screen p-6">
        <div class="max-w-7xl mx-auto">
            
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-user-shield text-purple-600 mr-3"></i>
                    Admin Management Panel
                </h1>
                <p class="text-gray-600">Kelola role, user, dan akses sistem</p>
            </div>

            <!-- Alert -->
            <div id="alertBox" class="hidden mb-6 p-4 rounded-lg"></div>

            <!-- Tab Navigation -->
            <div class="bg-white rounded-t-2xl shadow-lg">
                <div class="flex border-b border-gray-200">
                    <button 
                        onclick="showTab('roles')" 
                        id="tab-roles"
                        class="flex-1 px-6 py-4 text-center font-semibold transition-colors duration-200 border-b-2 border-purple-600 text-purple-600"
                    >
                        <i class="fas fa-user-tag mr-2"></i>Role Management
                    </button>
                    <button 
                        onclick="showTab('users')" 
                        id="tab-users"
                        class="flex-1 px-6 py-4 text-center font-semibold transition-colors duration-200 border-b-2 border-transparent text-gray-500 hover:text-gray-700"
                    >
                        <i class="fas fa-users mr-2"></i>User Management
                    </button>
                </div>
            </div>

            <!-- TAB 1: ROLE MANAGEMENT -->
            <div id="content-roles" class="bg-white rounded-b-2xl shadow-lg p-6">
                
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-user-shield text-purple-600 mr-2"></i>
                        Kelola Role & Akses Menu
                    </h2>
                    <button 
                        onclick="openAddRoleModal()" 
                        class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-semibold px-6 py-3 rounded-lg shadow-lg transition-all duration-200"
                    >
                        <i class="fas fa-plus-circle mr-2"></i>Tambah Role Baru
                    </button>
                </div>

                <!-- Role Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($roles as $role)
                    <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border border-gray-100">
                        
                        <!-- Role Header -->
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">{{ $role->nama_role }}</h3>
                                <p class="text-sm text-gray-500">Role ID: {{ $role->id_role }}</p>
                            </div>
                            <div class="text-3xl">
                                @if($role->nama_role == 'Administrator')
                                    👑
                                @elseif($role->nama_role == 'Uploader')
                                    📤
                                @elseif($role->nama_role == 'BOD')
                                    🎯
                                @elseif($role->nama_role == 'Finance')
                                    💰
                                @elseif($role->nama_role == 'Marketing')
                                    📊
                                @elseif($role->nama_role == 'PPIC')
                                    🏭
                                @else
                                    👤
                                @endif
                            </div>
                        </div>

                        <!-- Permissions -->
                        <div class="mb-4 space-y-2">
                            <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                                <span class="text-sm font-semibold text-gray-700">
                                    <i class="fas fa-upload text-green-500 mr-1"></i>
                                    Can Upload
                                </span>
                                <span class="text-sm font-bold {{ $role->can_upload ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $role->can_upload ? 'YES' : 'NO' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                                <span class="text-sm font-semibold text-gray-700">
                                    <i class="fas fa-user-cog text-blue-500 mr-1"></i>
                                    Manage Access
                                </span>
                                <span class="text-sm font-bold {{ $role->can_manage_access ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $role->can_manage_access ? 'YES' : 'NO' }}
                                </span>
                            </div>
                        </div>

                        <!-- Menu Access List -->
                        <div class="mb-4">
                            <p class="text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-list text-purple-500 mr-1"></i>
                                Menu Access:
                            </p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($role->menu_access as $menu)
                                    <span class="px-3 py-1 bg-purple-100 text-purple-700 text-xs rounded-full font-medium">
                                        {{ ucfirst($menu) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        @if($role->nama_role != 'Administrator')
                        <div class="flex gap-2">
                            <button 
                                onclick="openEditRoleModal({{ $role->id_role }}, '{{ $role->nama_role }}', {{ json_encode($role->menu_access) }})"
                                class="flex-1 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-semibold py-2 rounded-lg transition-all duration-200"
                            >
                                <i class="fas fa-edit mr-2"></i>Edit
                            </button>
                            <button 
                                onclick="confirmDeleteRole({{ $role->id_role }}, '{{ $role->nama_role }}')"
                                class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-lg transition-all duration-200"
                            >
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        @else
                        <div class="w-full bg-gray-200 text-gray-500 font-semibold py-2 rounded-lg text-center">
                            <i class="fas fa-lock mr-2"></i>Protected Role
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- TAB 2: USER MANAGEMENT -->
            <div id="content-users" class="hidden bg-white rounded-b-2xl shadow-lg p-6">
                
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-users text-blue-600 mr-2"></i>
                        Kelola User
                    </h2>
                    <button 
                        onclick="openAddUserModal()" 
                        class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold px-6 py-3 rounded-lg shadow-lg transition-all duration-200"
                    >
                        <i class="fas fa-user-plus mr-2"></i>Tambah User Baru
                    </button>
                </div>

                <!-- Users Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-blue-600 to-purple-600 text-white">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold">No</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Username</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Role</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($users as $index => $user)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                            {{ strtoupper(substr($user->nama_user, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-800">{{ $user->nama_user }}</p>
                                            @if($user->id_user == Auth::id())
                                            <span class="text-xs text-blue-600 font-medium">(You)</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($user->role->nama_role == 'Administrator')
                                            bg-yellow-100 text-yellow-800
                                        @elseif($user->role->nama_role == 'BOD')
                                            bg-purple-100 text-purple-800
                                        @elseif($user->role->nama_role == 'Finance')
                                            bg-green-100 text-green-800
                                        @else
                                            bg-blue-100 text-blue-800
                                        @endif
                                    ">
                                        {{ $user->role->nama_role }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($user->is_active)
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                        <i class="fas fa-check-circle mr-1"></i>Active
                                    </span>
                                    @else
                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                        <i class="fas fa-times-circle mr-1"></i>Inactive
                                    </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        @if($user->id_user != Auth::id())
                                        <button 
                                            onclick="openEditUserRoleModal({{ $user->id_user }}, '{{ $user->nama_user }}', {{ $user->id_role }})"
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg text-sm transition-colors duration-200"
                                            title="Edit Role"
                                        >
                                            <i class="fas fa-user-edit"></i>
                                        </button>
                                        <button 
                                            onclick="openResetPasswordModal({{ $user->id_user }}, '{{ $user->nama_user }}')"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg text-sm transition-colors duration-200"
                                            title="Reset Password"
                                        >
                                            <i class="fas fa-key"></i>
                                        </button>
                                        <button 
                                            onclick="toggleUserStatus({{ $user->id_user }}, '{{ $user->nama_user }}', {{ $user->is_active ? 'true' : 'false' }})"
                                            class="bg-{{ $user->is_active ? 'orange' : 'green' }}-500 hover:bg-{{ $user->is_active ? 'orange' : 'green' }}-600 text-white px-3 py-2 rounded-lg text-sm transition-colors duration-200"
                                            title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}"
                                        >
                                            <i class="fas fa-power-off"></i>
                                        </button>
                                        <button 
                                            onclick="confirmDeleteUser({{ $user->id_user }}, '{{ $user->nama_user }}')"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg text-sm transition-colors duration-200"
                                            title="Delete User"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @else
                                        <span class="text-gray-400 text-sm italic">Current User</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- ========== MODAL: ADD ROLE ========== -->
    <div id="addRoleModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-8 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-plus-circle text-purple-600 mr-2"></i>
                    Tambah Role Baru
                </h2>
                <button onclick="closeAddRoleModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <form id="addRoleForm" onsubmit="addRole(event)">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Role</label>
                        <input 
                            type="text" 
                            id="add_role_name" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                            placeholder="Contoh: Manager, Supervisor"
                        >
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center p-4 bg-gray-50 rounded-lg cursor-pointer hover:bg-green-50">
                            <input type="checkbox" id="add_can_upload" class="w-5 h-5 text-green-600 rounded">
                            <span class="ml-3 text-gray-700 font-medium">Can Upload</span>
                        </label>
                        <label class="flex items-center p-4 bg-gray-50 rounded-lg cursor-pointer hover:bg-blue-50">
                            <input type="checkbox" id="add_can_manage" class="w-5 h-5 text-blue-600 rounded">
                            <span class="ml-3 text-gray-700 font-medium">Can Manage Access</span>
                        </label>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-700 mb-3">Menu Access (Pilih minimal 1):</p>
                        <div class="grid grid-cols-2 gap-4">
                            @foreach($availableMenus as $key => $label)
                            <label class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-purple-50 cursor-pointer">
                                <input 
                                    type="checkbox" 
                                    name="add_menu_access[]" 
                                    value="{{ $key }}"
                                    class="w-5 h-5 text-purple-600 rounded"
                                >
                                <span class="ml-3 text-gray-700 font-medium">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button 
                        type="submit"
                        class="flex-1 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-semibold py-3 rounded-lg"
                    >
                        <i class="fas fa-save mr-2"></i>Simpan Role
                    </button>
                    <button 
                        type="button"
                        onclick="closeAddRoleModal()"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 rounded-lg"
                    >
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========== MODAL: EDIT ROLE ========== -->
    <div id="editRoleModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-edit text-purple-600 mr-2"></i>
                    Edit Menu Access
                </h2>
                <button onclick="closeEditRoleModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <form id="editRoleForm" onsubmit="updateRoleAccess(event)">
                <input type="hidden" id="edit_role_id">
                
                <div class="mb-6">
                    <p class="text-lg font-semibold text-gray-700 mb-4">
                        Role: <span id="edit_role_name" class="text-purple-600"></span>
                    </p>
                    <p class="text-sm text-gray-600 mb-4">Pilih menu yang bisa diakses oleh role ini:</p>
                    
                    <div class="grid grid-cols-2 gap-4">
                        @foreach($availableMenus as $key => $label)
                        <label class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-purple-50 cursor-pointer">
                            <input 
                                type="checkbox" 
                                name="edit_menu_access[]" 
                                value="{{ $key }}"
                                class="w-5 h-5 text-purple-600 rounded"
                            >
                            <span class="ml-3 text-gray-700 font-medium">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex gap-3">
                    <button 
                        type="submit"
                        class="flex-1 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-semibold py-3 rounded-lg"
                    >
                        <i class="fas fa-save mr-2"></i>Save Changes
                    </button>
                    <button 
                        type="button"
                        onclick="closeEditRoleModal()"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 rounded-lg"
                    >
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========== MODAL: ADD USER ========== -->
    <div id="addUserModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-user-plus text-blue-600 mr-2"></i>
                    Tambah User Baru
                </h2>
                <button onclick="closeAddUserModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <form id="addUserForm" onsubmit="addUser(event)">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                        <input 
                            type="text" 
                            id="add_user_name" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="Masukkan username (harus unik)"
                        >
                        <p class="text-xs text-gray-500 mt-1">Username digunakan untuk login</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <input 
                            type="password" 
                            id="add_user_password" 
                            required
                            minlength="6"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="Minimal 6 karakter"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Role</label>
                        <select 
                            id="add_user_role" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="">Pilih Role</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->id_role }}">{{ $role->nama_role }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button 
                        type="submit"
                        class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold py-3 rounded-lg"
                    >
                        <i class="fas fa-save mr-2"></i>Simpan
                    </button>
                    <button 
                        type="button"
                        onclick="closeAddUserModal()"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 rounded-lg"
                    >
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========== MODAL: EDIT USER ROLE ========== -->
    <div id="editUserRoleModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-user-edit text-blue-600 mr-2"></i>
                    Edit Role User
                </h2>
                <button onclick="closeEditUserRoleModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <form id="editUserRoleForm" onsubmit="updateUserRole(event)">
                <input type="hidden" id="edit_user_id">
                
                <div class="mb-4">
                    <p class="text-gray-700 mb-2">User: <span id="edit_user_name" class="font-semibold text-blue-600"></span></p>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Role Baru</label>
                    <select 
                        id="edit_user_role" 
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    >
                        @foreach($roles as $role)
                        <option value="{{ $role->id_role }}">{{ $role->nama_role }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-3">
                    <button 
                        type="submit"
                        class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold py-3 rounded-lg"
                    >
                        <i class="fas fa-save mr-2"></i>Update
                    </button>
                    <button 
                        type="button"
                        onclick="closeEditUserRoleModal()"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 rounded-lg"
                    >
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========== MODAL: RESET PASSWORD ========== -->
    <div id="resetPasswordModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-key text-yellow-600 mr-2"></i>
                    Reset Password
                </h2>
                <button onclick="closeResetPasswordModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <form id="resetPasswordForm" onsubmit="resetPassword(event)">
                <input type="hidden" id="reset_user_id">
                
                <div class="mb-4">
                    <p class="text-gray-700 mb-2">User: <span id="reset_user_name" class="font-semibold text-yellow-600"></span></p>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password Baru</label>
                    <input 
                        type="password" 
                        id="new_password" 
                        required
                        minlength="6"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500"
                        placeholder="Minimal 6 karakter"
                    >
                </div>

                <div class="flex gap-3">
                    <button 
                        type="submit"
                        class="flex-1 bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white font-semibold py-3 rounded-lg"
                    >
                        <i class="fas fa-key mr-2"></i>Reset Password
                    </button>
                    <button 
                        type="button"
                        onclick="closeResetPasswordModal()"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 rounded-lg"
                    >
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ==================== TAB NAVIGATION ====================
        function showTab(tab) {
            // Update tab buttons
            const tabs = ['roles', 'users'];
            tabs.forEach(t => {
                const btn = document.getElementById(`tab-${t}`);
                const content = document.getElementById(`content-${t}`);
                
                if (t === tab) {
                    btn.classList.add('border-purple-600', 'text-purple-600');
                    btn.classList.remove('border-transparent', 'text-gray-500');
                    content.classList.remove('hidden');
                } else {
                    btn.classList.remove('border-purple-600', 'text-purple-600');
                    btn.classList.add('border-transparent', 'text-gray-500');
                    content.classList.add('hidden');
                }
            });
        }

        // ==================== UTILITY ====================
        function showAlert(message, type = 'success') {
            const alertBox = document.getElementById('alertBox');
            alertBox.className = `mb-6 p-4 rounded-lg ${type === 'success' ? 'bg-green-100 text-green-700 border-l-4 border-green-500' : 'bg-red-100 text-red-700 border-l-4 border-red-500'}`;
            alertBox.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>
                ${message}
            `;
            alertBox.classList.remove('hidden');
            
            setTimeout(() => {
                alertBox.classList.add('hidden');
            }, 5000);
        }

        // ==================== ROLE MANAGEMENT ====================
        
        function openAddRoleModal() {
            document.getElementById('addRoleForm').reset();
            document.getElementById('addRoleModal').classList.remove('hidden');
        }

        function closeAddRoleModal() {
            document.getElementById('addRoleModal').classList.add('hidden');
        }

        async function addRole(event) {
            event.preventDefault();

            const checkboxes = document.querySelectorAll('input[name="add_menu_access[]"]:checked');
            const menuAccess = Array.from(checkboxes).map(cb => cb.value);

            if (menuAccess.length === 0) {
                showAlert('Pilih minimal satu menu!', 'error');
                return;
            }

            const nameInput = document.getElementById('add_role_name');
            const uploadCheckbox = document.getElementById('add_can_upload');
            const manageCheckbox = document.getElementById('add_can_manage');

            if (!nameInput || !uploadCheckbox || !manageCheckbox) {
                showAlert('Form tidak lengkap. Silakan refresh halaman.', 'error');
                return;
            }

            const formData = {
                nama_role: nameInput.value,
                can_upload: uploadCheckbox.checked,
                can_manage_access: manageCheckbox.checked,
                menu_access: menuAccess
            };

            if (!formData.nama_role) {
                showAlert('Nama role harus diisi!', 'error');
                return;
            }

            try {
                const response = await fetch('/admin/roles', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                if (data.success) {
                    showAlert(data.message, 'success');
                    closeAddRoleModal();
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert(data.message || 'Gagal menambahkan role', 'error');
                }
            } catch (error) {
                showAlert('Terjadi kesalahan: ' + error.message, 'error');
                console.error('Error:', error);
            }
        }

        function openEditRoleModal(roleId, roleName, menuAccess) {
            document.getElementById('edit_role_id').value = roleId;
            document.getElementById('edit_role_name').textContent = roleName;
            
            // Uncheck all first
            document.querySelectorAll('input[name="edit_menu_access[]"]').forEach(checkbox => {
                checkbox.checked = false;
            });
            
            // Check current access
            if (Array.isArray(menuAccess)) {
                menuAccess.forEach(menu => {
                    const checkbox = document.querySelector(`input[name="edit_menu_access[]"][value="${menu}"]`);
                    if (checkbox) checkbox.checked = true;
                });
            }
            
            document.getElementById('editRoleModal').classList.remove('hidden');
        }

        function closeEditRoleModal() {
            document.getElementById('editRoleModal').classList.add('hidden');
        }

        async function updateRoleAccess(event) {
            event.preventDefault();
            
            const roleId = document.getElementById('edit_role_id').value;
            const checkboxes = document.querySelectorAll('input[name="edit_menu_access[]"]:checked');
            const menuAccess = Array.from(checkboxes).map(cb => cb.value);
            
            if (menuAccess.length === 0) {
                showAlert('Pilih minimal satu menu!', 'error');
                return;
            }

            try {
                const response = await fetch(`/admin/role-access/${roleId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ menu_access: menuAccess })
                });

                const data = await response.json();

                if (data.success) {
                    showAlert(data.message, 'success');
                    closeEditRoleModal();
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert('Gagal update access', 'error');
                }
            } catch (error) {
                showAlert('Terjadi kesalahan', 'error');
            }
        }

        function confirmDeleteRole(roleId, roleName) {
            if (confirm(`Apakah Anda yakin ingin menghapus role "${roleName}"?`)) {
                deleteRole(roleId);
            }
        }

        async function deleteRole(roleId) {
            try {
                const response = await fetch(`/admin/roles/${roleId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const data = await response.json();

                if (data.success) {
                    showAlert(data.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert(data.message || 'Gagal menghapus role', 'error');
                }
            } catch (error) {
                showAlert('Terjadi kesalahan: ' + error.message, 'error');
            }
        }

        // ==================== USER MANAGEMENT ====================
        
        function openAddUserModal() {
            document.getElementById('addUserForm').reset();
            document.getElementById('addUserModal').classList.remove('hidden');
        }

        function closeAddUserModal() {
            document.getElementById('addUserModal').classList.add('hidden');
        }

        async function addUser(event) {
            event.preventDefault();

            // Null check untuk semua input
            const nameInput = document.getElementById('add_user_name');
            const passwordInput = document.getElementById('add_user_password');
            const roleInput = document.getElementById('add_user_role');

            if (!nameInput || !passwordInput || !roleInput) {
                showAlert('Form tidak lengkap. Silakan refresh halaman.', 'error');
                return;
            }

            const formData = {
                nama_user: nameInput.value,
                password: passwordInput.value,
                id_role: roleInput.value,
            };

            // Validasi input kosong
            if (!formData.nama_user || !formData.password || !formData.id_role) {
                showAlert('Semua field harus diisi!', 'error');
                return;
            }

            try {
                const response = await fetch('/admin/users', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                if (data.success) {
                    showAlert(data.message, 'success');
                    closeAddUserModal();
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert(data.message || 'Gagal menambahkan user', 'error');
                }
            } catch (error) {
                showAlert('Terjadi kesalahan: ' + error.message, 'error');
                console.error('Error:', error);
            }
        }

        function openEditUserRoleModal(userId, userName, currentRoleId) {
            document.getElementById('edit_user_id').value = userId;
            document.getElementById('edit_user_name').textContent = userName;
            document.getElementById('edit_user_role').value = currentRoleId;
            document.getElementById('editUserRoleModal').classList.remove('hidden');
        }

        function closeEditUserRoleModal() {
            document.getElementById('editUserRoleModal').classList.add('hidden');
        }

        async function updateUserRole(event) {
            event.preventDefault();

            const userIdInput = document.getElementById('edit_user_id');
            const roleSelect = document.getElementById('edit_user_role');

            if (!userIdInput || !roleSelect) {
                showAlert('Form tidak lengkap. Silakan refresh halaman.', 'error');
                return;
            }

            const userId = userIdInput.value;
            const newRoleId = roleSelect.value;

            if (!userId || !newRoleId) {
                showAlert('Data tidak valid!', 'error');
                return;
            }

            try {
                const response = await fetch(`/admin/users/${userId}/role`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ id_role: newRoleId })
                });

                const data = await response.json();

                if (data.success) {
                    showAlert(data.message, 'success');
                    closeEditUserRoleModal();
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert(data.message || 'Gagal mengubah role', 'error');
                }
            } catch (error) {
                showAlert('Terjadi kesalahan: ' + error.message, 'error');
                console.error('Error:', error);
            }
        }

        function openResetPasswordModal(userId, userName) {
            document.getElementById('reset_user_id').value = userId;
            document.getElementById('reset_user_name').textContent = userName;
            document.getElementById('new_password').value = '';
            document.getElementById('resetPasswordModal').classList.remove('hidden');
        }

        function closeResetPasswordModal() {
            document.getElementById('resetPasswordModal').classList.add('hidden');
        }

        async function resetPassword(event) {
            event.preventDefault();

            const userIdInput = document.getElementById('reset_user_id');
            const passwordInput = document.getElementById('new_password');

            if (!userIdInput || !passwordInput) {
                showAlert('Form tidak lengkap. Silakan refresh halaman.', 'error');
                return;
            }

            const userId = userIdInput.value;
            const newPassword = passwordInput.value;

            if (!userId || !newPassword) {
                showAlert('Data tidak valid!', 'error');
                return;
            }

            if (newPassword.length < 6) {
                showAlert('Password minimal 6 karakter!', 'error');
                return;
            }

            try {
                const response = await fetch(`/admin/users/${userId}/password`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ new_password: newPassword })
                });

                const data = await response.json();

                if (data.success) {
                    showAlert(data.message, 'success');
                    closeResetPasswordModal();
                } else {
                    showAlert(data.message || 'Gagal reset password', 'error');
                }
            } catch (error) {
                showAlert('Terjadi kesalahan: ' + error.message, 'error');
                console.error('Error:', error);
            }
        }

        function confirmDeleteUser(userId, userName) {
            if (confirm(`Apakah Anda yakin ingin menghapus user "${userName}"?`)) {
                deleteUser(userId);
            }
        }

        async function toggleUserStatus(userId, userName, currentStatus) {
            const action = currentStatus ? 'menonaktifkan' : 'mengaktifkan';
            if (!confirm(`Apakah Anda yakin ingin ${action} user "${userName}"?`)) {
                return;
            }

            try {
                const response = await fetch(`/admin/users/${userId}/status`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ is_active: !currentStatus })
                });

                const data = await response.json();

                if (data.success) {
                    showAlert(data.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert(data.message || 'Gagal mengubah status user', 'error');
                }
            } catch (error) {
                showAlert('Terjadi kesalahan: ' + error.message, 'error');
                console.error('Error:', error);
            }
        }

        async function deleteUser(userId) {
            try {
                const response = await fetch(`/admin/users/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const data = await response.json();

                if (data.success) {
                    showAlert(data.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert(data.message || 'Gagal menghapus user', 'error');
                }
            } catch (error) {
                showAlert('Terjadi kesalahan: ' + error.message, 'error');
            }
        }
    </script>
</body>
</html>