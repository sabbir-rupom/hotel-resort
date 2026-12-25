<?php

namespace App\Http\Controllers\Admin\Frontend\Home;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HomeSetting;
use App\Models\Package;
use App\Models\Testimonial;
use App\Services\DB\HomeSetupService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\RequiredIf;

class SectionSetupController extends Controller
{
    /**
     * Show home section custiomization form
     *
     * @return View|Factory
     */
    public function index()
    {
        $data = (new HomeSetupService)->customizations();
        $data['pageTitle'] = 'Customize Sections';

        return view('admin.frontend.home-page.sections.customization', $data);
    }

    /**
     * Update home section customization settings
     *
     * @return RedirectResponse
     */
    public function saveCustomization(Request $request)
    {
        (new HomeSetupService)->updateCustomizations($request->input('enable', []));

        $notify = [
            ['success', 'Home customizations is saved successfully'],
        ];

        return back()->withNotify($notify);
    }

    /**
     * Save room section values
     *
     * @return View | RedirectResponse
     */
    public function sectionRoom(Request $request)
    {
        if ($request->isMethod('POST')) {
            HomeSetting::updateArray($request->only('room_section_title', 'room_section_subtitle', 'room_section_text'));

            $notify = [
                ['success', 'Room section is saved successfully'],
            ];

            return back()->withNotify($notify);
        }

        return view('admin.frontend.home-page.sections.room', [
            'pageTitle' => 'Room Section',
        ]);
    }

    /**
     * Save service section values
     *
     * @return View | RedirectResponse
     */
    public function sectionService(Request $request)
    {
        if ($request->isMethod('POST')) {
            HomeSetting::updateArray($request->only('service_section_title', 'service_section_subtitle'));

            $notify = [
                ['success', 'Service section is saved successfully'],
            ];

            return back()->withNotify($notify);
        }

        return view('admin.frontend.home-page.sections.service', [
            'pageTitle' => 'Service Section',
        ]);
    }

    /**
     * Save video section values
     *
     * @return View | RedirectResponse
     */
    public function sectionVideo(Request $request)
    {
        if ($request->isMethod('POST')) {
            $this->validate($request, [
                'video_section_title' => 'required|string',
                'video_section_subtitle' => 'required|string',
                'video_section_button_text' => 'required|string',
                'video_section_button_url' => 'required|url',
                'video_section_url' => 'required|url',
            ]);

            HomeSetting::updateArray($request->only('video_section_title', 'video_section_subtitle', 'video_section_button_text', 'video_section_button_url', 'video_section_url'));

            $notify = [
                ['success', 'Video section is saved successfully'],
            ];

            return back()->withNotify($notify);
        }

        return view('admin.frontend.home-page.sections.video', [
            'pageTitle' => 'Video Section',
        ]);
    }

    /**
     * Save package section values
     *
     * @return View | RedirectResponse
     */
    public function sectionPackage(Request $request)
    {
        if ($request->isMethod('POST')) {

            $this->validate($request, [
                'package_section_title' => 'required|string',
                'package_section_subtitle' => 'required|string',
            ]);

            HomeSetting::updateArray($request->only('package_section_title', 'package_section_subtitle'));

            $notify = [
                ['success', 'Package section is saved successfully'],
            ];

            return back()->withNotify($notify);
        }

        return view('admin.frontend.home-page.sections.package', [
            'pageTitle' => 'Package Section',
            'packages' => Package::orderBy('serial')->orderBy('id')->get(),
        ]);
    }

    /**
     * Save facility section values
     *
     * @return View | RedirectResponse
     */
    public function sectionFacility(Request $request)
    {
        if ($request->isMethod('POST')) {

            $this->validate($request, [
                'facility_section_title' => 'required|string',
                'facility_section_subtitle' => 'required|string',
                'facility_section_image' => ($request->facility_section_image ? 'required|' : '').'image',
            ]);

            HomeSetting::updateArray($request->only('facility_section_title', 'facility_section_subtitle'));

            if ($request->hasFile('facility_section_image')) {
                $facilityImage = fileUploader($request->facility_section_image, null, null, homeSetting('facility_section_image'));
                HomeSetting::saveOption('facility_section_image', $facilityImage);
            }

            $notify = [
                ['success', 'Facility section is saved successfully'],
            ];

            return back()->withNotify($notify);
        }

        return view('admin.frontend.home-page.facility.index', [
            'pageTitle' => 'Facility Section',
            'facilities' => Facility::latest()->get(),
        ]);
    }

