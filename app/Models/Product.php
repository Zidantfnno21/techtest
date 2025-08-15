<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    
    protected $table = 'MS_PRODUCT';
    protected $primaryKey = 'ID';
    protected $fillable = ['NamaProduk', 'Qty'];
}
