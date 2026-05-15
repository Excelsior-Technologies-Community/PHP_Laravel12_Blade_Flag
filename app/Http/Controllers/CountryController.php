<?php
       
namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index(Request $request)
    {
        $countries = Country::orderBy('id', 'asc');

        if ($request->search) {
            $countries->where('country_name', 'LIKE', '%' . $request->search . '%');
        }

        $countries = $countries->paginate(10);

        return view('countries.index', compact('countries'));
    }

    public function create()
    {
        return view('countries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'country_name' => 'required',
            'country_code' => 'required',
            'flag' => 'required|image|mimes:png,jpg,jpeg,svg|max:2048'
        ]);

        $flagName = null;

        if ($request->hasFile('flag')) {
            $flagName = time() . '.' . $request->flag->extension();
            $request->flag->move(public_path('flags'), $flagName);
        }

        Country::create([
            'country_name' => $request->country_name,
            'country_code' => $request->country_code,
            'flag' => $flagName,
            'status' => $request->status ?? 1
        ]);

        return redirect()->route('countries.index')->with('success', 'Country Added Successfully');
    }

    public function edit($id)
    {
        $country = Country::findOrFail($id);

        return view('countries.edit', compact('country'));
    }

    public function update(Request $request, $id)
    {
        $country = Country::findOrFail($id);

        $flagName = $country->flag;

        if ($request->hasFile('flag')) {
            $flagName = time() . '.' . $request->flag->extension();
            $request->flag->move(public_path('flags'), $flagName);
        }

        $country->update([
            'country_name' => $request->country_name,
            'country_code' => $request->country_code,
            'flag' => $flagName,
            'status' => $request->status ?? 1
        ]);

        return redirect()->route('countries.index')->with('success', 'Country Updated Successfully');
    }
//destroy
    public function destroy($id)
    {
        $country = Country::findOrFail($id);

        $country->delete();

        return redirect()->route('countries.index')->with('success', 'Country Deleted Successfully');
    }
    
}