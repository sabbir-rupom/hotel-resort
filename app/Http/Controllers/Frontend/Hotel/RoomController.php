<?php

namespace App\Http\Controllers\Frontend\Hotel;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Models\Gateway;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    protected array $errors = [];

    public function index(Request $request)
    {
        $filters = $this->validateFilterRequest($request);

        $roomTypes = RoomType::active();

        if (isset($filters['check_in'])) {
            $roomTypes = $roomTypes->whereHas('rooms', function ($room) use ($filters) {
                $room->active()->whereNot(function ($room) use ($filters) {
                    $room->whereHas('booked', function ($booked) use ($filters) {
                        $booked->active()
                            ->when(
                                isset($filters['check_out']) && $filters['check_out'] > $filters['check_in'],
                                function ($query) use ($filters) {
                                    $query->where('booked_for', '>=', $filters['check_in'])
                                        ->where('booked_for', '<', $filters['check_out']);
                                },
                                function ($query) use ($filters) {
                                    $query->whereDate('booked_for', $filters['check_in']);
                                }
                            );
                    });
                });
            });
        }

        if (isset($filters['guest'])) {
            $roomTypes = $roomTypes->where('total_adult', '>=', $filters['guest']);
        }

        if (isset($filters['child'])) {
            $roomTypes = $roomTypes->where('total_child', '>=', $filters['child']);
        }

        if (isset($filters['bed'])) {
            $roomTypes = $roomTypes->where('total_bed', '>=', $filters['bed']);
        }

        if (isset($filters['bath'])) {
            $roomTypes = $roomTypes->where('total_bath', '>=', $filters['bath']);
        }

        if (isset($filters['minFare']) && isset($filters['maxFare']) && $filters['maxFare'] > 0) {
            $roomTypes = $roomTypes->where('fare', '>=', $filters['minFare'])
                ->where('fare', '<=', $filters['maxFare']);
        }

        if (isset($filters['amenities'])) {
            $amenities = $filters['amenities'];
            $roomTypes = $roomTypes->whereHas('amenities', function ($amenity) use ($amenities) {
                $amenity->whereIn('amenities.id', $amenities);
            });
        }

        if (isset($filters['sortBy'])) {
            switch ($filters['sortBy']) {
                case 'guest-desc':
                    $roomTypes = $roomTypes->orderBy('total_adult', 'desc');
                    break;
                case 'price-desc':
                    $roomTypes = $roomTypes->orderBy('fare', 'desc');
                    break;
                case 'price-asc':
                    $roomTypes = $roomTypes->orderBy('fare', 'asc');
                    break;
            }
        }

        $resultData = [
            'roomTypes' => $roomTypes->with('images', 'amenities', 'roomReviews')->paginate(getPaginate(4)),
            'bedCount' => RoomType::where('status', 1)->max('total_bed'),
            'bathCount' => RoomType::where('status', 1)->max('total_bath'),
            'adultCount' => RoomType::where('status', 1)->max('total_adult'),
            'childCount' => RoomType::where('status', 1)->max('total_child'),
            'minFare' => floatval(RoomType::where('status', 1)->min('fare')),
            'maxFare' => floatval(RoomType::where('status', 1)->max('fare')),
            'amenities' => Amenity::select('id', 'title')->where('status', 1)->get(),
        ];

        return view('frontend.rooms.index', $resultData);
    }

    private function validateFilterRequest(Request $request): array
    {
        $filters = [];
        if ($request->filled('dates')) {
            try {
                $date = preg_split('/\s*-\s*/', trim((string) $request->dates));
                $checkIn = ! empty($date[0]) ? Carbon::parse(trim($date[0]))->format('Y-m-d') : null;
                $checkOut = ! empty($date[1]) ? Carbon::parse(trim($date[1]))->format('Y-m-d') : null;
                $today = Carbon::now()->format('Y-m-d');

                if ($checkIn && $today > $checkIn) {
                    $this->errors[] = 'Check In date can\'t be less than current date';
                    $checkIn = null;
                }

                if ($checkOut) {
                    if ($today > $checkOut) {
                        $this->errors[] = 'Check Out date can\'t be less than current date';
                        $checkOut = null;
                    }

                    if ($checkIn && ($checkOut < $checkIn)) {
                        $this->errors[] = 'Check Out date can\'t be less than check in date';
                        $checkIn = $checkOut = null;
                    }
                }

                if ($checkIn) {
                    $filters['check_in'] = $checkIn;
                    if ($checkOut) {
                        $filters['check_out'] = $checkOut;
                    }
                }
            } catch (\Throwable) {
                $this->errors[] = 'Invalid date range provided';
            }
        }

        if ($request->filled('bed') && is_numeric($request->bed)) {
            $filters['bed'] = (int) $request->bed;
        }
        if ($request->filled('bath') && is_numeric($request->bath)) {
            $filters['bath'] = (int) $request->bath;
        }
        $guestInput = $request->input('guests', $request->input('guest'));
        if ($guestInput !== null && $guestInput !== '' && is_numeric($guestInput)) {
            $filters['guest'] = (int) $guestInput;
        }
        if ($request->filled('child') && is_numeric($request->child)) {
            $filters['child'] = (int) $request->child;
        }
        if (is_array($request->amenity) && count($request->amenity) > 0) {
            $filters['amenities'] = array_map('intval', $request->amenity);
        }
        if ($request->filled('sort_by') && is_string($request->sort_by)) {
            $filters['sortBy'] = trim($request->sort_by);
        }

        if ($request->filled('min_range') && is_numeric($request->min_range)) {
            $filters['minFare'] = floatval($request->min_range);
        }
        if ($request->filled('max_range') && is_numeric($request->max_range)) {
            $filters['maxFare'] = floatval($request->max_range);
        }

        return $filters;
    }

    public function roomDetail(RoomType $roomType)
    {
        if ((int) $roomType->status !== 1) {
            abort(404);
        }

        $roomType->load(['images', 'amenities', 'complements', 'roomReviews.user']);

        return view('frontend.rooms.detail', [
            'roomType' => $roomType,
            'sliderImages' => $roomType->images,
            'offlineGateways' => Gateway::select('id', 'code', 'name', 'alias', 'form_id', 'description')->active()->manual()->with('form')->get(),
            'onlineGateways' => Gateway::select('id', 'code', 'name', 'alias', 'description')->active()->automatic()->get(),
            'userLoggedIn' => auth('web')->check(),
        ]);
    }
}
