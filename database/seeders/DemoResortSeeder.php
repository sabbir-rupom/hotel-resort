<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Amenity;
use App\Models\BedType;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\BookingActionHistory;
use App\Models\BookingRequest;
use App\Models\Brand;
use App\Models\Complement;
use App\Models\Deposit;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\HomeSetting;
use App\Models\PaymentLog;
use App\Models\Receptionist;
use App\Models\Room;
use App\Models\RoomReview;
use App\Models\RoomType;
use App\Models\RoomTypeImage;
use App\Models\Service;
use App\Models\SocialLink;
use App\Models\Subscriber;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use App\Models\Testimonial;
use App\Models\UsedExtraService;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

class DemoResortSeeder extends Seeder
{
    private string $sourceImageDir = 'C:/Users/LENOVO/.gemini/antigravity/brain/00da9712-d23d-44df-bdc8-ad2c479e9fd0';

    public function run(): void
    {
        $staged = $this->stageDemoImages();

        $bedTypes = $this->seedBedTypes();
        $amenities = $this->seedAmenities();
        $complements = $this->seedComplements();
        $roomTypes = $this->seedRoomsAndTypes($staged, $bedTypes, $amenities, $complements);
        $extraServices = $this->seedExtraServices($staged);
        $receptionists = $this->seedReceptionists();
        $users = $this->seedUsers();

        $this->seedBookingsAndLifecycle($roomTypes, $extraServices, $users, $receptionists);
        $this->seedRoomReviews($roomTypes, $users);
        $this->seedTestimonials($staged);
        $this->seedFaqs();
        $this->seedBlogs($staged);
        $this->seedGallery($staged);
        $this->seedBrands();
        $this->seedSocialLinks();
        $this->seedSubscribersAndTickets($users);
        $this->fillMissingHomeSettings($staged);

        Cache::flush();
    }

    /**
     * Copy & optimize generated resort images into public/uploads directories
     * without touching existing logoIcon, breadcrumb, or user-uploaded folders.
     */
    private function stageDemoImages(): array
    {
        $roomDir = public_path('uploads/roomType');
        $galleryDir = public_path('uploads/galleryImage');
        $demoDir = public_path('uploads/demo');
        $brandDir = public_path('uploads/brand');

        foreach ([$roomDir, $galleryDir, $demoDir, $brandDir] as $dir) {
            File::ensureDirectoryExists($dir, 0755);
        }

        $sources = [
            'deluxe' => 'botanical_deluxe_room_1798137561562.jpg',
            'suite' => 'garden_view_premium_suite_1798137564853.jpg',
            'cottage' => 'orchid_eco_cottage_1798137566895.jpg',
            'chalet' => 'lakeside_wooden_chalet_1798137565485.jpg',
            'pool_villa_1' => 'royal_palm_private_pool_villa_1798137564132.jpg',
            'pool_villa_2' => 'royal_palm_private_pool_villa_1798137571369.jpg',
            'grand_villa' => 'garden_paradiso_grand_family_villa_1798137597365.jpg',
            'spa_1' => 'botanical_spa_lakeside_pavilion_1798137573637.jpg',
            'spa_2' => 'botanical_spa_lakeside_pavilion_1798137598453.jpg',
        ];

        $manager = ImageManager::gd();
        $staged = ['room' => [], 'gallery' => [], 'demo' => []];

        foreach ($sources as $key => $fileName) {
            $src = $this->sourceImageDir.'/'.$fileName;
            if (! is_file($src)) {
                continue;
            }

            $targetFile = "demo_{$key}.jpg";

            // 1. RoomType image (1000x625 crisp 16:10)
            $roomDest = $roomDir.'/'.$targetFile;
            if (! is_file($roomDest)) {
                $manager->read($src)->cover(1000, 625)->save($roomDest, quality: 86);
            }
            $staged['room'][$key] = $targetFile;

            // 2. Gallery image (1280x800) + thumb (240x160)
            $galleryDest = $galleryDir.'/'.$targetFile;
            $galleryThumb = $galleryDir.'/thumb_'.$targetFile;
            if (! is_file($galleryDest)) {
                $manager->read($src)->cover(1280, 800)->save($galleryDest, quality: 86);
            }
            if (! is_file($galleryThumb)) {
                $manager->read($src)->cover(240, 160)->save($galleryThumb, quality: 82);
            }
            $staged['gallery'][$key] = $targetFile;

            // 3. Demo/Blog/Testimonial image (960x600)
            $demoDest = $demoDir.'/'.$targetFile;
            if (! is_file($demoDest)) {
                $manager->read($src)->cover(960, 600)->save($demoDest, quality: 85);
            }
            $staged['demo'][$key] = 'uploads/demo/'.$targetFile;
        }

        // Generate 5 clean hospitality partner/award brand badges (PNG) using GD
        $brands = [
            'brand_eco_gold.png' => ['ECO RESORT', 'GOLD 2026'],
            'brand_botanical.png' => ['BOTANICAL', 'COLLECTION'],
            'brand_green_key.png' => ['GREEN KEY', 'CERTIFIED'],
            'brand_luxury_stay.png' => ['LUXURY', 'SANCTUARIES'],
            'brand_travellers.png' => ['TRAVELLERS', 'CHOICE'],
        ];

        foreach ($brands as $file => [$line1, $line2]) {
            $dest = $brandDir.'/'.$file;
            if (! is_file($dest)) {
                $this->createBrandBadge($dest, $line1, $line2);
            }
        }

        return $staged;
    }

