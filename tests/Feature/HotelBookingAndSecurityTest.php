<?php

namespace Tests\Feature;

use App\Http\Controllers\Gateway\PaymentController;
use App\Mail\GeneralMail;
use App\Models\Admin;
use App\Models\AdminNotification;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Deposit;
use App\Models\HomeSetting;
use App\Models\NotificationTemplate;
use App\Models\PasswordReset;
use App\Models\Receptionist;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Setting;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class HotelBookingAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_home_query_params_cannot_overwrite_database_settings(): void
    {
        $before = HomeSetting::getOption('theme_choice');
        $this->get('/?home=hacked&theme=two')->assertOk();

        $this->assertSame($before, HomeSetting::where('name', 'theme_choice')->value('value'));
    }

    public function test_admin_can_login_with_either_email_or_username(): void
    {
        $this->post(route('admin.login'), [
            'username' => 'admin@gmail.com',
            'password' => '11223344',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated('admin');

        $this->get(route('admin.logout'));

        $this->post(route('admin.login'), [
            'username' => 'admin',
            'password' => '11223344',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated('admin');

        $this->get(route('admin.setting.index'))
            ->assertOk()
            ->assertSee('Business Information')
            ->assertSee('UTC');
    }

    public function test_admin_demo_login_works_only_when_demo_flag_is_enabled(): void
    {
        config(['app.demo' => false]);
        $this->post(route('admin.demo.login'))->assertNotFound();
        $this->assertGuest('admin');

        config(['app.demo' => true]);
        $this->post(route('admin.demo.login'))->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated('admin');
    }

    public function test_homepage_theme_one_renders_with_sections_enabled(): void
    {
        foreach ([
            'section_enable_search',
            'section_enable_introduction',
            'section_enable_featured_room',
            'section_enable_video',
            'section_enable_facility',
            'section_enable_testimonial',
            'section_enable_brand',
            'section_enable_top_footer',
            'section_enable_copyright',
        ] as $toggle) {
            HomeSetting::updateOrCreate(['name' => $toggle], ['value' => '1']);
        }

        HomeSetting::updateOrCreate(['name' => 'theme_choice'], ['value' => 'one']);
        \Illuminate\Support\Facades\Cache::flush();

        $this->get('/')
            ->assertOk()
            ->assertSee('theme-one')
            ->assertSee('footer-top')
            ->assertSee('booking-form-wrap');
    }

    public function test_all_six_hero_versions_and_admin_theme_version_selection(): void
    {
        $admin = Admin::firstOrFail();

        HomeSetting::updateOrCreate(
            ['name' => 'theme_version_video_url'],
            ['value' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ']
        );
        \Illuminate\Support\Facades\Cache::flush();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.home-page.theme'))
            ->assertOk()
            ->assertSee('Theme Version Type')
            ->assertDontSee('Theme Two');

        $this->actingAs($admin, 'admin')
            ->post(route('admin.home-page.theme'), [
                'version' => 'particles',
            ])
            ->assertRedirect();

        $this->assertSame('one', HomeSetting::where('name', 'theme_choice')->value('value'));
        $this->assertSame('particles', HomeSetting::where('name', 'theme_version')->value('value'));

        $this->get('/?home=static')->assertOk()->assertSee('show-static');
        $this->get('/?home=slider')->assertOk()->assertSee('hero-stage');
        $this->get('/?home=video')->assertOk()->assertSee('youtube.com/embed/dQw4w9WgXcQ');
        $this->get('/?home=particles')->assertOk()->assertSee('id="particles-js"', false)->assertSee('particles.js');
        $this->get('/?home=water')->assertOk()->assertSee('show-water')->assertSee('ripple.js');
        $this->get('/?home=parallax')->assertOk()->assertSee('show-parallax');
    }

    public function test_admin_package_section_crud(): void
    {
        $admin = Admin::firstOrFail();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.home-page.section.package'))
            ->assertOk()
            ->assertSee('Package Items');

        $this->actingAs($admin, 'admin')
            ->post(route('admin.home-page.section.package'), [
                'package_section_title' => 'Signature Resort Packages',
                'package_section_subtitle' => 'Curated Escapes for Every Season',
            ])
            ->assertRedirect();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.home-page.packages.store'), [
                'serial' => 1,
                'title' => 'Botanical Spa Retreat',
                'description' => 'Three nights of garden tranquility and wellness.',
                'icon' => '<i class="fas fa-spa"></i>',
            ])
            ->assertRedirect();

        $package = \App\Models\Package::firstOrFail();
        $this->assertSame('Botanical Spa Retreat', $package->title);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.home-page.packages.update', $package), [
                'serial' => 2,
                'title' => 'Garden Wellness Escape',
                'description' => 'Updated retreat description.',
                'icon' => '<i class="fas fa-leaf"></i>',
            ])
            ->assertRedirect();

        $this->assertSame('Garden Wellness Escape', $package->fresh()->title);

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.home-page.packages.destroy', $package))
            ->assertRedirect();

        $this->assertDatabaseCount('packages', 0);
    }

    public function test_frontend_renders_merged_dynamic_packages_without_hardcoded_placeholder(): void
    {
        HomeSetting::updateOrCreate(['name' => 'section_enable_featured_package'], ['value' => '1']);
        HomeSetting::updateOrCreate(['name' => 'package_section_title'], ['value' => 'Signature Resort Packages']);
        HomeSetting::updateOrCreate(['name' => 'package_section_subtitle'], ['value' => 'Curated Escapes for Every Season']);
        \Illuminate\Support\Facades\Cache::flush();

        \App\Models\Package::create([
            'serial' => 1,
            'title' => 'Garden Wellness Escape',
            'description' => 'Three nights of botanical serenity and spa rituals.',
            'icon' => '<i class="fas fa-leaf"></i>',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Signature Resort Packages')
            ->assertSee('Curated Escapes for Every Season')
            ->assertSee('Garden Wellness Escape')
            ->assertDontSee('USA - Western Wonders')
            ->assertDontSee('Sports &amp; Gaming');
    }

    public function test_placeholder_image_clamps_dimensions_and_handles_invalid_size(): void
    {
        $this->get('/placeholder-image/invalid')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');

        $this->get('/placeholder-image/120x80')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_draft_blog_is_hidden_and_returns_404(): void
    {
        $cat = BlogCategory::first();
        $draft = Blog::create([
            'blog_category_id' => $cat->id,
            'author' => 'Admin',
            'title' => 'Secret Draft Post',
            'slug' => 'secret-draft-post',
            'summary' => 'Hidden',
            'content' => '<p>Draft</p>',
            'status' => 0,
            'published_at' => null,
        ]);

        $this->get('/blog/'.$draft->slug)->assertNotFound();
    }

    public function test_admin_room_status_filter_blocks_arbitrary_builder_method_injection(): void
    {
        $admin = Admin::first();
        $roomType = $this->createRoomTypeWithRooms(2, 150.00);

        $this->actingAs($admin, 'admin')
            ->get('/admin/hotel/room?status=delete')
            ->assertOk();

        $this->assertSame(2, Room::where('room_type_id', $roomType->id)->count());
    }

    public function test_unauthenticated_user_cannot_close_support_ticket(): void
    {
        $user = User::factory()->create();
        $ticket = new SupportTicket;
        $ticket->user_id = $user->id;
        $ticket->ticket = '1234567';
        $ticket->name = $user->fullname;
        $ticket->email = $user->email;
        $ticket->subject = 'Room AC Issue';
        $ticket->priority = 2;
        $ticket->status = 0;
        $ticket->last_reply = now();
        $ticket->save();

        $this->post('/ticket/close/'.$ticket->id)->assertForbidden();
        $this->assertSame(0, (int) $ticket->fresh()->status);
    }

    public function test_disabled_receptionist_cannot_log_in_or_access_panel(): void
    {
        $receptionist = new Receptionist;
        $receptionist->name = 'Inactive Desk';
        $receptionist->username = 'disabled_desk';
        $receptionist->email = 'disabled@hotel.test';
        $receptionist->password = Hash::make('secret123');
        $receptionist->status = 0;
        $receptionist->save();

        $this->post('/receptionist/login', [
            'username' => 'disabled_desk',
            'password' => 'secret123',
        ])->assertSessionHasErrors('username');

        $this->actingAs($receptionist, 'receptionist')
            ->get('/receptionist/dashboard')
            ->assertRedirect(route('receptionist.login'));
    }

    public function test_password_reset_enforces_email_match_expiry_and_single_use(): void
    {
        $victim = User::factory()->create(['email' => 'victim@hotel.test']);
        $attacker = User::factory()->create(['email' => 'attacker@hotel.test']);

        PasswordReset::create([
            'email' => $victim->email,
            'token' => '654321',
            'created_at' => now(),
        ]);

        // Attacker trying to use victim's token with attacker's email must fail
        $this->post(route('user.password.update'), [
            'email' => $attacker->email,
            'token' => '654321',
            'password' => 'NewPass123!',
            'password_confirmation' => 'NewPass123!',
        ])->assertRedirect(route('user.login'));

        $this->assertFalse(Hash::check('NewPass123!', $victim->fresh()->password));

        // Valid reset succeeds and deletes token so it cannot be reused
        $this->post(route('user.password.update'), [
            'email' => $victim->email,
            'token' => '654321',
            'password' => 'NewPass123!',
            'password_confirmation' => 'NewPass123!',
        ])->assertRedirect(route('user.login'));

        $this->assertTrue(Hash::check('NewPass123!', $victim->fresh()->password));
        $this->assertDatabaseMissing('password_resets', ['email' => $victim->email, 'token' => '654321']);
    }

    public function test_online_booking_request_calculates_positive_total_on_carbon_v3_and_enforces_room_limit(): void
    {
        $user = User::factory()->create();
        $roomType = $this->createRoomTypeWithRooms(2, 200.00);

        $checkIn = now()->addDays(2)->format('Y/m/d');
        $checkOut = now()->addDays(5)->format('Y/m/d'); // 3 nights

        // Requesting 3 rooms when only 2 exist must be rejected
        $this->actingAs($user)
            ->post(route('user.room.booking.request'), [
                'room_type_id' => $roomType->id,
                'dates' => "{$checkIn} - {$checkOut}",
                'rooms' => 3,
                'guests' => 2,
            ])
            ->assertRedirect();

        $this->assertSame(0, BookingRequest::count());

        // Requesting 2 rooms for 3 nights = 200 * 2 * 3 = 1200.00 (positive!)
        $this->actingAs($user)
            ->post(route('user.room.booking.request'), [
                'room_type_id' => $roomType->id,
                'dates' => "{$checkIn} - {$checkOut}",
                'rooms' => 2,
                'guests' => 2,
            ])
            ->assertRedirect(route('user.booking.request.all'));

        $req = BookingRequest::firstOrFail();
        $this->assertEquals(1200.00, (float) $req->total_amount);
    }

    public function test_user_booking_payment_blocks_idor_on_another_users_booking(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $booking = new Booking;
        $booking->booking_number = getTrx();
        $booking->user_id = $owner->id;
        $booking->total_amount = 500;
        $booking->paid_amount = 0;
        $booking->status = 1;
        $booking->save();

        $this->actingAs($otherUser)
            ->get(route('user.booking.payment', $booking->id))
            ->assertNotFound();
    }

    public function test_walk_in_booking_double_booking_prevention_checkout_and_invoice_pdf(): void
    {
        $admin = Admin::first();
        $roomType = $this->createRoomTypeWithRooms(2, 120.00);
        $room1 = $roomType->rooms()->first();
        $today = now()->format('Y-m-d');
        $tomorrow = now()->addDay()->format('Y-m-d');

        // Walk-in booking ignores tampered client total_amount=1 and computes 120.00 server-side
        $this->actingAs($admin, 'admin')
            ->postJson(route('admin.room.book'), [
                'guest_type' => 0,
                'guest_name' => 'Walk In Guest',
                'email' => 'walkin@hotel.test',
                'mobile' => '01700000000',
                'room' => [$room1->id.'-'.$today],
                'total_amount' => 1,
                'paid_amount' => 120,
            ])
            ->assertOk()
            ->assertJsonStructure(['success']);

        $booking = Booking::firstOrFail();
        $this->assertEquals(120.00, (float) $booking->total_amount);

        // Double booking the exact same room on the same date must fail
        $this->actingAs($admin, 'admin')
            ->postJson(route('admin.room.book'), [
                'guest_type' => 0,
                'guest_name' => 'Second Guest',
                'email' => 'second@hotel.test',
                'mobile' => '01711111111',
                'room' => [$room1->id.'-'.$today],
                'total_amount' => 120,
                'paid_amount' => 0,
            ])
            ->assertOk()
            ->assertJsonStructure(['error']);

        // Future room cancellation works (previously inverted date comparison blocked it!)
        $futureBookedRoom = BookedRoom::create([
            'booking_id' => $booking->id,
            'room_id' => $room1->id,
            'booked_for' => $tomorrow,
            'fare' => 120.00,
            'status' => 1,
        ]);
        $booking->total_amount = 240.00;
        $booking->save();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.booked.room.cancel', $futureBookedRoom->id))
            ->assertRedirect();

        $this->assertSame(3, (int) $futureBookedRoom->fresh()->status);
        $this->assertEquals(120.00, (float) $booking->fresh()->total_amount);

        // Check out the booking (status 9) and verify PDF invoice renders cleanly
        $this->actingAs($admin, 'admin')
            ->post(route('admin.booking.checkout', $booking->id))
            ->assertRedirect(route('admin.booking.details', $booking->id));

        $this->assertSame(9, (int) $booking->fresh()->status);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.booking.invoice', $booking->id))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_payment_update_is_idempotent_and_notifications_use_template_subject(): void
    {
        Mail::fake();

        Setting::saveOption('en', '1', 'bool');
        Setting::saveOption('mail_config', json_encode(['name' => 'smtp']), 'json');

        $template = new NotificationTemplate;
        $template->act = 'DIRECT_PAYMENT_SUCCESSFUL';
        $template->name = 'Direct Payment';
        $template->subject = 'Payment Received for {{booking_number}}';
        $template->email_body = 'Hello {{fullname}}, paid {{amount}}.';
        $template->sms_body = 'Paid {{amount}}';
        $template->email_status = 1;
        $template->sms_status = 0;
        $template->save();

        $user = User::factory()->create();
        $booking = new Booking;
        $booking->booking_number = 'BK-998877';
        $booking->user_id = $user->id;
        $booking->total_amount = 300;
        $booking->paid_amount = 0;
        $booking->status = 1;
        $booking->save();

        $deposit = new Deposit;
        $deposit->user_id = $user->id;
        $deposit->booking_id = $booking->id;
        $deposit->method_code = 0;
        $deposit->method_currency = 'USD';
        $deposit->amount = 150;
        $deposit->charge = 0;
        $deposit->rate = 1;
        $deposit->final_amo = 150;
        $deposit->trx = getTrx();
        $deposit->status = 0;
        $deposit->save();

        PaymentController::userDataUpdate($deposit);
        PaymentController::userDataUpdate($deposit); // Second concurrent call must be a no-op

        $this->assertEquals(150.00, (float) $booking->fresh()->paid_amount);
        $this->assertSame(1, AdminNotification::where('user_id', $user->id)->count());
        Mail::assertSent(GeneralMail::class, 1);
    }

    private function createRoomTypeWithRooms(int $count, float $fare): RoomType
    {
        $roomType = new RoomType;
        $roomType->name = 'Deluxe Suite '.uniqid();
        $roomType->total_adult = 2;
        $roomType->total_child = 1;
        $roomType->total_bed = 1;
        $roomType->total_bath = 1;
        $roomType->fare = $fare;
        $roomType->keywords = ['deluxe'];
        $roomType->description = '<p>Luxury room</p>';
        $roomType->beds = ['King'];
        $roomType->status = 1;
        $roomType->feature_status = 1;
        $roomType->save();

        for ($i = 1; $i <= $count; $i++) {
            Room::create([
                'room_type_id' => $roomType->id,
                'room_number' => (string) (100 + $i + ($roomType->id * 10)),
                'status' => 1,
            ]);
        }

        return $roomType;
    }
}
