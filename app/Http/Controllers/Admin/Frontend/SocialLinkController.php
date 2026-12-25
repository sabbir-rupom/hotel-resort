<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSocialLinkRequest;
use App\Http\Requests\UpdateSocialLinkRequest;
use App\Models\SocialLink;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SocialLinkController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $pageTitle = 'Social Links';
        $socialLinks = SocialLink::get();

        return view('admin.social-links.index', compact('socialLinks', 'pageTitle'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(StoreSocialLinkRequest $request)
    {
        SocialLink::create([
            'title' => $request->title,
            'icon' => ! $request->hasFile('image') ? $request->icon : null,
            'image' => $request->hasFile('image') ? fileUploader($request->image, null, '100x100') : null,
            'url' => $request->url,
            'serial' => $request->serial,
        ]);

        Cache::delete('social_links');

        $notify[] = ['success', 'Social link has beed added'];

        return back()->withNotify($notify);
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(SocialLink $socialLink)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit(SocialLink $socialLink)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(UpdateSocialLinkRequest $request, SocialLink $socialLink)
    {
        $socialLink->title = $request->title;
        if (! $request->hasFile('image') && $request->icon) {
            $socialLink->icon = $request->icon;
            $socialLink->image = null;
        } elseif ($request->hasFile('image')) {
            $socialLink->image = fileUploader($request->image, null, '100x100', $socialLink->image);
        }
        $socialLink->url = $request->url;
        $socialLink->serial = $request->serial;
        $socialLink->save();

        Cache::delete('social_links');

        $notify[] = ['success', 'Social link has beed updated'];

        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(SocialLink $socialLink)
    {
        if ($socialLink->id) {
            fileManager()->removeFile($socialLink->image);
            $socialLink->delete();

            Cache::delete('social_links');
        }

        $notify[] = ['success', 'Social link has beed deleted'];

        return back()->withNotify($notify);
    }
}
