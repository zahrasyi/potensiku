<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ukm extends Model
{
    protected $fillable = ['nama', 'slug', 'kategori', 'olah', 'gambar', 'deskripsi', 'is_active'];

    public function competencies()
    {
        return $this->belongsToMany(Competency::class, 'competency_ukm')
            ->withPivot('bobot_pakar')
            ->withTimestamps();
    }

    public function recommendations()
    {
        return $this->hasMany(AssessmentUkmRecommendation::class);
    }
}