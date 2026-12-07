<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerManagementController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::where('role', 'customer')
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%")->orWhere('email', 'like', "%{$request->search}%"))
            ->withCount('orders')
            ->latest()
            ->paginate(15);

        return response()->json(['data' => $customers]);
    }

    public function show(User $user)
    {
        return response()->json(['data' => $user->load(['orders' => fn($q) => $q->latest()->take(5), 'addresses'])]);
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return response()->json(['data' => $user, 'message' => $user->is_active ? 'Activated.' : 'Deactivated.']);
    }
}
