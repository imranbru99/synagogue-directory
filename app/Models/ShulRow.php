<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShulRow extends Model
{
    protected $table = 'shul_rows';

    protected $fillable = ['shul_name', 'rabbi_name', 'nusach', 'phone_no', 'city_name', 'member', 'updated_on', 'note'];

    protected $casts = ['member' => 'boolean', 'updated_on' => 'date'];
}
