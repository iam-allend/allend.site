<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkillType extends Model
{
    protected $table = 'skill_type';
    protected $primaryKey = 'id_skillType';
    public $timestamps = false; // kalau tabel kamu tidak ada created_at/updated_at

    protected $fillable = [
        'name',
        'description'
    ];

    // relasi ke Tech (nanti Tech belongsTo SkillType)
    public function techs()
    {
        return $this->hasMany(Tech::class, 'id_skillType', 'id_skillType');
    }
    
}
