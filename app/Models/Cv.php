<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cv extends Model
{
    use HasFactory;

    protected $table = 'cv';
    protected $primaryKey = 'id_cv';

    protected $fillable = [
        'url_path',
        'is_active',
    ];
}
