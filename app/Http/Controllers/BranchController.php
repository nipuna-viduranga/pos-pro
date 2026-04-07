<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Setting;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::withCount('users', 'sales')->get();
        return view('branches.index', compact('branches'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:191',
            'address'   => 'nullable|string',
            'phone'     => 'nullable|string|max:30',
            'email'     => 'nullable|email|max:191',
            'is_active' => 'boolean',
        ]);
        Branch::create($data);
        return back()->with('success', 'Branch created successfully.');
    }

    public function update(Request $request, Branch $branch)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:191',
            'address'   => 'nullable|string',
            'phone'     => 'nullable|string|max:30',
            'email'     => 'nullable|email|max:191',
            'is_active' => 'boolean',
        ]);
        $branch->update($data);
        return back()->with('success', 'Branch updated successfully.');
    }

    public function destroy(Branch $branch)
    {
        if ($branch->users()->count() > 0) {
            return back()->withErrors(['error' => 'Cannot delete branch with assigned users.']);
        }
        $branch->delete();
        return back()->with('success', 'Branch deleted.');
    }

    public function settings(Branch $branch)
    {
        $settings = Setting::where('branch_id', $branch->id)->get()->keyBy('key');
        return view('branches.settings', compact('branch', 'settings'));
    }

    public function updateSettings(Request $request, Branch $branch)
    {
        $data = $request->validate([
            'shop_name'      => 'nullable|string|max:191',
            'shop_address'   => 'nullable|string',
            'footer_message' => 'nullable|string',
            'tax_rate'       => 'nullable|numeric|min:0|max:100',
            'currency'       => 'nullable|string|max:10',
            'show_tax'       => 'boolean',
            'shop_logo'      => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('shop_logo')) {
            $logoPath = $request->file('shop_logo')->store('logos', 'public');
            Setting::set('shop_logo', $logoPath, $branch->id);
        }

        // Remove shop_logo from loop to avoid overwriting with path string
        $settings = collect($data)->except('shop_logo')->toArray();

        foreach ($settings as $key => $value) {
            Setting::set($key, $value, $branch->id);
        }

        return back()->with('success', 'Branch settings updated successfully.');
    }
}
