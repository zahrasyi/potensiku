<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentCompetencyScore extends Model
{
    protected $fillable = ['assessment_id', 'competency_id', 'cf_gabungan', 'persentase', 'peringkat'];

    public function assessment() { return $this->belongsTo(Assessment::class); }
    public function competency() { return $this->belongsTo(Competency::class); }
}