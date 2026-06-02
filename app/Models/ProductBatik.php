<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    use InteractsWithMedia;
    protected $table = 'productbatik';

    protected $fillable = [
        'id_productbatik',
        'nama_motif',
        'no_haki',
        'tahun_haki',
        'product_description_long'
    ];

}