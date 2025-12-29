<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $guarded =
    [];

    public function warehouses(){
        return $this->belongsTo(WareHouse::class,'warehouse_id');
    }


    public function brands(){
        return $this->belongsTo(Brand::class,'brand_id');
    }
    public function suppliers(){
        return $this->belongsTo(Supplier::class,'supplier_id');
    }
    public function images(){
        return $this->hasMany(ProductImage::class,'product_id');
    }
    public function categories(){
        return $this->belongsTo(ProductCategory::class,'category_id','id');
    }

}
