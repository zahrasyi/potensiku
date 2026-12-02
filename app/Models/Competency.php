<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Competency extends Model
{
    protected $fillable = ['code', 'name', 'dimensi_biopsikososial', 'description'];

    public function ukms()
    {
        return $this->belongsToMany(Ukm::class, 'competency_ukm')
            ->withPivot('bobot_pakar')
            ->withTimestamps();
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function assessmentScores()
    {
        return $this->hasMany(AssessmentCompetencyScore::class);
    }
}