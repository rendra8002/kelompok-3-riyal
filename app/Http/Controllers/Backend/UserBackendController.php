<?php

namespace App\Http\Controllers\Backend;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class UserBackendController extends Controller
{
    /**
     * Toggle user status.
     */
    public function toggleStatus(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan']);
        }

        if ($user->role === 'superadmin') {
            return response()->json(['success' => false, 'message' => 'Status superadmin tidak bisa diubah']);
        }

        $user->status = $request->status;
        $user->save();

        return response()->json(['success' => true]);
    }

    /**
     * Display list of users.
     */
    public function index()
    {
        $datauser = User::all();
        return view('pages.backend.user.index', compact('datauser'));
    }

    /**
     * Show create user form.
     */
    public function create()
    {
        return view('pages.backend.user.create');
    }

    /**
     * Store new user.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'photo' => 'nullable|image',
        ]);

        $validatedData['password'] = bcrypt($validatedData['password']);

        if ($request->hasFile('photo')) {
            $validatedData['photo'] = $request->file('photo')->store('images_user', 'public');
        }

        User::create($validatedData);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Show edit form.
     */
    public function edit(string $id)
    {
        $datauser = User::find($id);

        if (!$datauser) {
            return redirect()->route('user.index')->with('error', 'User tidak ditemukan.');
        }

        session(['last_edited_user_id' => $id]);
        return view('pages.backend.user.edit', compact('datauser'));
    }

    /**
     * Update existing user.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->all());

        $datauser = User::find($id);

        if (!$datauser) {
            return redirect()->route('user.index')->with('error', 'User tidak ditemukan.');
        }

        if ($datauser->role === 'superadmin') {
            return redirect()->route('user.index')->with('error', 'Superadmin tidak bisa diubah.');
        }

        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'photo' => 'nullable|image',
        ]);

        $datauser->username = $request->username;
        $datauser->email = $request->email;

        if ($request->filled('password')) {
            $datauser->password = bcrypt($request->password);
        }

        if ($request->hasFile('photo')) {
            if ($datauser->photo && Storage::disk('public')->exists($datauser->photo)) {
                Storage::disk('public')->delete($datauser->photo);
            }
            $datauser->photo = $request->file('photo')->store('images_user', 'public');
        }

        $datauser->save();

        return redirect()->route('user.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Delete user.
     */
    public function destroy($id)
    {
        $datauser = User::find($id);

        if (!$datauser) {
            return redirect()->route('user.index')->with('error', 'User tidak ditemukan.');
        }

        if ($datauser->role === 'superadmin') {
            return redirect()->route('user.index')->with('error', 'Superadmin tidak bisa dihapus.');
        }

        if ($datauser->photo && Storage::disk('public')->exists($datauser->photo)) {
            Storage::disk('public')->delete($datauser->photo);
        }

        $datauser->delete();

        return redirect()->route('user.index')->with('success', 'User berhasil dihapus.');
    }
}