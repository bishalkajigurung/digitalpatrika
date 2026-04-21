<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertise;
use Illuminate\Http\Request;

class AdvertiseController extends Controller
{
    public function index()
    {
        $advertises = Advertise::orderBy('id', 'desc')->get();
        return view('admin.advertise.index', compact('advertises'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.advertise.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            "company_name" => "required|max:255",
            "redirect_url" => "required",
            "image" => "required|image|mimes:jpeg,jpg,png,gif,webp|max:2048",
            "contact" => "required|max:255",
            "expiry_date" => "required|date",
            "ad_position" => "required",
        ]);

        $advertise = new Advertise();
        $advertise->company_name = $request->company_name;
        $advertise->title = $request->title;
        $advertise->description = $request->description;
        $advertise->redirect_url = $request->redirect_url;
        $advertise->contact = $request->contact;
        $advertise->ad_position = $request->ad_position;
        $advertise->expiry_date  = $request->expiry_date;

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file_name = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $file_name);
            $advertise->image = 'images/' . $file_name;
        }

        $advertise->save();
        toast("advertise created successfully", "success");
        return redirect()->route('admin.advertise.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $advertise = Advertise::findOrFail($id);   // This loads the record

        return view('admin.advertise.edit', compact('advertise'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "company_name" => "required|max:255",
            "redirect_url" => "required",
            "image" => "required|image|mimes:jpeg,jpg,png,gif,webp|max:2048",
            "contact" => "required|max:255",
            "expiry_date" => "required|date",
            "ad_position"  => "required|in:header,home_page,other_page",
        ]);

        $advertise = Advertise::find($id);
        $advertise->company_name = $request->company_name;
        $advertise->title = $request->title;
        $advertise->description = $request->description;
        $advertise->redirect_url = $request->redirect_url;
        $advertise->contact = $request->contact;
        $advertise->ad_position = $request->ad_position;
        $advertise->expiry_date  = $request->expiry_date;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($advertise->image && file_exists(public_path($advertise->image))) {
                unlink(public_path($advertise->image));
            }

            $file = $request->file('image');
            $file_name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $path = 'images/advertises';
            $destinationPath = public_path($path);

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $file_name);
            $advertise->image = $path . '/' . $file_name;
        }

        $advertise->save();

        toast("Advertise updated successfully!", "success");
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $advertise = Advertise::find($id);
        $advertise->delete();
        toast("Ad removed", "success");
        return redirect()->back();
    }
}
