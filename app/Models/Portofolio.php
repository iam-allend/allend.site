<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    use HasFactory;

    protected $table = 'portofolio';
    protected $primaryKey = 'id_portofolio';

    protected $fillable = [
        'id_fieldExperience',
        'title',
        'description',
        'role',
        'start',
        'end',
        'status',
        'url_project',
        'url_github',
    ];

    public function fieldExperience()
    {
        return $this->belongsTo(FieldExperience::class, 'id_fieldExperience');
    }

    public function images()
    {
        return $this->hasMany(PortofolioImage::class, 'id_portofolio');
    }

    public function techs()
    {
        return $this->belongsToMany(Tech::class, 'tech_pivot', 'id_portofolio', 'id_tech');
    }
}
