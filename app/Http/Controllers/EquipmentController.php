<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Category;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index()
    {
        $equipment = Equipment::with('category')->paginate(15);
        return view('equipment.index', compact('equipment'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('equipment.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'quantity' => 'required|integer|min:1',
            'location' => 'nullable|string',
            'condition_percentage' => 'nullable|numeric|between:0,100',
            'status' => 'required|in:active,inactive,maintenance',
        ]);

        $validated['available_quantity'] = $validated['quantity'];
        Equipment::create($validated);

        logActivity('create', 'Equipment', null, 'Membuat alat baru: ' . $validated['name']);

        return redirect()->route('equipment.index')->with('success', 'Alat berhasil dibuat.');
    }

    public function show(Equipment $equipment)
    {
        $equipment->load('category', 'loans');
        return view('equipment.show', compact('equipment'));
    }

    public function edit(Equipment $equipment)
    {
        $categories = Category::all();
        return view('equipment.edit', compact('equipment', 'categories'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'quantity' => 'required|integer|min:1',
            'location' => 'nullable|string',
            'condition_percentage' => 'nullable|numeric|between:0,100',
            'status' => 'required|in:active,inactive,maintenance',
        ]);

        $equipment->update($validated);

        logActivity('update', 'Equipment', $equipment->id, 'Mengupdate alat: ' . $equipment->name);

        return redirect()->route('equipment.index')->with('success', 'Alat berhasil diupdate.');
    }

    public function destroy(Equipment $equipment)
    {
        if ($equipment->loans()->where('status', '!=', 'returned')->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus alat yang sedang dipinjam.');
        }

        $equipment->delete();

        logActivity('delete', 'Equipment', $equipment->id, 'Menghapus alat: ' . $equipment->name);

        return redirect()->route('equipment.index')->with('success', 'Alat berhasil dihapus.');
    }

    public function publicList()
    {
        $equipment = Equipment::with('category')
            ->where('status', 'active')
            ->paginate(12);

        return view('equipment.public-list', compact('equipment'));
    }
}