    private function createBrandBadge(string $path, string $line1, string $line2): void
    {
        $w = 240;
        $h = 96;
        $img = imagecreatetruecolor($w, $h);
        imagealphablending($img, false);
        imagesavealpha($img, true);

        $bg = imagecolorallocate($img, 248, 250, 252);
        $border = imagecolorallocate($img, 203, 213, 225);
        $accent = imagecolorallocate($img, 46, 111, 94);
        $dark = imagecolorallocate($img, 15, 23, 42);

        imagefilledrectangle($img, 0, 0, $w - 1, $h - 1, $bg);
        imagerectangle($img, 1, 1, $w - 2, $h - 2, $border);
        imagefilledrectangle($img, 1, 1, 8, $h - 2, $accent);

        $font = resource_path('font/RobotoMono-Regular.ttf');
        if (is_file($font)) {
            imagettftext($img, 13, 0, 24, 42, $dark, $font, $line1);
            imagettftext($img, 11, 0, 24, 68, $accent, $font, $line2);
        } else {
            imagestring($img, 5, 24, 28, $line1, $dark);
            imagestring($img, 4, 24, 52, $line2, $accent);
        }

        imagepng($img, $path);
        imagedestroy($img);
    }

    private function seedBedTypes(): array
    {
        $items = [
            ['name' => 'King Bed', 'description' => 'Plush 76x80-inch orthopedic king bed with organic cotton linens.'],
            ['name' => 'Queen Bed', 'description' => 'Comfortable 60x80-inch queen bed with botanical pillow menu.'],
            ['name' => 'Twin Single Beds', 'description' => 'Two tailored single beds ideal for friends or family stays.'],
            ['name' => 'Sofa Bed', 'description' => 'Convertible lounge sofa bed for additional guests.'],
            ['name' => 'Canopy Four-Poster', 'description' => 'Handcrafted teak four-poster canopy bed with sheer linen drapes.'],
        ];

        $result = [];
        foreach ($items as $item) {
            $result[$item['name']] = BedType::firstOrCreate(['name' => $item['name']], $item);
        }

        return $result;
    }

    private function seedAmenities(): array
    {
        $items = [
            ['title' => 'High-Speed Wi-Fi', 'icon' => '<i class="fas fa-wifi"></i>', 'description' => 'Complimentary fiber Wi-Fi across all rooms, villas, and gardens.'],
            ['title' => 'Climate Control AC', 'icon' => '<i class="fas fa-snowflake"></i>', 'description' => 'Whisper-quiet individual temperature control.'],
            ['title' => 'Botanical Terrace', 'icon' => '<i class="fas fa-leaf"></i>', 'description' => 'Private furnished veranda overlooking tropical gardens.'],
            ['title' => 'Rain Shower & Tub', 'icon' => '<i class="fas fa-bath"></i>', 'description' => 'Walk-in rainfall shower and deep soaking tub.'],
            ['title' => 'Smart 4K TV', 'icon' => '<i class="fas fa-tv"></i>', 'description' => '55-inch Smart TV with streaming and international channels.'],
            ['title' => 'Artisan Coffee & Tea', 'icon' => '<i class="fas fa-coffee"></i>', 'description' => 'Nespresso machine and curated organic herbal infusions.'],
            ['title' => 'Private Pool Access', 'icon' => '<i class="fas fa-swimming-pool"></i>', 'description' => 'Direct access to infinity pool or private plunge pool.'],
            ['title' => 'In-Room Digital Safe', 'icon' => '<i class="fas fa-lock"></i>', 'description' => 'Laptop-sized electronic security safe.'],
            ['title' => '24/7 In-Villa Dining', 'icon' => '<i class="fas fa-concierge-bell"></i>', 'description' => 'Round-the-clock farm-to-table room service.'],
            ['title' => 'Eco-Park Access', 'icon' => '<i class="fas fa-tree"></i>', 'description' => 'Unlimited entry to Garden Paradiso botanical trails and lake.'],
        ];

        $result = [];
        foreach ($items as $item) {
            $result[] = Amenity::firstOrCreate(
                ['title' => $item['title']],
                array_merge($item, ['status' => 1])
            );
        }

        return $result;
    }

    private function seedComplements(): array
    {
        $items = [
            ['name' => 'Welcome Refreshment', 'item' => ['Fresh Hibiscus Cooler', 'Chilled Towel Service']],
            ['name' => 'Morning Breakfast', 'item' => ['Daily Artisan Buffet Breakfast', 'Fresh Seasonal Fruit']],
            ['name' => 'Botanical Bath Kit', 'item' => ['Organic Lemongrass Wash', 'Plush Cotton Bathrobes']],
            ['name' => 'Evening Turndown', 'item' => ['Herbal Sleep Tea', 'Fresh Orchid Floral Accent']],
            ['name' => 'Wellness Access', 'item' => ['Sunrise Garden Yoga', 'Eco-Park Walking Trails']],
            ['name' => 'Lakeside Leisure', 'item' => ['Complimentary Kayaking', 'Poolside Loungers']],
        ];

        $result = [];
        foreach ($items as $item) {
            $result[] = Complement::firstOrCreate(
                ['name' => $item['name']],
                ['item' => $item['item']]
            );
        }

        return $result;
    }

