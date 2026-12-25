<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\Facility;
use App\Models\Faq;
use App\Models\Package;
use App\Models\RoomType;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Services\PageService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $allowedVersions = ['static', 'slider', 'video', 'particles', 'water', 'parallax'];
        $dbVersion = homeSetting('theme_version');
        $themeVersion = in_array($dbVersion, $allowedVersions, true) ? $dbVersion : 'static';

        if ($request->filled('home') && in_array($request->home, $allowedVersions, true)) {
            $themeVersion = $request->home;
        }

        $data = [
            'themeVersion' => $themeVersion,
            'numOfBed' => RoomType::where('status', 1)->max('total_bed'),
            'numOfBath' => RoomType::where('status', 1)->max('total_bath'),
            'numOfGuest' => RoomType::where('status', 1)->max('total_adult'),
            'featuredRooms' => RoomType::query()->active()->featured()->with(['images', 'roomReviews'])->get(),
            'packages' => Package::orderBy('serial')->orderBy('id')->get(),
            'facilities' => Facility::get(),
            'brands' => Brand::orderBy('serial')->get(),
            'faqs' => Faq::orderBy('serial')->get(),
            'feedbacks' => Testimonial::orderBy('serial')->get(),
            'counters' => homeSetting('intro_counters', []),
            'blogs' => Blog::published()->latest()->limit(3)->get(),
        ];

        if ($data['themeVersion'] === 'slider') {
            $data['sliders'] = Slider::where('type', 'home')->get();
        }

        return view('frontend.home.index-one', $data);
    }

    public function page(string $page = '')
    {
        if (empty($page)) {
            return redirect('/');
        } elseif ($page === 'receptionist') {
            if (auth('receptionist')->check()) {
                return redirect()->route('receptionist.booking.todays.booked');
            }

            return redirect()->route('receptionist.login');
        }

        $view = (new PageService($page))->find();

        if ($view === false) {
            abort(404, 'Page Not Found');
        }

        return $view;
    }
}
