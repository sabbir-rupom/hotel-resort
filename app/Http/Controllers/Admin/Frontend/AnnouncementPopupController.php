<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Popup;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AnnouncementPopupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return view('admin.frontend.popups.index', [
            'popups' => Popup::orderBy('id', 'DESC')->get(),
            'pageTitle' => 'Popups',
        ]);
    }

    /**
     * Show the form for popup type selection
     *
     * @return Response
     */
    public function types()
    {
        return view('admin.frontend.popups.types', [
            'pageTitle' => 'Choose a Popup Type',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(Request $request)
    {
        $type = $request->type && $request->type <= 7 ? $request->type : 1;

        return view('admin.frontend.popups.create', [
            'type' => $type,
            'pageTitle' => "Add Popup (Type - $type)",
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $this->requestValidation($request, false);

        $popup = new Popup;
        $popup->type = $request->type;
        $popup->name = $request->name;
        $popup->serial = $request->serial;
        $popup->delay = $request->delay;
        if ($request->hasFile('image')) {
            $popup->image = fileUploader($request->file('image'));
        }
        $popup->background_color = $request->background_color;
        $popup->background_opacity = $request->background_opacity ?? 1.0;
        $popup->title = $request->title;
        $popup->text_content = $request->text_content;
        $popup->button_text = $request->button_text;
        $popup->button_url = $request->button_url;
        $popup->button_color = $request->button_color;
        $popup->end_date = $request->end_date ? Carbon::parse($request->end_date)->format('Y-m-d') : null;
        $popup->end_time = $request->end_time;

        $popup->save();

        $notify[] = ['success', 'Popup added successfully'];

        return redirect()->route('admin.popups.index')->withNotify($notify);
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(Popup $popup)
    {
        return $this->edit($popup);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit(Popup $popup)
    {
        return view('admin.frontend.popups.edit', [
            'popup' => $popup,
            'pageTitle' => "Edit Popup (Type - {$popup->type})",
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, Popup $popup)
    {
        $this->requestValidation($request, true, (int) $popup->type);

        $type = intval($popup->type);

        $popup->name = $request->name;
        $popup->serial = $request->serial;
        $popup->delay = $request->delay;
        if ($request->hasFile('image')) {
            $popup->image = fileUploader($request->file('image'), null, null, $popup->image);
        }

        if ($type === 2 || $type === 3) {
            $popup->background_color = $request->background_color;
            $popup->background_opacity = $request->background_opacity ?? 1.0;
        }

        if ($type === 7) {
            $popup->background_color = $request->background_color;
        }

        if (in_array($type, [2, 3, 4, 5, 6, 7])) {
            $popup->title = $request->title;
            $popup->text_content = $request->text_content;
            $popup->button_text = $request->button_text;
            $popup->button_color = $request->button_color;
        }
        if (in_array($type, [2, 4, 6, 7])) {
            $popup->button_url = $request->button_url;
        }

        if ($type === 6 || $type === 7) {
            $popup->end_date = Carbon::parse($request->end_date)->format('Y-m-d');
            $popup->end_time = $request->end_time;
        }

        $popup->save();

        $notify[] = ['success', 'Popup updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(Popup $popup)
    {
        if ($popup->id) {
            fileManager()->removeFile($popup->image);
            $popup->delete();
        }

        $notify[] = ['success', 'Popup is deleted successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Update popup status
     *
     * @return Response
     */
    public function status(Request $request, Popup $popup)
    {
        $popup->status = $request->status ?? $popup->status;
        $popup->save();

        $notify[] = ['success', 'Popup status is changed successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    protected function requestValidation(Request $request, bool $update = false, ?int $existingType = null)
    {
        $type = $existingType ?? (int) $request->type;

        $rules = [
            'name' => 'required|string',
            'serial' => 'required|integer',
            'delay' => 'required|integer',
            'image' => (! $update ? 'required|' : '').'image|mimes:jpg,jpeg,png,webp',
        ];

        if (! $update) {
            $rules['type'] = 'required|integer|min:1|max:7';
        }

        if (in_array($type, [2, 3, 4, 5, 6, 7], true)) {
            $rules['title'] = 'nullable';
            $rules['text_content'] = 'nullable';
        }

        if ($type === 2 || $type === 3) {
            $rules['background_color'] = 'required';
            $rules['background_opacity'] = 'required|numeric|max:1|min:0';
        }

        if ($type === 7) {
            $rules['background_color'] = 'required';
        }

        if ($type === 6 || $type === 7) {
            $rules['end_date'] = 'required|date';
            $rules['end_time'] = 'required';
        }

        if (in_array($type, [2, 3, 4, 5, 6, 7], true)) {
            $rules['button_text'] = 'nullable';
            $rules['button_color'] = 'nullable';
        }

        if (in_array($type, [2, 4, 6, 7], true)) {
            $rules['button_url'] = 'nullable'.($request->button_url ? '|url' : '');
        }

        $this->validate($request, $rules);
    }
}
