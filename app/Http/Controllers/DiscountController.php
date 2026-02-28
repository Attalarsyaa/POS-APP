<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DiscountController extends Controller
{
    public function index()
    {
        $discounts = Discount::paginate(10);
        $activeCount = Discount::where('is_active', true)->count();
        $expiredCount = Discount::where('end_date', '<', now())->count();

        return view('discounts.index', compact('discounts', 'activeCount', 'expiredCount'));
    }

    public function create()
    {
        $products = Product::all();
        $categories = Category::all();

        return view('discounts.create', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:discounts,code',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|numeric|min:1',
            'applicable_to' => 'required|in:all,category,product',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'products' => 'nullable|array|required_if:applicable_to,product',
            'categories' => 'nullable|array|required_if:applicable_to,category',
            'is_active' => 'nullable|boolean',
        ]);

        $discount = Discount::create($validated);

        if ($validated['applicable_to'] === 'product' && isset($validated['products'])) {
            $discount->products()->sync($validated['products']);
        }

        if ($validated['applicable_to'] === 'category' && isset($validated['categories'])) {
            $discount->categories()->sync($validated['categories']);
        }

        return redirect()->route('discounts.show', $discount)->with('success', 'Diskon berhasil dibuat');
    }

    public function show(Discount $discount)
    {
        return view('discounts.show', compact('discount'));
    }

    public function edit(Discount $discount)
    {
        $products = Product::all();
        $categories = Category::all();

        return view('discounts.edit', compact('discount', 'products', 'categories'));
    }

    public function update(Request $request, Discount $discount)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:discounts,code,' . $discount->id,
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|numeric|min:1',
            'applicable_to' => 'required|in:all,category,product',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'products' => 'nullable|array|required_if:applicable_to,product',
            'categories' => 'nullable|array|required_if:applicable_to,category',
            'is_active' => 'nullable|boolean',
        ]);

        $discount->update($validated);

        if ($validated['applicable_to'] === 'product') {
            $discount->products()->sync($validated['products'] ?? []);
        } else {
            $discount->products()->detach();
        }

        if ($validated['applicable_to'] === 'category') {
            $discount->categories()->sync($validated['categories'] ?? []);
        } else {
            $discount->categories()->detach();
        }

        return redirect()->route('discounts.show', $discount)->with('success', 'Diskon berhasil diperbarui');
    }

    public function destroy(Discount $discount)
    {
        $discount->delete();
        return redirect()->route('discounts.index')->with('success', 'Diskon berhasil dihapus');
    }

    public function toggleActive(Discount $discount)
    {
        $discount->update(['is_active' => !$discount->is_active]);
        
        $status = $discount->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Diskon berhasil $status");
    }

    public function available()
    {
        // Get all available discounts for API
        $discounts = Discount::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->where(function ($query) {
                $query->whereNull('usage_limit')
                    ->orWhereRaw('usage_count < usage_limit');
            })
            ->get();

        return response()->json($discounts);
    }
}
