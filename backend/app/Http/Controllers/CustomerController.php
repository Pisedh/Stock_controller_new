<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function index()
    {
        return response()->json(User::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'username'       => 'required|string|max:255|unique:users',
            'email'          => 'required|email|unique:users',
            'role'           => 'required|in:admin,user',
            'store'          => 'required|string|max:255',
            'store_password' => 'required|string|min:4',
        ]);

        $user = User::create([
            'name'           => $request->name,
            'username'       => $request->username,
            'email'          => $request->email,
            'role'           => $request->role,
            'store'          => $request->store,
            'store_password' => Hash::make($request->store_password),
        ]);

        return response()->json($user, 201);
    }

    public function show(User $customer)
    {
        return response()->json($customer);
    }

    public function update(Request $request, User $customer)
    {
        $request->validate([
            'name'     => 'sometimes|string|max:255',
            'username' => 'sometimes|string|max:255|unique:users,username,' . $customer->id,
            'email'    => 'sometimes|email|unique:users,email,' . $customer->id,
            'role'     => 'sometimes|in:admin,user',
            'store'    => 'sometimes|string|max:255',
        ]);

        $data = $request->only(['name', 'username', 'email', 'role', 'store']);

        if ($request->filled('store_password')) {
            $data['store_password'] = Hash::make($request->store_password);
        }

        $customer->update($data);
        return response()->json($customer);
    }

    public function destroy(User $customer)
    {
        $customer->delete();
        return response()->json(['message' => 'User deleted.']);
    }
}
