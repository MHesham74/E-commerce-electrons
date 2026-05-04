<?php

namespace App\Models\Dashboard;

use Illuminate\Database\Eloquent\Model;
use App\Models\Dashboard\Product;

class Image extends Model
{
    protected $fillable = ['images_paths', 'product_id'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
