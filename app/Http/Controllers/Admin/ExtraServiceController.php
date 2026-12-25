<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\UsedExtraService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class ExtraServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $pageTitle = 'Extra Services';
        $extraServices = Service::query()->extra()->latest()->paginate(getPaginate());

        return view('admin.hotel.extra_services', compact('pageTitle', 'extraServices'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $this->requestValidation($request);

        Service::create([
            'name' => $request->name,
            'cost' => $request->cost,
            'image' => fileUploader($request->image, null, '300x300'),
            'is_extra' => 1,
            'serial' => $request->serial ?? 1,
            'status' => 1,
        ]);

        $notify[] = ['success', 'Extra service has beed added'];

        return back()->withNotify($notify);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, Service $service)
    {
        $this->requestValidation($request, $service);

        $service->name = $request->name;
        $service->cost = $request->cost;
        if ($request->hasFile('image')) {
            $service->image = fileUploader($request->image, null, '300x300', $service->image);
        }
        $service->status = isTrue($request->status);
        $service->save();

        $notify[] = ['success', 'Extra service has beed updated'];

        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(Service $service)
    {
        if (empty($service->id)) {
            $notify[] = ['error', 'Extra service not found'];

            return back()->withNotify($notify);
        }

        $usedServiceCount = UsedExtraService::where('extra_service_id', $service->id)->count();

        if ($usedServiceCount > 0) {
            $notify[] = ['error', "Service [{$service->name}] has been used previously. Booking history information may compromise if deleted"];

            return back()->withNotify($notify);
        }

        fileManager()->removeFile($service->image);
        $service->delete();

        $notify[] = ['success', 'Extra service has beed deleted'];

        return back()->withNotify($notify);
    }

    /**
     * Validate form request
     *
     * @return void
     */
    private function requestValidation(Request $request, ?Service $service = null)
    {
        $request->merge([
            'name' => trim($request->name),
        ]);

        $rules = [
            'name' => 'required|string|unique:services,name',
            'cost' => 'numeric|min:0',
            'image' => 'required|image',
            'serial' => 'integer',
        ];

        if ($service) {
            if (! $request->hasFile('image')) {
                unset($rules['image']);
            }

            $rules['name'] = 'required|string|unique:services,name,'.$service->id;
        }

        // $validator = Validator::make($request->all(), $rules);
        // dd($validator->errors());
        $this->validate($request, $rules);
    }
}
