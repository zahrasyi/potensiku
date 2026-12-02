<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentAnswer extends Model
{
    protected $fillable = ['assessment_id', 'question_id', 'nilai_user', 'cf_item', 'catatan_bukti'];

    public function assessment() { return $this->belongsTo(Assessment::class); }
    public function question() { return $this->belongsTo(Question::class); }
}