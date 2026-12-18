<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');

        $customers = User::where('role', 'customer')
            ->withCount('orders')
            ->withSum(['orders as total_spent' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'total')
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            }))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'suspended', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'search', 'status'));
    }

    public function show(User $customer)
    {
        abort_unless($customer->isCustomer(), 404);

        $customer->load(['addresses', 'orders.items']);
        $totalSpent = (float) $customer->orders()->where('status', '!=', 'cancelled')->sum('total');

        return view('admin.customers.show', compact('customer', 'totalSpent'));
    }

    public function toggleStatus(User $customer)
    {
        abort_unless($customer->isCustomer(), 404);

        $customer->update(['is_active' => ! $customer->is_active]);
        $state = $customer->is_active ? 'activated' : 'suspended';

        return back()->with('success', "Customer account {$customer->name} has been {$state}.");
    }
}
