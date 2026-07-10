<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function welcome()
    {
        $countries = Country::where('status', 1)->latest()->get();
        return view('welcome', compact('countries'));
    }

    public function index(Request $request)
    {
        $query = Country::query();

        if ($request->search) {
            $query->where('country_name', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('country_code', 'LIKE', '%' . $request->search . '%');
        }

        $countries = $query->orderBy('id', 'desc')->paginate(10);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('countries.partials.table', compact('countries'))->render(),
                'pagination' => (string) $countries->links(),
                'total' => $countries->total()
            ]);
        }

        return view('countries.index', compact('countries'));
    }

    public function search(Request $request)
    {
        $query = $request->get('query', '');
        $countries = Country::where('country_name', 'LIKE', "%{$query}%")
            ->orWhere('country_code', 'LIKE', "%{$query}%")
            ->limit(10)
            ->get();

        return response()->json($countries);
    }

    public function create()
    {
        return view('countries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'country_name' => 'required|string|max:100',
            'country_code' => 'required|string|max:5',
            'flag' => 'required|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'status' => 'nullable|boolean'
        ]);

        $flagName = null;
        if ($request->hasFile('flag')) {
            $flagName = time() . '_' . preg_replace('/[^a-zA-Z0-9.]/', '', $request->flag->getClientOriginalName());
            $request->flag->move(public_path('flags'), $flagName);
        }

        Country::create([
            'country_name' => $request->country_name,
            'country_code' => strtoupper($request->country_code),
            'flag' => $flagName,
            'status' => $request->status ?? 1
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => '✅ Country added successfully!'
            ]);
        }

        return redirect()->route('countries.index')->with('success', '✅ Country added successfully!');
    }

    public function edit($id)
    {
        $country = Country::findOrFail($id);
        return view('countries.edit', compact('country'));
    }

    public function update(Request $request, $id)
    {
        $country = Country::findOrFail($id);

        $request->validate([
            'country_name' => 'required|string|max:100',
            'country_code' => 'required|string|max:5',
            'flag' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'status' => 'nullable|boolean'
        ]);

        $flagName = $country->flag;

        if ($request->hasFile('flag')) {
            if ($flagName && file_exists(public_path('flags/' . $flagName))) {
                unlink(public_path('flags/' . $flagName));
            }
            $flagName = time() . '_' . preg_replace('/[^a-zA-Z0-9.]/', '', $request->flag->getClientOriginalName());
            $request->flag->move(public_path('flags'), $flagName);
        }

        $country->update([
            'country_name' => $request->country_name,
            'country_code' => strtoupper($request->country_code),
            'flag' => $flagName,
            'status' => $request->status ?? 1
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => '✅ Country updated successfully!'
            ]);
        }

        return redirect()->route('countries.index')->with('success', '✅ Country updated successfully!');
    }

    public function destroy($id)
    {
        $country = Country::findOrFail($id);

        if ($country->flag && file_exists(public_path('flags/' . $country->flag))) {
            unlink(public_path('flags/' . $country->flag));
        }

        $country->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => '✅ Country deleted successfully!'
            ]);
        }

        return redirect()->route('countries.index')->with('success', '✅ Country deleted successfully!');
    }
}