    private function seedRoomsAndTypes(array $staged, array $bedTypes, array $amenities, array $complements): array
    {
        $specs = [
            [
                'name' => 'Botanical Deluxe Room',
                'total_adult' => 2,
                'total_child' => 1,
                'total_bath' => 1,
                'total_bed' => 1,
                'beds' => ['King Bed'],
                'fare' => 145.00,
                'keywords' => ['deluxe', 'botanical', 'garden room', 'couple'],
                'description' => '<p>Wake up to birdsong and sunlit foliage in our Botanical Deluxe Room. Crafted with warm teak paneling, organic cotton bedding, and floor-to-ceiling sliding glass doors opening onto a private garden balcony, it offers tranquil comfort for couples and solo retreats.</p>',
                'rooms' => ['101', '102', '103', '104'],
                'images' => ['deluxe', 'spa_1'],
            ],
            [
                'name' => 'Garden View Premium Suite',
                'total_adult' => 3,
                'total_child' => 1,
                'total_bath' => 1,
                'total_bed' => 2,
                'beds' => ['King Bed', 'Sofa Bed'],
                'fare' => 210.00,
                'keywords' => ['suite', 'garden view', 'premium', 'lounge'],
                'description' => '<p>Designed for unhurried luxury, the Garden View Premium Suite pairs a serene king bedroom with a sunlit separate living lounge, natural stone accents, and a spacious terrace overlooking our manicured botanical lawns.</p>',
                'rooms' => ['201', '202', '203', '204'],
                'images' => ['suite', 'deluxe'],
            ],
            [
                'name' => 'Orchid Eco Cottage',
                'total_adult' => 2,
                'total_child' => 2,
                'total_bath' => 2,
                'total_bed' => 2,
                'beds' => ['Queen Bed', 'Queen Bed'],
                'fare' => 265.00,
                'keywords' => ['cottage', 'orchid', 'eco', 'private veranda'],
                'description' => '<p>Tucked along a winding flagstone path lined with blooming orchids and hibiscus, this standalone timber-and-stone eco cottage features a lantern-lit covered veranda, dual rain-shower baths, and complete botanical privacy.</p>',
                'rooms' => ['C-01', 'C-02', 'C-03', 'C-04'],
                'images' => ['cottage', 'suite'],
            ],
            [
                'name' => 'Lakeside Wooden Chalet',
                'total_adult' => 4,
                'total_child' => 2,
                'total_bath' => 2,
                'total_bed' => 2,
                'beds' => ['Canopy Four-Poster', 'Twin Single Beds'],
                'fare' => 320.00,
                'keywords' => ['chalet', 'lakeside', 'waterfront', 'sunset'],
                'description' => '<p>Perched on the edge of our tranquil lotus lake, the Lakeside Wooden Chalet invites you to unwind on a private over-water timber deck with loungers, panoramic sunset reflections, and handcrafted natural interiors.</p>',
                'rooms' => ['L-01', 'L-02', 'L-03', 'L-04'],
                'images' => ['chalet', 'spa_2'],
            ],
            [
                'name' => 'Royal Palm Private Pool Villa',
                'total_adult' => 4,
                'total_child' => 2,
                'total_bath' => 3,
                'total_bed' => 2,
                'beds' => ['King Bed', 'Queen Bed'],
                'fare' => 420.00,
                'keywords' => ['pool villa', 'private pool', 'luxury', 'honeymoon'],
                'description' => '<p>Our signature sanctuary features a private turquoise infinity plunge pool, travertine sun deck, open-air glass living pavilion, and lush royal palms—ideal for honeymoons and exclusive resort escapes.</p>',
                'rooms' => ['V-01', 'V-02', 'V-03'],
                'images' => ['pool_villa_1', 'pool_villa_2'],
            ],
            [
                'name' => 'Garden Paradiso Grand Villa',
                'total_adult' => 6,
                'total_child' => 2,
                'total_bath' => 3,
                'total_bed' => 3,
                'beds' => ['King Bed', 'King Bed', 'Twin Single Beds'],
                'fare' => 495.00,
                'keywords' => ['grand villa', 'family villa', 'private residence', 'resort'],
                'description' => '<p>Built for families and private gatherings, the Grand Villa encompasses three generous bedrooms, an open-plan timber-beamed living room, full dining veranda, and dedicated concierge service amidst blooming gardens.</p>',
                'rooms' => ['G-01', 'G-02', 'G-03'],
                'images' => ['grand_villa', 'pool_villa_2'],
            ],
        ];

        $amenityIds = collect($amenities)->pluck('id')->all();
        $complementIds = collect($complements)->pluck('id')->all();
        $created = [];

        foreach ($specs as $spec) {
            $roomType = RoomType::firstOrCreate(
                ['name' => $spec['name']],
                [
                    'total_adult' => $spec['total_adult'],
                    'total_child' => $spec['total_child'],
                    'total_bath' => $spec['total_bath'],
                    'total_bed' => $spec['total_bed'],
                    'beds' => $spec['beds'],
                    'fare' => $spec['fare'],
                    'keywords' => $spec['keywords'],
                    'description' => $spec['description'],
                    'total_room' => count($spec['rooms']),
                    'status' => 1,
                    'feature_status' => 1,
                ]
            );

            // Attach amenities & complements
            $roomType->amenities()->syncWithoutDetaching(array_slice($amenityIds, 0, 8));
            $roomType->complements()->syncWithoutDetaching(array_slice($complementIds, 0, 4));

            // Create physical rooms
            foreach ($spec['rooms'] as $roomNumber) {
                Room::firstOrCreate(
                    ['room_type_id' => $roomType->id, 'room_number' => $roomNumber],
                    ['status' => 1]
                );
            }

            // Attach room type images
            if ($roomType->images()->count() === 0) {
                foreach ($spec['images'] as $imgKey) {
                    if (! empty($staged['room'][$imgKey])) {
                        RoomTypeImage::create([
                            'room_type_id' => $roomType->id,
                            'image' => $staged['room'][$imgKey],
                        ]);
                    }
                }
            }

            $created[] = $roomType->fresh(['rooms', 'images']);
        }

        return $created;
    }

