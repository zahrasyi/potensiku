<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    protected $fillable = [
        'user_id',
        'kode_sesi',
        'status',
        'penelusuran_completed_at',
        'refleksi_completed_at',
        'pengembangan_completed_at',
        'portofolio_completed_at',
        'minat_dominan_id',
        'bakat_dominan_id',
        'skor_cf_tertinggi',
        'catatan_refleksi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function minatDominan()
    {
        return $this->belongsTo(QuestionDomain::class, 'minat_dominan_id');
    }

    public function bakatDominan()
    {
        return $this->belongsTo(Competency::class, 'bakat_dominan_id');
    }

    public function answers()
    {
        return $this->hasMany(AssessmentAnswer::class);
    }

    public function competencyScores()
    {
        return $this->hasMany(AssessmentCompetencyScore::class)->orderBy('peringkat');
    }

    public function ukmRecommendations()
    {
        return $this->hasMany(AssessmentUkmRecommendation::class)->orderBy('peringkat');
    }
}