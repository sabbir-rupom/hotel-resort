<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\HomeSetting;
use App\Models\Page;
use Illuminate\Database\Seeder;

class FrontendSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        cache()->flush();

        $this->addHomeSettings();

        $this->addDefaultBlogCategory();

        $this->addDefaultPages();
    }

    /**
     * Add default homepage parameters
     *
     * @return void
     */
    private function addHomeSettings()
    {
        $settings = [
            [
                'name' => 'theme_version_static_image',
                'value' => '',
                'data_type' => 'string',
            ],
            [
                'name' => 'theme_version_static_title',
                'value' => 'Slider Title',
                'data_type' => 'string',
            ],
            [
                'name' => 'theme_version_static_subtitle',
                'value' => 'Slider Subtitle',
                'data_type' => 'string',
            ],
            [
                'name' => 'theme_version_static_button_text',
                'value' => 'Get Started',
                'data_type' => 'string',
            ],
            [
                'name' => 'section_enable_introduction',
                'value' => 0,
                'data_type' => 'bool',
            ],
            [
                'name' => 'section_enable_featured_room',
                'value' => 0,
                'data_type' => 'bool',
            ],
            [
                'name' => 'section_enable_featured_service',
                'value' => 0,
                'data_type' => 'bool',
            ],
            [
                'name' => 'section_enable_video',
                'value' => 0,
                'data_type' => 'bool',
            ],
            [
                'name' => 'section_enable_featured_package',
                'value' => 0,
                'data_type' => 'bool',
            ],
            [
                'name' => 'theme_choice',
                'value' => 'one',
                'data_type' => 'string',
            ],
            [
                'name' => 'section_enable_facility',
                'value' => 0,
                'data_type' => 'bool',
            ],
            [
                'name' => 'section_enable_testimonial',
                'value' => 0,
                'data_type' => 'bool',
            ],
            [
                'name' => 'section_enable_brand',
                'value' => 0,
                'data_type' => 'bool',
            ],
            [
                'name' => 'section_enable_top_footer',
                'value' => 0,
                'data_type' => 'bool',
            ],
            [
                'name' => 'section_enable_copyright',
                'value' => 0,
                'data_type' => 'bool',
            ],
        ];

        foreach ($settings as $setting) {
            HomeSetting::updateOrCreate(
                ['name' => $setting['name']],
                ['value' => $setting['value'], 'data_type' => $setting['data_type']]
            );
        }
    }

    /**
     * Add default blog category
     *
     * @return void
     */
    private function addDefaultBlogCategory()
    {
        BlogCategory::firstOrCreate(['name' => 'Undefined']);
    }

    /**
     * Create default frontend pages
     *
     * @return void
     */
    private function addDefaultPages()
    {
        $pages = [
            ['name' => 'Home', 'slug' => 'home', 'is_default' => 1],
            ['name' => 'Rooms', 'slug' => 'rooms', 'is_default' => 1],
            ['name' => 'Services', 'slug' => 'services', 'is_default' => 1],
            ['name' => 'Blog', 'slug' => 'blog', 'is_default' => 1],
            ['name' => 'Gallery', 'slug' => 'gallery', 'is_default' => 1],
            ['name' => 'FAQs', 'slug' => 'faq', 'is_default' => 1],
            ['name' => 'Contact', 'slug' => 'contact', 'is_default' => 1],
        ];

        foreach ($pages as $page) {
            Page::firstOrCreate(['slug' => $page['slug']], $page);
        }
    }
}