    private function seedExtraServices(array $staged): array
    {
        $items = [
            ['name' => 'Botanical Aromatherapy Spa', 'cost' => 85.00, 'serial' => 1, 'image' => $staged['demo']['spa_1'] ?? null],
            ['name' => 'Candlelit Lakeside Dinner', 'cost' => 110.00, 'serial' => 2, 'image' => $staged['demo']['spa_2'] ?? null],
            ['name' => 'Private Airport Limousine', 'cost' => 45.00, 'serial' => 3, 'image' => null],
            ['name' => 'Guided Eco-Park Nature Walk', 'cost' => 35.00, 'serial' => 4, 'image' => $staged['demo']['cottage'] ?? null],
            ['name' => 'Floating Pool Breakfast', 'cost' => 40.00, 'serial' => 5, 'image' => $staged['demo']['pool_villa_1'] ?? null],
            ['name' => 'In-Villa Laundry & Pressing', 'cost' => 25.00, 'serial' => 6, 'image' => null],
        ];

        $result = [];
        foreach ($items as $item) {
            $result[] = Service::firstOrCreate(
                ['name' => $item['name']],
                [
                    'cost' => $item['cost'],
                    'status' => 1,
                    'image' => $item['image'],
                    'is_featured' => 1,
                    'is_extra' => 1,
                    'serial' => $item['serial'],
                ]
            );
        }

        return $result;
    }

    private function seedReceptionists(): array
    {
        $staff = [
            [
                'name' => 'Sarah Jenkins',
                'username' => 'sarah_desk',
                'email' => 'reception@gardenparadiso.com',
                'mobile' => '+14155550191',
                'address' => 'Garden Paradiso Front Desk',
            ],
            [
                'name' => 'David Karim',
                'username' => 'david_front',
                'email' => 'frontdesk@gardenparadiso.com',
                'mobile' => '+14155550192',
                'address' => 'Garden Paradiso Concierge Lounge',
            ],
        ];

        $result = [];
        foreach ($staff as $s) {
            $result[] = Receptionist::firstOrCreate(
                ['username' => $s['username']],
                array_merge($s, [
                    'password' => Hash::make('11223344'),
                    'status' => 1,
                ])
            );
        }

        return $result;
    }

    private function seedUsers(): array
    {
        $guests = [
            ['firstname' => 'Elena', 'lastname' => 'Rostova', 'username' => 'elena_rostova', 'email' => 'elena.rostova@example.com', 'country_code' => 'CH', 'mobile' => '41795550101', 'city' => 'Zurich', 'country' => 'Switzerland'],
            ['firstname' => 'Marcus', 'lastname' => 'Vance', 'username' => 'marcus_vance', 'email' => 'marcus.vance@example.com', 'country_code' => 'GB', 'mobile' => '447700900102', 'city' => 'London', 'country' => 'United Kingdom'],
            ['firstname' => 'Amina', 'lastname' => 'Rahman', 'username' => 'amina_rahman', 'email' => 'amina.rahman@example.com', 'country_code' => 'BD', 'mobile' => '8801711550103', 'city' => 'Dhaka', 'country' => 'Bangladesh'],
            ['firstname' => 'Liam', 'lastname' => "O'Connor", 'username' => 'liam_oconnor', 'email' => 'liam.oconnor@example.com', 'country_code' => 'IE', 'mobile' => '353875550104', 'city' => 'Dublin', 'country' => 'Ireland'],
            ['firstname' => 'Sophia', 'lastname' => 'Chen', 'username' => 'sophia_chen', 'email' => 'sophia.chen@example.com', 'country_code' => 'SG', 'mobile' => '6591230105', 'city' => 'Singapore', 'country' => 'Singapore'],
            ['firstname' => 'Tariq', 'lastname' => 'Al-Mansoor', 'username' => 'tariq_mansoor', 'email' => 'tariq.mansoor@example.com', 'country_code' => 'AE', 'mobile' => '971505550106', 'city' => 'Dubai', 'country' => 'United Arab Emirates'],
            ['firstname' => 'Claire', 'lastname' => 'Dubois', 'username' => 'claire_dubois', 'email' => 'claire.dubois@example.com', 'country_code' => 'FR', 'mobile' => '33612340107', 'city' => 'Paris', 'country' => 'France'],
            ['firstname' => 'Daniel', 'lastname' => 'Kim', 'username' => 'daniel_kim', 'email' => 'daniel.kim@example.com', 'country_code' => 'US', 'mobile' => '14155550108', 'city' => 'San Francisco', 'country' => 'United States'],
        ];

        $result = [];
        foreach ($guests as $g) {
            $result[] = User::firstOrCreate(
                ['email' => $g['email']],
                [
                    'firstname' => $g['firstname'],
                    'lastname' => $g['lastname'],
                    'username' => $g['username'],
                    'country_code' => $g['country_code'],
                    'mobile' => $g['mobile'],
                    'password' => Hash::make('11223344'),
                    'address' => [
                        'address' => '24 Botanical Avenue',
                        'city' => $g['city'],
                        'state' => $g['city'],
                        'zip' => '10001',
                        'country' => $g['country'],
                    ],
                    'status' => 1,
                    'ev' => 1,
                    'sv' => 1,
                    'reg_step' => 1,
                ]
            );
        }

        return $result;
    }

