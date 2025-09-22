<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tech extends Model
{
    use HasFactory;

    protected $table = 'tech';
    protected $primaryKey = 'id_tech';

    protected $fillable = [
        'id_skillType',
        'name',
    ];

    public function skillType()
    {
        return $this->belongsTo(SkillType::class, 'id_skillType');
    }

    public function portofolios()
    {
        return $this->belongsToMany(Portofolio::class, 'tech_pivot', 'id_tech', 'id_portofolio');
    }
}
