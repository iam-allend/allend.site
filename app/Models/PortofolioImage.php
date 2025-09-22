<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortofolioImage extends Model
{
    use HasFactory;

    protected $table = 'portofolio_image';
    protected $primaryKey = 'id_portofImage';

    protected $fillable = [
        'id_portofolio',
        'url_path',
    ];

    public function portofolio()
    {
        return $this->belongsTo(Portofolio::class, 'id_portofolio');
    }
}
