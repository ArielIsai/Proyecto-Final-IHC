<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatAplicativo extends Model
{
    protected $table = 'cat_aplicativos';
    public $timestamps = false;
    protected $fillable = ['nombre', 'url'];
}
