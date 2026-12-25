<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\LanguageStoreRequest;
use App\Http\Requests\Settings\LanguageUpdateRequest;
use App\Models\Language;
use App\Services\DB\LanguageService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LanguageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return view('admin.setting.language.index', [
            'languages' => Language::all(),
            'default' => Language::getDefault(),
            'pageTitle' => 'Language Management',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     * @return Response
     */
    public function store(LanguageStoreRequest $request)
    {

        $language = (new LanguageService)->save($request);

        if ($language) {
            $notify[] = ['success', 'Language added successfully'];
        }

        return back()->withNotify($notify ?? []);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Request  $request
     * @return Response
     */
    public function update(LanguageUpdateRequest $request, Language $language)
    {
        $language = (new LanguageService)->save($request, $language);

        $notify[] = ['success', 'Language updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(Language $language)
    {
        if ($language->id > 1) {
            $language->delete();
        }

        $notify[] = ['success', "Language '{$language->code}' has been deleted"];

        return back()->withNotify($notify);
    }

    /**
     * Change language session
     *
     * @return Response
     */
    public function switchLanguage(Request $request, string $lang = '')
    {
        $lang = $request->lang ?? $lang;
        $language = Language::where('code', $lang)->first();

        if ($language) {
            session()->put('lang', $language->code);
        }

        return redirect()->back();
    }

    // /////////////////////////// Translation Controller ///////////////////////////

    /**
     * Show translation table data according to the Language
     *
     * @return View|Factory
     */
    public function translations(Request $request)
    {
        $code = $request->code ?? 'en';

        $lang = Language::select('id', 'name', 'code')->where('code', $code)->first();
        if (empty($lang)) {
            // return back('translations/en')->with('status', "");

            $notify[] = ['success', "Language $code does not exist"];

            return back()->withNotify($notify);
        }

        $langResource = (new LanguageService)->getLanguageResource($code);
        $languages = Language::all();
        $pageTitle = $lang->name.' Language Translations';

        return view('admin.setting.language.translation', compact('langResource', 'languages', 'lang', 'pageTitle'));
    }

    /**
     * Add new transation
     *
     * @return void
     */
    public function addTranslation(Request $request)
    {
        $validationRules = [
            'text_key' => 'required|string|max:200',
            'text_value' => 'required|array',
            'text_value.*' => 'string',
        ];

        $this->validate($request, $validationRules);

        (new LanguageService)->addTranslation($request->all());

        $notify[] = ['success', 'Language translation has beed added'];

        return back()->withNotify($notify);
    }

    /**
     * Update a transation resources with Ajax
     *
     * @return void
     */
    public function updateTranslation(Request $request)
    {
        if (empty($request->text_key)) {
            return response()->json([
                'message' => 'Translation key not provided',
                'success' => false,
            ]);
        } elseif (empty($request->lang)) {
            return response()->json([
                'message' => 'Language code not provided',
                'success' => false,
            ]);
        } else {

            $service = new LanguageService;
            $service->saveLanguageResource([$request->text_key => ($request->text_value ?? '')], $request->lang);

            if (is_string($service->error)) {

                return response()->json([
                    'message' => $service->error,
                    'success' => false,
                ]);
            }

            return response()->json([
                'message' => 'Language translation has been saved',
                'success' => true,
            ]);
        }
    }

    /**
     * Remove language translation
     *
     * @return RedirectResponse
     */
    public function removeTranslation(Request $request)
    {
        $this->validate($request, [
            'text_key' => 'required|string',
        ]);

        (new LanguageService)->removeTranslation($request->text_key);

        $notify[] = ['success', 'Language translation has beed removed'];

        return back()->withNotify($notify);
    }
}
