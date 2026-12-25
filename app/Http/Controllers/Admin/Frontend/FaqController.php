<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $faqs = Faq::query();

        $language = $request->language ?? 'all';

        if ($language !== 'all') {
            $faqs = $faqs->where('language', $language);
        }

        if ($request->search && trim($request->search)) {
            $faqs = $faqs->where('question', 'like', '%'.trim($request->search).'%');
        }

        $request->flash();

        return view('admin.frontend.faq.index', [
            'pageTitle' => 'Frequently Asked Questions',
            'faqs' => $faqs->get(),
            'language' => $language,
            'languages' => Language::get()->pluck('name', 'code'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $this->requestValidation($request);

        Faq::create([
            'language' => $request->language,
            'question' => $request->question,
            'answer' => $request->answer,
            'serial' => $request->serial ?? 1,
        ]);

        $notify[] = ['success', 'FAQ added successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, Faq $faq)
    {
        $this->requestValidation($request);

        $faq->language = $request->language;
        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->serial = $request->serial;
        $faq->save();

        $notify[] = ['success', 'FAQ updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(Faq $faq)
    {
        if ($faq->id) {
            $faq->delete();
            $notify[] = ['success', 'Faq has beed deleted'];
        } else {
            $notify[] = ['error', 'Faq information not found'];
        }

        return back()->withNotify($notify);
    }

    /**
     * Validate form request data
     *
     * @return void
     */
    private function requestValidation(Request $request)
    {
        $this->validate($request, [
            'language' => 'required|exists:languages,code',
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);
    }
}
