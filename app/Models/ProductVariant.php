<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use SoftDeletes;

    protected $table = 'product_variants';
    protected $fillable = ['product_id', 'sku', 'price', 'stock'];

    public function product() { return $this->belongsTo(Product::class); }
    public function attributes() { return $this->hasMany(VariantAttribute::class, 'variant_id'); }
}