    /**
     * Save testimonial section values
     *
     * @return View | RedirectResponse
     */
    public function sectionTestimonial(Request $request)
    {
        if ($request->isMethod('POST')) {

            $this->validate($request, [
                'testimonial_section_title' => 'required|string',
                'testimonial_section_subtitle' => 'required|string',
            ]);

            HomeSetting::updateArray($request->only('testimonial_section_title', 'testimonial_section_subtitle'));

            $notify = [
                ['success', 'Testimonial section is saved successfully'],
            ];

            return back()->withNotify($notify);
        }

        return view('admin.frontend.home-page.testimonial.index', [
            'pageTitle' => 'Testimonial Section',
            'testimonials' => Testimonial::orderBy('serial')->get(),
        ]);
    }

    /**
     * Save faq section values
     *
     * @return View | RedirectResponse
     */
    public function sectionFaq(Request $request)
    {
        if ($request->isMethod('POST')) {

            $this->validate($request, [
                'faq_section_title' => 'required|string',
                'faq_section_subtitle' => 'required|string',
                'faq_section_image' => ($request->faq_section_image ? 'required|' : '').'image',
            ]);

            HomeSetting::updateArray($request->only('faq_section_title', 'faq_section_subtitle'));

            if ($request->hasFile('faq_section_image')) {
                $faqImage = fileUploader($request->faq_section_image, null, null, homeSetting('faq_section_image'));
                HomeSetting::saveOption('faq_section_image', $faqImage);
            }

            $notify = [
                ['success', 'FAQ section is saved successfully'],
            ];

            return back()->withNotify($notify);
        }

        return view('admin.frontend.home-page.sections.faq', [
            'pageTitle' => 'FAQ Section',
        ]);
    }

    /**
     * Show intro section settings form with Counter CRUD
     *
     * @return View|Factory
     */
    public function sectionIntro()
    {
        $pageTitle = 'Intro Section';
        $counters = homeSetting('intro_counters', []);

        return view('admin.frontend.home-page.intro-counter.index', compact('pageTitle', 'counters'));
    }

    /**
     * Save intro section data
     *
     * @return RedirectResponse
     */
    public function saveIntro(Request $request)
    {
        $this->validate($request, [
            'intro_primary_title' => 'required|string',
            'intro_secondary_title' => 'required|string',
            'intro_text' => 'required|string',
            'intro_image' => ($request->intro_image ? 'required|image' : ''),
        ]);

        $introImage = homeSetting('intro_image');
        if ($request->intro_image) {
            $introImage = fileUploader($request->intro_image, null, null, $introImage);
        }

        HomeSetting::updateArray([
            'intro_primary_title' => $request->intro_primary_title,
            'intro_secondary_title' => $request->intro_secondary_title,
            'intro_text' => $request->intro_text,
            'intro_image' => $introImage,
        ]);

        $notify = [
            ['success', 'Intro section is saved successfully'],
        ];

        return back()->withNotify($notify);
    }

    /**
     * Add or Update Counter Information
     *
     * @return RedirectResponse
     */
    public function addCounter(Request $request)
    {
        $this->validateCounterRequest($request);

        $values = $request->only(['title', 'icon', 'amount', 'image']);
        $values['serial'] = intval($request->serial);

        $counters = homeSetting('intro_counters', []);
        if (! is_array($counters)) {
            $counters = [];
        }

        $slug = $request->slug ?? slug($values['title']);

        if ($request->hasFile('image')) {
            $values['image'] = fileUploader($request->image, null, '100x100', $counters[$slug]['image'] ?? null);
        } elseif (isset($counters[$slug]['image'])) {
            $values['image'] = $counters[$slug]['image'];
        }

        $counters[$slug] = $values;

        uasort($counters, function ($a, $b) {
            return ($a['serial'] ?? 0) <=> ($b['serial'] ?? 0);
        });

        HomeSetting::saveOption('intro_counters', serialize($counters), 'serialize');

        $notify = [
            ['success', 'Intro counter is saved successfully'],
        ];

        return back()->withNotify($notify);
    }

    public function updateCounter(Request $request)
    {
        return $this->addCounter($request);
    }

    /**
     * Remove counter information
     *
     * @return RedirectResponse
     */
    public function removeCounter(Request $request)
    {
        $counters = homeSetting('intro_counters');

        if ($request->slug) {
            unset($counters[$request->slug]);
        }

        HomeSetting::saveOption('intro_counters', serialize($counters), 'serialize');

        $notify = [
            ['success', 'Intro counter is deleted successfully'],
        ];

        return back()->withNotify($notify);
    }

    /**
     * Counter Form Request Validation
     *
     * @return void
     */
    private function validateCounterRequest(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|string',
            'icon' => new RequiredIf(! isset($request->image) || empty($request->image)),
            'image' => [
                new RequiredIf(isset($request->image) && ! empty($request->image)),
                ! empty($request->image) ? 'image' : '',
            ],
            'amount' => 'required|integer',
            'serial' => 'integer',
        ]);
    }
}
