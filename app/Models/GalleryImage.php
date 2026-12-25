<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    protected $fillable = [
        'gallery_id',
        'image',
        'caption',
        'serial',
    ];

    public function galleries()
    {
        return $this->belongsTo(Gallery::class, 'gallery_id', 'id');
    }

    public static function removeFile($galleryImage)
    {

        $filePath = rtrim(getFilePath('galleryImage'), '/').'/';
        fileManager()->removeFile($filePath.$galleryImage->image);
        fileManager()->removeFile($filePath.'thumb_'.$galleryImage->image);

        $galleryImage->delete();

        return true;
    }
}
