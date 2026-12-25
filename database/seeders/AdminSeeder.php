<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Form;
use App\Models\Gateway;
use App\Models\GatewayCurrency;
use App\Models\Language;
use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = Admin::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Super Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('11223344'),
                'status' => 1,
            ]
        );

        $this->addSettings();

        $language = $this->addDefaultLanguage();

        $this->addDefaultMenus($language);

        $this->additionalQueries();
    }

    /**
     * Insert required data in relevant tables
     *
     * @return void
     */
    private function additionalQueries()
    {
        $form = Form::updateOrCreate([
            'id' => 1,
        ], [
            'act' => 'manual_deposit',
            'form_data' => json_encode([]),
        ]);

        /**
         * Add basic cash payment currency for Admin
         */
        $gateway = Gateway::updateOrCreate(
            ['alias' => 'cash_payment'],
            [
                'form_id' => $form->id,
                'code' => 0,
                'name' => 'Cash Payment',
                'description' => 'Manual Payment Entry Data for Admin/Receptionist',
                'status' => 0,
                'gateway_parameters' => json_encode([]),
                'supported_currencies' => json_encode([]),
            ]
        );

        GatewayCurrency::updateOrCreate(
            ['gateway_alias' => $gateway->alias, 'method_code' => $gateway->code],
            [
                'name' => 'Cash Payment',
                'currency' => 'USD',
                'min_amount' => 1.00,
                'max_amount' => 1000000.00,
                'rate' => 1.00,
                'gateway_parameters' => json_encode([]),
            ]
        );

    }

    /**
     * Insert default language information
     */
    private function addDefaultLanguage(): Language
    {
        $language = Language::updateOrCreate(
            ['code' => 'en'],
            [
                'name' => 'English',
                'native' => 'English',
                'is_default' => 1,
            ]
        );

        Cache::put('language_default', $language, 100000);

        return $language;
    }

    /**
     * Add default menus
     *
     * @return void
     */
    private function addDefaultMenus(Language $language)
    {
        Menu::updateOrCreate(
            ['slug' => slugify('Main Menu '.$language->name), 'language' => $language->code],
            [
                'name' => 'Main Menu '.$language->name,
                'links' => json_encode($this->mainMenuItems()),
                'is_main' => true,
            ]
        );

        Menu::updateOrCreate(
            ['slug' => 'quick-link', 'language' => $language->code],
            [
                'name' => 'Quick Links',
                'links' => json_encode([]),
                'is_main' => false,
            ]
        );
    }

    /**
     * Get primary menu item list
     */
    private function mainMenuItems(): array
    {
        return [
            [
                'url' => '#',
                'text' => 'Home',
                'target' => 'top',
                'submenu' => [
                    [
                        'url' => '#',
                        'text' => 'Theme 1',
                        'target' => 'top',
                        'submenu' => [
                            [
                                'url' => route('home', ['theme' => 'one', 'home' => 'static']),
                                'text' => 'Static',
                                'target' => 'self',
                            ],
                            [
                                'url' => route('home', ['theme' => 'one', 'home' => 'slider']),
                                'text' => 'Slider',
                                'target' => 'self',
                            ],
                            [
                                'url' => route('home', ['theme' => 'one', 'home' => 'video']),
                                'text' => 'Video',
                                'target' => 'self',
                            ],
                            [
                                'url' => route('home', ['theme' => 'one', 'home' => 'particles']),
                                'text' => 'Particles',
                                'target' => 'self',
                            ],
                            [
                                'url' => route('home', ['theme' => 'one', 'home' => 'water']),
                                'text' => 'Water',
                                'target' => 'self',
                            ],
                            [
                                'url' => route('home', ['theme' => 'one', 'home' => 'parallax']),
                                'text' => 'Parallax',
                                'target' => 'self',
                            ],
                        ],
                    ],
                    [
                        'url' => '#',
                        'text' => 'Theme 2',
                        'target' => 'top',
                        'submenu' => [
                            [
                                'url' => route('home', ['theme' => 'two', 'home' => 'static']),
                                'text' => 'Static',
                                'target' => 'self',
                            ],
                            [
                                'url' => route('home', ['theme' => 'two', 'home' => 'slider']),
                                'text' => 'Slider',
                                'target' => 'self',
                            ],
                            [
                                'url' => route('home', ['theme' => 'two', 'home' => 'video']),
                                'text' => 'Video',
                                'target' => 'self',
                            ],
                            [
                                'url' => route('home', ['theme' => 'two', 'home' => 'particles']),
                                'text' => 'Particles',
                                'target' => 'self',
                            ],
                            [
                                'url' => route('home', ['theme' => 'two', 'home' => 'water']),
                                'text' => 'Water',
                                'target' => 'self',
                            ],
                            [
                                'url' => route('home', ['theme' => 'two', 'home' => 'parallax']),
                                'text' => 'Parallax',
                                'target' => 'self',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'url' => '#',
                'text' => 'Pages',
                'target' => 'top',
                'submenu' => [
                    [
                        'url' => url('about'),
                        'text' => 'About Us',
                        'target' => 'self',
                        'submenu' => false,
                    ],
                    [
                        'url' => url('faq'),
                        'text' => 'FAQs',
                        'target' => 'self',
                        'submenu' => false,
                    ],
                    [
                        'url' => url('terms'),
                        'text' => 'Terms & Conditions',
                        'target' => 'self',
                        'submenu' => false,
                    ],
                ],
            ],
            [
                'url' => url('rooms'),
                'text' => 'Rooms',
                'target' => 'self',
                'submenu' => false,
            ],
            // [
            //     'url' => url('services'),
            //     'text' => 'Services',
            //     'target' => 'self',
            //     'submenu' => false
            // ],
            [
                'url' => url('blog'),
                'text' => 'Blog',
                'target' => 'self',
                'submenu' => false,
            ],
            [
                'url' => url('gallery'),
                'text' => 'Gallery',
                'target' => 'self',
                'submenu' => false,
            ],
            [
                'url' => url('contact'),
                'text' => 'Contact',
                'target' => 'self',
                'submenu' => false,
            ],
        ];
    }

    /**
     * Add default settings parameters
     *
     * @return void
     */
    private function addSettings()
    {
        $settings = [
            [
                'name' => 'site_name',
                'value' => 'Hotel Booking Manager',
                'data_type' => 'string',
            ],
            [
                'name' => 'company_address',
                'value' => 'Dhaka, Bangladesh',
                'data_type' => 'string',
            ],
            [
                'name' => 'support_contact',
                'value' => '0123456789',
                'data_type' => 'string',
            ],
            [
                'name' => 'support_email',
                'value' => 'support@example.com',
                'data_type' => 'string',
            ],
            [
                'name' => 'cur_text',
                'value' => 'US Dollar',
                'data_type' => 'string',
            ],
            [
                'name' => 'cur_sym',
                'value' => '$',
                'data_type' => 'string',
            ],
            [
                'name' => 'email_from',
                'value' => 'info@nextitbd.com',
                'data_type' => 'string',
            ],
            [
                'name' => 'email_template',
                'value' => '',
                'data_type' => 'text',
            ],
            [
                'name' => 'sms_body',
                'value' => '',
                'data_type' => 'text',
            ],
            [
                'name' => 'sms_from',
                'value' => 'SMS From TSK Admin',
                'data_type' => 'string',
            ],
            [
                'name' => 'mail_config',
                'value' => json_encode([]),
                'data_type' => 'json',
            ],
            [
                'name' => 'sms_config',
                'value' => json_encode([]),
                'data_type' => 'json',
            ],
            [
                'name' => 'global_shortcodes',
                'value' => json_encode([]),
                'data_type' => 'json',
            ],
            [
                'name' => 'kv',
                'value' => '0',
                'data_type' => 'bool',
            ],
            [
                'name' => 'ev',
                'value' => '0',
                'data_type' => 'bool',
            ],
            [
                'name' => 'en',
                'value' => '0',
                'data_type' => 'bool',
            ],
            [
                'name' => 'sv',
                'value' => '0',
                'data_type' => 'bool',
            ],
            [
                'name' => 'sn',
                'value' => '0',
                'data_type' => 'bool',
            ],
            [
                'name' => 'maintenance_mode',
                'value' => '0',
                'data_type' => 'int',
            ],
            [
                'name' => 'force_ssl',
                'value' => '0',
                'data_type' => 'bool',
            ],
            [
                'name' => 'secure_password',
                'value' => '0',
                'data_type' => 'bool',
            ],
            [
                'name' => 'agree',
                'value' => '1',
                'data_type' => 'bool',
            ],
            [
                'name' => 'registration',
                'value' => '1',
                'data_type' => 'bool',
            ],
            [
                'name' => 'system_info',
                'value' => json_encode([]),
                'data_type' => 'json',
            ],
            [
                'name' => 'color_base',
                'value' => '2E6F5E',
                'data_type' => 'string',
            ],
            [
                'name' => 'preloader_status',
                'value' => 0,
                'data_type' => 'bool',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['name' => $setting['name']],
                ['value' => $setting['value'], 'data_type' => $setting['data_type']]
            );
        }
    }
}
