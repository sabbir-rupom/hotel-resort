<?php

namespace App\Traits;

trait FileInfo
{
    /*
    |--------------------------------------------------------------------------
    | File Information
    |--------------------------------------------------------------------------
    |
    | This trait basically contain the path of files and size of images.
    | All information are stored as an array. Developer will be able to access
    | this info as method and property using FileManager class.
    |
    */

    public function fileInfo()
    {
        $data['default'] = [
            'path' => 'resources/images/default.png',
        ];
        $data['extensions'] = [
            'path' => 'resources/images/extensions',
            'size' => '36x36',
        ];
        $data['gateway'] = [
            'path' => 'uploads/gateway',
            'size' => '800x800',
        ];
        $data['withdrawVerify'] = [
            'path' => 'uploads/verify/withdraw',
        ];
        $data['depositVerify'] = [
            'path' => 'uploads/verify/deposit',
        ];
        $data['verify'] = [
            'path' => 'uploads/verify',
        ];
        $data['withdrawMethod'] = [
            'path' => 'uploads/withdraw/method',
            'size' => '800x800',
        ];
        $data['ticket'] = [
            'path' => 'uploads/support',
        ];
        $data['language'] = [
            'path' => 'uploads/lang',
            'size' => '60x40',
        ];
        $data['logoIcon'] = [
            'path' => 'uploads/logoIcon',
        ];
        $data['favicon'] = [
            'path' => 'uploads/logoIcon',
            'size' => '128x128',
        ];
        $data['seo'] = [
            'path' => 'uploads/seo',
            'size' => '1180x600',
        ];
        $data['userProfile'] = [
            'path' => 'uploads/user/profile',
            'size' => '350x300',
        ];
        $data['adminProfile'] = [
            'path' => 'uploads/admin/profile',
            'size' => '400x400',
        ];
        $data['receptionistProfile'] = [
            'path' => 'uploads/receptionist/profile',
            'size' => '400x400',
        ];
        $data['roomTypeImage'] = [
            'path' => 'uploads/roomType',
            'size' => '1000x500',
        ];
        $data['galleryImage'] = [
            'path' => 'uploads/galleryImage',
            'size' => '1280x800',
            'thumb' => '100x70',
        ];
        $data['brand'] = [
            'path' => 'uploads/brand',
            'size' => '100x100',
        ];

        return $data;
    }
}
