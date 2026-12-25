<?php

namespace App\Services\DB;

use App\Models\HomeSetting;
use Illuminate\Http\UploadedFile;

class HomeSetupService
{
    public function __construct() {}

    public function updateThemeChoice(array $data): bool
    {
        return HomeSetting::updateArray([
            'theme_choice' => $data['theme'],
            'theme_version' => $data['version'],
        ]);
    }

    public function updateBannerVersion(array $data, string $version)
    {
        $prefix = 'theme_version_'.$version.'_';

        foreach ($data as $key => $value) {
            if ($key === 'image' && $value instanceof UploadedFile) {
                $value = fileUploader($value, null, null, homeSetting($prefix.$key));
            }

            HomeSetting::saveOption($prefix.$key, $value);
        }

        return true;
    }

    /**
     * Get home section enable/disable customizations
     */
    public function customizations(): array
    {
        $cs = HomeSetting::where('name', 'like', 'section_enable_%')->get()->pluck('value', 'name');

        return [
            'searchEnable' => isset($cs['section_enable_search']) ? isTrue($cs['section_enable_search']) : false,
            'introEnable' => isset($cs['section_enable_introduction']) ? isTrue($cs['section_enable_introduction']) : false,
            'featuredRoomEnable' => isset($cs['section_enable_featured_room']) ? isTrue($cs['section_enable_featured_room']) : false,
            'featuredServiceEnable' => isset($cs['section_enable_featured_service']) ? isTrue($cs['section_enable_featured_service']) : false,
            'statisticsEnable' => isset($cs['section_enable_statistics']) ? isTrue($cs['section_enable_statistics']) : false,
            'videoEnable' => isset($cs['section_enable_video']) ? isTrue($cs['section_enable_video']) : false,
            'featuredPackageEnable' => isset($cs['section_enable_featured_package']) ? isTrue($cs['section_enable_featured_package']) : false,
            'testimonialEnable' => isset($cs['section_enable_testimonial']) ? isTrue($cs['section_enable_testimonial']) : false,
            'facilityEnable' => isset($cs['section_enable_facility']) ? isTrue($cs['section_enable_facility']) : false,
            'brandEnable' => isset($cs['section_enable_brand']) ? isTrue($cs['section_enable_brand']) : false,
            'topFooterEnable' => isset($cs['section_enable_top_footer']) ? isTrue($cs['section_enable_top_footer']) : false,
            'copyrightEnable' => isset($cs['section_enable_copyright']) ? isTrue($cs['section_enable_copyright']) : false,
        ];
    }

    /**
     * Update section hide/show customizations
     */
    public function updateCustomizations(array $inputs = []): bool
    {
        $cs = HomeSetting::where('name', 'like', 'section_enable_%')->get()->pluck('value', 'name')->toArray();

        foreach ($inputs as $key => $value) {
            $textKey = 'section_enable_'.$key;
            unset($cs[$textKey]);
            HomeSetting::saveOption($textKey, isTrue($value) ? '1' : '0', 'bool');
        }

        foreach (array_keys($cs) as $textKey) {
            HomeSetting::saveOption($textKey, '0', 'bool');
        }

        return true;
    }
}
