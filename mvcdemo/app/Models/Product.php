<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $table='product';
        protected $fillable=['products_name','products_description'];
        //protected $guarded = ['id'];
      
}
