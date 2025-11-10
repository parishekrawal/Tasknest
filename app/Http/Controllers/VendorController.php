<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $query = Vendor::where('status', 'active');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('description', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $vendors = $query->orderByDesc('promotion_priority')->latest()->paginate(10);

        $categories = Vendor::select('category')->distinct()->pluck('category');
        $cities = Vendor::select('city')->distinct()->pluck('city');

        return view('vendors.index', compact('vendors', 'categories', 'cities'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'custom_category' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'city' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'rating' => 'nullable|numeric|min:0|max:5',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();

        if ($request->category === 'other' && !empty($request->custom_category)) {
            $data['category'] = $request->custom_category;
        }

        unset($data['custom_category']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('vendors', 'public');
        }

        Vendor::create($data);

        return redirect()->route('vendors.index')->with('success', 'Vendor added successfully!');
    }

    public function show(Vendor $vendor)
    {
        return view('vendors.show', compact('vendor'));
    }

    public function edit(string $id)
    {
        $vendor = Vendor::findOrFail($id);

        if ($vendor->user_id !== Auth::id()) {
            return redirect()->route('vendors.index')->with('error', 'You are not authorized to edit this vendor.');
        }

        return view('vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'city' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'rating' => 'nullable|integer|between:1,5',
            'address' => 'nullable|string|max:255',
        ]);

        $vendor->update($request->only(['name', 'category', 'phone', 'email', 'city', 'description', 'rating', 'address']));

        if ($request->hasFile('image')) {
            $vendor->image = $request->file('image')->store('vendors', 'public');
            $vendor->save();
        }

        return redirect()->route('vendors.index')->with('success', 'Vendor updated successfully.');
    }

    public function destroy(Vendor $vendor)
    {
        if ($vendor->user_id !== Auth::id()) {
            return redirect()->route('vendors.index')->with('error', 'You are not authorized to delete this vendor.');
        }

        $vendor->delete();

        return redirect()->route('vendors.index')->with('success', 'Vendor deleted successfully!');
    }

    public function promote(Vendor $vendor)
    {
        $plans = [
            ['name' => 'Basic', 'days' => 7, 'price' => 0,'color' => 'gray'],
            ['name' => 'Premium', 'days' => 30, 'price' => 499,'color' => 'indigo'],
            ['name' => 'Gold', 'days' => 90, 'price' => 999,'color' => 'yellow',],
        ];

        return view('vendors.promote', compact('vendor', 'plans'));
    }

    public function promoteStore(Request $request,Vendor $vendor)
    {
        $request->validate([
            'plan' => 'required|string'
        ]);

        $plan = $request->input('plan');
        $duration = match($plan) {
            'Basic' => 7,
            'Premium' => 30,
            'Gold' => 90,
            default => 0
        };

        $vendor->update([
            'is_featured' => $plan !== 'Basic',
            'promotion_plan' => $plan,
            'promotion_start' => now(),
            'promotion_end' => now()->addDays($duration),
            'promotion_priority' => $plan === 'Gold' ? 3 : ($plan === 'Premium' ? 2 : 1),
        ]);

        return redirect()->route('vendors.index')->with('success', 'Vendor promoted successfully!');
    }
}