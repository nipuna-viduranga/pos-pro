<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount('purchases')->orderBy('name')->paginate(20);
        return view('suppliers.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:191',
            'contact_person' => 'nullable|string|max:191',
            'phone'          => 'nullable|string|max:30',
            'email'          => 'nullable|email|max:191',
            'address'        => 'nullable|string',
        ]);
        Supplier::create($data);
        return back()->with('success', 'Supplier created.');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:191',
            'contact_person' => 'nullable|string|max:191',
            'phone'          => 'nullable|string|max:30',
            'email'          => 'nullable|email|max:191',
            'address'        => 'nullable|string',
        ]);
        $supplier->update($data);
        return back()->with('success', 'Supplier updated.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return back()->with('success', 'Supplier deleted.');
    }
}
