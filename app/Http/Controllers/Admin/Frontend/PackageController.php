<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $this->requestValidation($request);

        Package::create([
            'serial' => (int) ($request->serial ?? 0),
            'title' => $request->title,
            'description' => $request->description,
            'icon' => ! $request->hasFile('image') ? $request->icon : null,
            'image' => $request->hasFile('image') ? fileUploader($request->image) : null,
        ]);

        $notify[] = ['success', 'Package item has been added successfully'];

        return back()->withNotify($notify);
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $this->requestValidation($request, true);

        $package->serial = (int) ($request->serial ?? 0);
        $package->title = $request->title;
        $package->description = $request->description;

        if ($request->hasFile('image')) {
            $package->image = fileUploader($request->image, null, null, $package->image);
            $package->icon = null;
        } elseif ($request->filled('icon')) {
            if ($package->image) {
                fileManager()->removeFile($package->image);
            }
            $package->icon = $request->icon;
            $package->image = null;
        }

        $package->save();

        $notify[] = ['success', 'Package item has been updated successfully'];

        return back()->withNotify($notify);
    }

    public function destroy(Package $package): RedirectResponse
    {
        if ($package->image) {
            fileManager()->removeFile($package->image);
        }

        $package->delete();

        $notify[] = ['success', 'Package item has been deleted successfully'];

        return back()->withNotify($notify);
    }

    private function requestValidation(Request $request, bool $update = false): void
    {
        $rules = [
            'serial' => 'nullable|integer|min:0',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp',
        ];

        if ($update) {
            $rules['icon'] = 'nullable|string';
            $rules['image'] = 'nullable|image|mimes:jpg,jpeg,png,webp';
        } elseif ($request->hasFile('image')) {
            unset($rules['icon']);
        } else {
            unset($rules['image']);
        }

        $this->validate($request, $rules);
    }
}