    private function seedBookingsAndLifecycle(array $roomTypes, array $extraServices, array $users, array $receptionists): void
    {
        if (Booking::count() > 0 || BookingRequest::count() > 0) {
            return;
        }

        $adminId = Admin::value('id') ?? 1;
        $rec1 = $receptionists[0]->id;
        $rec2 = $receptionists[1]->id ?? $rec1;
        $today = Carbon::today();

        // Helper to create a complete booking with booked_rooms, payments, deposits, extra services & audit logs
        $makeBooking = function (
            string $number,
            User $user,
            RoomType $roomType,
            int $roomIndex,
            Carbon $checkIn,
            int $nights,
            int $status,
            string $payMode, // 'full', 'partial', 'unpaid', 'refunded'
            array $serviceIndexes = [],
            int $recId = 0
        ) use ($extraServices, $adminId) {
            $room = $roomType->rooms[$roomIndex] ?? $roomType->rooms->first();
            $roomSubtotal = $roomType->fare * $nights;

            $extraTotal = 0;
            $pickedServices = [];
            foreach ($serviceIndexes as $idx) {
                if (isset($extraServices[$idx])) {
                    $svc = $extraServices[$idx];
                    $extraTotal += (float) $svc->cost;
                    $pickedServices[] = $svc;
                }
            }

            $totalAmount = $roomSubtotal + $extraTotal;
            $paidAmount = match ($payMode) {
                'full' => $totalAmount,
                'partial' => round($totalAmount * 0.45, 2),
                'refunded' => 0.00,
                default => 0.00,
            };

            $createdAt = $checkIn->copy()->subDays(5)->setTime(11, 20);
            $checkedOutAt = $status === 9 ? $checkIn->copy()->addDays($nights)->setTime(11, 0) : null;

            $booking = Booking::create([
                'booking_number' => $number,
                'user_id' => $user->id,
                'guest_details' => [
                    'name' => trim($user->firstname.' '.$user->lastname),
                    'email' => $user->email,
                    'mobile' => $user->mobile,
                    'address' => ($user->address->city ?? 'Dhaka').', '.($user->address->country ?? ''),
                ],
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'status' => $status,
                'checked_out_at' => $checkedOutAt,
                'created_at' => $createdAt,
                'updated_at' => $checkedOutAt ?? $createdAt,
            ]);

            $firstBookedRoom = null;
            for ($d = 0; $d < $nights; $d++) {
                $br = BookedRoom::create([
                    'booking_id' => $booking->id,
                    'room_id' => $room->id,
                    'booked_for' => $checkIn->copy()->addDays($d)->format('Y-m-d'),
                    'fare' => $roomType->fare,
                    'status' => $status,
                    'created_at' => $createdAt,
                    'updated_at' => $checkedOutAt ?? $createdAt,
                ]);
                $firstBookedRoom ??= $br;
            }

            foreach ($pickedServices as $svc) {
                UsedExtraService::create([
                    'booking_id' => $booking->id,
                    'extra_service_id' => $svc->id,
                    'room_id' => $room->id,
                    'booked_room_id' => $firstBookedRoom->id,
                    'qty' => 1,
                    'unit_price' => $svc->cost,
                    'total_amount' => $svc->cost,
                    'service_date' => $checkIn->copy()->format('Y-m-d'),
                    'receptionist_id' => $recId,
                    'created_at' => $checkIn->copy()->setTime(15, 30),
                    'updated_at' => $checkIn->copy()->setTime(15, 30),
                ]);
            }

            if ($paidAmount > 0) {
                PaymentLog::create([
                    'booking_id' => $booking->id,
                    'amount' => $paidAmount,
                    'type' => 'RECEIVED',
                    'receptionist_id' => $recId,
                    'admin_id' => $recId ? 0 : $adminId,
                    'created_at' => $checkIn->copy()->setTime(14, 0),
                    'updated_at' => $checkIn->copy()->setTime(14, 0),
                ]);

                Deposit::create([
                    'type' => 'RECEIVED',
                    'booking_id' => $booking->id,
                    'user_id' => $user->id,
                    'method_code' => 0,
                    'amount' => $paidAmount,
                    'method_currency' => 'USD',
                    'charge' => 0,
                    'rate' => 1,
                    'final_amo' => $paidAmount,
                    'trx' => strtoupper('GP'.Str::random(10)),
                    'status' => 1,
                    'created_at' => $checkIn->copy()->setTime(14, 0),
                    'updated_at' => $checkIn->copy()->setTime(14, 0),
                ]);
            } elseif ($payMode === 'refunded') {
                $depositAmt = round($roomType->fare, 2);
                PaymentLog::create([
                    'booking_id' => $booking->id,
                    'amount' => $depositAmt,
                    'type' => 'RETURNED',
                    'receptionist_id' => $recId,
                    'admin_id' => $adminId,
                    'created_at' => $checkIn->copy()->subDay(),
                    'updated_at' => $checkIn->copy()->subDay(),
                ]);
            }

            BookingActionHistory::create([
                'booking_id' => $booking->id,
                'remark' => 'book_room',
                'details' => 'Room '.$room->room_number.' booked for '.$nights.' night(s).',
                'receptionist_id' => $recId,
                'admin_id' => $recId ? 0 : $adminId,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            if ($status === 9) {
                BookingActionHistory::create([
                    'booking_id' => $booking->id,
                    'remark' => 'checked_out',
                    'details' => 'Guest checked out and final invoice settled.',
                    'receptionist_id' => $recId,
                    'admin_id' => 0,
                    'created_at' => $checkedOutAt,
                    'updated_at' => $checkedOutAt,
                ]);
            } elseif ($status === 3) {
                BookingActionHistory::create([
                    'booking_id' => $booking->id,
                    'remark' => 'cancel_booking',
                    'details' => 'Booking cancelled per guest request.',
                    'receptionist_id' => 0,
                    'admin_id' => $adminId,
                    'created_at' => $checkIn->copy()->subDay(),
                    'updated_at' => $checkIn->copy()->subDay(),
                ]);
            }
        };

        // 1. Completed / Checked-Out Bookings (status = 9)
        $makeBooking('GP-2026-1001', $users[0], $roomTypes[4], 0, $today->copy()->subDays(22), 3, 9, 'full', [0, 1], $rec1);
        $makeBooking('GP-2026-1002', $users[1], $roomTypes[2], 0, $today->copy()->subDays(16), 2, 9, 'full', [2, 3], $rec2);
        $makeBooking('GP-2026-1003', $users[2], $roomTypes[5], 0, $today->copy()->subDays(12), 4, 9, 'full', [1, 4], $rec1);
        $makeBooking('GP-2026-1004', $users[3], $roomTypes[0], 0, $today->copy()->subDays(8), 2, 9, 'full', [5], $rec2);
        $makeBooking('GP-2026-1005', $users[4], $roomTypes[3], 0, $today->copy()->subDays(5), 3, 9, 'full', [0, 4], $rec1);

        // 2. Ongoing / Currently Checked-In Bookings (status = 1, active today!)
        $makeBooking('GP-2026-1006', $users[5], $roomTypes[4], 1, $today->copy()->subDay(), 4, 1, 'partial', [0, 4], $rec1);
        $makeBooking('GP-2026-1007', $users[6], $roomTypes[1], 0, $today->copy(), 3, 1, 'full', [1], $rec2);
        $makeBooking('GP-2026-1008', $users[7], $roomTypes[3], 1, $today->copy()->subDays(2), 4, 1, 'partial', [2, 3], $rec1);

        // 3. Upcoming Confirmed Bookings (status = 1, future dates)
        $makeBooking('GP-2026-1009', $users[0], $roomTypes[2], 1, $today->copy()->addDays(4), 3, 1, 'partial', [], $rec2);
        $makeBooking('GP-2026-1010', $users[2], $roomTypes[5], 1, $today->copy()->addDays(7), 2, 1, 'full', [1], $rec1);

        // 4. Cancelled Bookings (status = 3)
        $makeBooking('GP-2026-1011', $users[1], $roomTypes[0], 2, $today->copy()->subDays(10), 2, 3, 'refunded', [], $rec1);
        $makeBooking('GP-2026-1012', $users[4], $roomTypes[1], 2, $today->copy()->addDays(2), 3, 3, 'unpaid', [], $rec2);

        // 5. Pending Booking Requests (status = 0, awaiting approval)
        $pendingRequests = [
            [$users[3], $roomTypes[4], 1, 2, 0, $today->copy()->addDays(5), 3],
            [$users[6], $roomTypes[2], 1, 2, 1, $today->copy()->addDays(9), 2],
            [$users[7], $roomTypes[5], 1, 4, 2, $today->copy()->addDays(12), 4],
        ];

        foreach ($pendingRequests as [$user, $rt, $numRooms, $adults, $childs, $ci, $nights]) {
            BookingRequest::create([
                'booking_id' => 0,
                'user_id' => $user->id,
                'number_of_rooms' => $numRooms,
                'number_of_adults' => $adults,
                'number_of_childs' => $childs,
                'room_type_id' => $rt->id,
                'unit_fare' => $rt->fare,
                'check_in' => $ci->format('Y-m-d'),
                'check_out' => $ci->copy()->addDays($nights)->format('Y-m-d'),
                'total_amount' => $rt->fare * $numRooms * $nights,
                'status' => 0,
            ]);
        }
    }

    private function seedRoomReviews(array $roomTypes, array $users): void
    {
        if (RoomReview::count() > 0) {
            return;
        }

        $reviews = [
            [0, 0, 5, 'Spotless botanical suite with serene morning light and warm, attentive staff.'],
            [1, 1, 5, 'Loved the separate lounge and wide garden terrace. Quietest sleep I have had all year.'],
            [2, 2, 5, 'The Orchid Eco Cottage felt like a private botanical sanctuary—magical lantern evenings!'],
            [3, 4, 5, 'Waking up right over the lotus lake was unforgettable. The wooden deck is perfection.'],
            [4, 5, 5, 'Private infinity plunge pool surrounded by royal palms. Best honeymoon villa imaginable.'],
            [5, 2, 5, 'Our family of six had plenty of space and the kids adored the eco-park trails.'],
            [4, 0, 4, 'Stunning villa design and incredible spa treatment. Already planning our return stay.'],
            [0, 3, 5, 'Crisp organic linens, fresh hibiscus welcome drink, and super fast Wi-Fi throughout.'],
        ];

        foreach ($reviews as [$rtIdx, $uIdx, $rating, $comment]) {
            RoomReview::create([
                'user_id' => $users[$uIdx]->id,
                'room_type_id' => $roomTypes[$rtIdx]->id,
                'rating' => $rating,
                'comment' => $comment,
            ]);
        }
    }

    private function seedTestimonials(array $staged): void
    {
        if (Testimonial::count() > 0) {
            return;
        }

        $items = [
            [
                'name' => 'Elena Rostova',
                'designation' => 'Travel Photographer, Zurich',
                'comment' => 'Garden Paradiso is pure serenity. From the private plunge pool surrounded by orchids to the candlelit lakeside dinner, every detail felt thoughtfully crafted.',
                'serial' => 1,
                'section_image' => $staged['demo']['pool_villa_1'] ?? null,
            ],
            [
                'name' => 'Marcus Vance',
                'designation' => 'Architect, London',
                'comment' => 'Rarely do you find a resort where contemporary timber architecture blends so effortlessly into lush botanical gardens. An extraordinary sanctuary for slow living.',
                'serial' => 2,
                'section_image' => $staged['demo']['cottage'] ?? null,
            ],
            [
                'name' => 'Amina Rahman',
                'designation' => 'Creative Director, Dhaka',
                'comment' => 'We booked the Grand Family Villa for a long weekend and never wanted to leave. The staff warmth, organic breakfast, and tranquil eco-park trails were unmatched.',
                'serial' => 3,
                'section_image' => $staged['demo']['grand_villa'] ?? null,
            ],
            [
                'name' => 'Sophia Chen',
                'designation' => 'Wellness Editor, Singapore',
                'comment' => 'Morning yoga by the lotus pond followed by an herbal aromatherapy massage—Garden Paradiso sets a new standard for botanical wellness resorts.',
                'serial' => 4,
                'section_image' => $staged['demo']['spa_1'] ?? null,
            ],
        ];

        foreach ($items as $item) {
            Testimonial::create($item);
        }
    }

    private function seedFaqs(): void
    {
        if (Faq::count() > 0) {
            return;
        }

        $faqs = [
            ['What are the standard check-in and check-out times?', 'Standard check-in begins at 2:00 PM and check-out is until 12:00 PM. Early check-in or late check-out can be arranged subject to availability.', 1],
            ['Are airport transfers available for guests?', 'Yes, we offer private air-conditioned limousine and SUV airport transfers. Simply select the Airport Transfer extra service when booking or contact our concierge.', 2],
            ['Is access to the botanical gardens, swimming pool, and eco-park included?', 'Yes! All staying guests enjoy complimentary unlimited access to our botanical gardens, infinity pool, lakeside walking trails, and morning yoga pavilion.', 3],
            ['What is your booking cancellation and refund policy?', 'Cancellations made at least 48 hours prior to check-in receive a full refund. Flexible date modifications are always welcome through your guest dashboard.', 4],
            ['Do you accommodate families with children?', 'Absolutely. Our Orchid Eco Cottages, Lakeside Chalets, and Grand Family Villas are thoughtfully designed for families, with kid-friendly menus and guided nature walks.', 5],
            ['Can I reserve spa rituals or lakeside dining in advance?', 'Yes, you can add our Botanical Aromatherapy Spa, Candlelit Lakeside Dinner, or Floating Pool Breakfast during checkout or anytime via the front desk.', 6],
        ];

        foreach ($faqs as [$q, $a, $serial]) {
            Faq::create([
                'language' => 'en',
                'question' => $q,
                'answer' => $a,
                'serial' => $serial,
            ]);
        }
    }

    private function seedBlogs(array $staged): void
    {
        if (Blog::count() > 0) {
            return;
        }

        $catWellness = BlogCategory::firstOrCreate(['name' => 'Wellness & Spa']);
        $catNature = BlogCategory::firstOrCreate(['name' => 'Botanical Living']);
        $catDining = BlogCategory::firstOrCreate(['name' => 'Resort Dining']);

        $posts = [
            [
                'blog_category_id' => $catNature->id,
                'author' => 'Garden Paradiso Editorial',
                'title' => 'A Morning Walk Through Our Botanical Eco-Park',
                'slug' => 'morning-walk-botanical-eco-park',
                'image' => $staged['demo']['cottage'] ?? '',
                'summary' => 'Discover over 120 native orchid varieties, lotus ponds, and shaded timber trails designed for unhurried morning reflection.',
                'content' => '<p>At sunrise, mist rises softly over the lotus pond while the scent of frangipani and lemongrass drifts across our winding stone pathways. Designed by botanical landscape architects, the Garden Paradiso Eco-Park is home to more than 120 flowering species and tranquil bird sanctuaries.</p><p>Whether you prefer a guided botanical tour with our resident naturalist or a quiet solo stroll with artisan coffee in hand, every turn reveals a fresh pocket of serenity.</p>',
                'keywords' => ['eco-park', 'botanical garden', 'nature walk'],
                'published_at' => Carbon::now()->subDays(12),
            ],
            [
                'blog_category_id' => $catWellness->id,
                'author' => 'Dr. Maya Lin, Spa Director',
                'title' => 'Holistic Botanical Spa Rituals for Deep Restoration',
                'slug' => 'holistic-botanical-spa-rituals',
                'image' => $staged['demo']['spa_1'] ?? '',
                'summary' => 'Explore how our open-air lakeside spa pairs organic garden-harvested herbs with ancient soothing therapies.',
                'content' => '<p>True relaxation begins the moment you step into our open-air bamboo spa pavilion overlooking calm waters. Every poultice, essential oil blend, and herbal steam infusion is prepared fresh using lemongrass, ginger blossom, and jasmine grown steps away in our organic garden.</p><p>Pair your 90-minute aromatherapy massage with a sunset herbal soak for complete renewal.</p>',
                'keywords' => ['spa', 'wellness', 'aromatherapy'],
                'published_at' => Carbon::now()->subDays(6),
            ],
            [
                'blog_category_id' => $catDining->id,
                'author' => 'Chef Julian Moreau',
                'title' => 'Candlelit Lakeside Dining: Farm-to-Table Flavors',
                'slug' => 'candlelit-lakeside-dining-flavors',
                'image' => $staged['demo']['spa_2'] ?? '',
                'summary' => 'Experience seasonal tasting menus crafted from our organic kitchen gardens under warm lantern light beside the water.',
                'content' => '<p>As twilight settles across Garden Paradiso, our lakeside pavilion transforms into an intimate lantern-lit dining sanctuary. Our seasonal menu celebrates crisp garden greens, sustainably caught seafood, and slow-roasted artisanal specialties.</p><p>Reserve a private waterside table for anniversaries, honeymoons, or simply an unforgettable evening beneath the stars.</p>',
                'keywords' => ['dining', 'lakeside', 'farm to table'],
                'published_at' => Carbon::now()->subDays(2),
            ],
        ];

        foreach ($posts as $post) {
            Blog::create(array_merge($post, ['status' => 1]));
        }
    }

    private function seedGallery(array $staged): void
    {
        if (Gallery::count() > 0) {
            return;
        }

        $collections = [
            [
                'title' => 'Villas & Cottages',
                'slug' => 'villas-and-cottages',
                'summary' => 'Private botanical villas, eco cottages, and lakeside wooden chalets.',
                'images' => [
                    ['pool_villa_1', 'Royal Palm Private Pool Villa'],
                    ['cottage', 'Orchid Eco Cottage at Twilight'],
                    ['grand_villa', 'Garden Paradiso Grand Family Villa'],
                ],
            ],
            [
                'title' => 'Suites & Interiors',
                'slug' => 'suites-and-interiors',
                'summary' => 'Warm timber architecture and sunlit garden-view suites.',
                'images' => [
                    ['deluxe', 'Botanical Deluxe Room'],
                    ['suite', 'Garden View Premium Suite'],
                    ['pool_villa_2', 'Infinity Plunge Pool & Sun Deck'],
                ],
            ],
            [
                'title' => 'Lakeside, Spa & Dining',
                'slug' => 'lakeside-spa-and-dining',
                'summary' => 'Tranquil lotus waters, open-air spa pavilion, and candlelit dining.',
                'images' => [
                    ['chalet', 'Lakeside Wooden Chalet at Sunset'],
                    ['spa_1', 'Open-Air Botanical Spa Pavilion'],
                    ['spa_2', 'Candlelit Lakeside Dining'],
                ],
            ],
        ];

        foreach ($collections as $col) {
            $gallery = Gallery::create([
                'title' => $col['title'],
                'slug' => $col['slug'],
                'summary' => $col['summary'],
                'status' => 1,
            ]);

            foreach ($col['images'] as $i => [$imgKey, $caption]) {
                if (! empty($staged['gallery'][$imgKey])) {
                    GalleryImage::create([
                        'gallery_id' => $gallery->id,
                        'image' => $staged['gallery'][$imgKey],
                        'caption' => $caption,
                        'serial' => $i + 1,
                    ]);
                }
            }
        }
    }

    private function seedBrands(): void
    {
        if (Brand::count() > 0) {
            return;
        }

        $brands = [
            ['Eco Resort Gold', 'brand_eco_gold.png', 'https://example.com/eco-resort', 1],
            ['Botanical Collection', 'brand_botanical.png', 'https://example.com/botanical', 2],
            ['Green Key Certified', 'brand_green_key.png', 'https://example.com/green-key', 3],
            ['Luxury Sanctuaries', 'brand_luxury_stay.png', 'https://example.com/luxury-sanctuaries', 4],
            ['Travellers Choice', 'brand_travellers.png', 'https://example.com/travellers-choice', 5],
        ];

        foreach ($brands as [$name, $image, $url, $serial]) {
            Brand::create([
                'name' => $name,
                'image' => $image,
                'url' => $url,
                'serial' => $serial,
            ]);
        }
    }

    private function seedSocialLinks(): void
    {
        if (SocialLink::count() > 0) {
            return;
        }

        $links = [
            ['Facebook', '<i class="fab fa-facebook-f"></i>', 'https://facebook.com', 1],
            ['Instagram', '<i class="fab fa-instagram"></i>', 'https://instagram.com', 2],
            ['YouTube', '<i class="fab fa-youtube"></i>', 'https://youtube.com', 3],
            ['X / Twitter', '<i class="fab fa-twitter"></i>', 'https://x.com', 4],
        ];

        foreach ($links as [$title, $icon, $url, $serial]) {
            SocialLink::create([
                'title' => $title,
                'icon' => $icon,
                'url' => $url,
                'serial' => $serial,
            ]);
        }
    }

    private function seedSubscribersAndTickets(array $users): void
    {
        if (Subscriber::count() === 0) {
            foreach (array_slice($users, 0, 5) as $u) {
                Subscriber::create([
                    'email' => $u->email,
                    'name' => trim($u->firstname.' '.$u->lastname),
                ]);
            }
        }

        if (SupportTicket::count() === 0) {
            $t1 = SupportTicket::create([
                'user_id' => $users[0]->id,
                'name' => 'Elena Rostova',
                'email' => $users[0]->email,
                'ticket' => '748291',
                'subject' => 'Early check-in request for Orchid Eco Cottage',
                'status' => 0,
                'priority' => 2,
                'last_reply' => Carbon::now()->subHours(5),
            ]);

            SupportMessage::create([
                'support_ticket_id' => $t1->id,
                'admin_id' => 0,
                'message' => 'Hello! Our flight arrives at 10:30 AM. Would it be possible to arrange early check-in or luggage storage?',
            ]);

            $t2 = SupportTicket::create([
                'user_id' => $users[5]->id,
                'name' => 'Tariq Al-Mansoor',
                'email' => $users[5]->email,
                'ticket' => '748292',
                'subject' => 'Candlelit lakeside dinner reservation for Friday',
                'status' => 2,
                'priority' => 3,
                'last_reply' => Carbon::now()->subHours(2),
            ]);

            SupportMessage::create([
                'support_ticket_id' => $t2->id,
                'admin_id' => 0,
                'message' => 'We would love to reserve a private candlelit lakeside table for two this Friday evening at 7:30 PM.',
            ]);

            SupportMessage::create([
                'support_ticket_id' => $t2->id,
                'admin_id' => Admin::value('id') ?? 1,
                'message' => 'Your private lantern-lit lakeside table for two is confirmed for Friday at 7:30 PM. Our chef looks forward to welcoming you!',
            ]);
        }
    }

    private function fillMissingHomeSettings(array $staged): void
    {
        // Only fill missing keys (never overwrite user-customized hero, intro, logos, etc.)
        $defaults = [
            'testimonial_section_title' => 'Guest Stories',
            'testimonial_section_subtitle' => 'What Our Guests Say About Garden Paradiso',
            'faq_section_title' => 'Helpful Information',
            'faq_section_subtitle' => 'Frequently Asked Questions',
            'faq_section_image' => $staged['demo']['spa_1'] ?? '',
            'section_enable_testimonial' => '1',
            'section_enable_brand' => '1',
        ];

        foreach ($defaults as $name => $value) {
            $existing = HomeSetting::where('name', $name)->first();
            if (! $existing || $existing->value === '' || $existing->value === null || str_starts_with($name, 'section_enable_')) {
                HomeSetting::updateOrCreate(
                    ['name' => $name],
                    ['value' => $value, 'data_type' => str_starts_with($name, 'section_enable_') ? 'bool' : 'string']
                );
            }
        }
    }
}
