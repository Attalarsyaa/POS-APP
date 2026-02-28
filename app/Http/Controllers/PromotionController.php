<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::paginate(10);
        $activeCount = Promotion::where('is_active', true)->count();

        return view('promotions.index', compact('promotions', 'activeCount'));
    }

    public function create()
    {
        $products = Product::all();
        $categories = Category::all();

        return view('promotions.create', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:buy_one_get_one,bundle,quantity_discount,seasonal',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'products' => 'nullable|array',
            'discount_values' => 'nullable|array',
            'discount_types' => 'nullable|array',
            'is_active' => 'nullable|boolean',
        ]);

        $promotion = Promotion::create($validated);

        if (isset($validated['products'])) {
            $pivotData = [];
            foreach ($validated['products'] as $key => $productId) {
                $pivotData[$productId] = [
                    'discount_value' => $validated['discount_values'][$key] ?? 0,
                    'discount_type' => $validated['discount_types'][$key] ?? 'percentage',
                ];
            }
            $promotion->products()->attach($pivotData);
        }

        return redirect()->route('promotions.show', $promotion)->with('success', 'Promosi berhasil dibuat');
    }

    public function show(Promotion $promotion)
    {
        return view('promotions.show', compact('promotion'));
    }

    public function edit(Promotion $promotion)
    {
        $products = Product::all();
        $categories = Category::all();

        return view('promotions.edit', compact('promotion', 'products', 'categories'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:buy_one_get_one,bundle,quantity_discount,seasonal',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'products' => 'nullable|array',
            'discount_values' => 'nullable|array',
            'discount_types' => 'nullable|array',
            'is_active' => 'nullable|boolean',
        ]);

        $promotion->update($validated);

        if (isset($validated['products'])) {
            $pivotData = [];
            foreach ($validated['products'] as $key => $productId) {
                $pivotData[$productId] = [
                    'discount_value' => $validated['discount_values'][$key] ?? 0,
                    'discount_type' => $validated['discount_types'][$key] ?? 'percentage',
                ];
            }
            $promotion->products()->sync($pivotData);
        } else {
            $promotion->products()->detach();
        }

        return redirect()->route('promotions.show', $promotion)->with('success', 'Promosi berhasil diperbarui');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();
        return redirect()->route('promotions.index')->with('success', 'Promosi berhasil dihapus');
    }

    public function toggleActive(Promotion $promotion)
    {
        $promotion->update(['is_active' => !$promotion->is_active]);
        
        $status = $promotion->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Promosi berhasil $status");
    }
}
