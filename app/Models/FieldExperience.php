<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldExperience extends Model
{
    use HasFactory;

    protected $table = 'field_experience';
    protected $primaryKey = 'id_fieldExperience';

    protected $fillable = [
        'title',
        'description',
        'years',
        'sort_order',
    ];

    public function portofolios()
    {
        return $this->hasMany(Portofolio::class, 'id_fieldExperience');
    }
}
