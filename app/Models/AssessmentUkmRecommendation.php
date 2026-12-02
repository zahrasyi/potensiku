<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentUkmRecommendation extends Model
{
    protected $fillable = ['assessment_id', 'ukm_id', 'skor_cf', 'persentase_kecocokan', 'peringkat'];

    public function assessment() { return $this->belongsTo(Assessment::class); }
    public function ukm() { return $this->belongsTo(Ukm::class); }
}