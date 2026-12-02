<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'question_domain_id',
        'competency_id',
        'nomor_urut',
        'pertanyaan',
        'bobot_pakar',
        'is_active',
    ];

    public function domain()
    {
        return $this->belongsTo(QuestionDomain::class, 'question_domain_id');
    }

    public function competency()
    {
        return $this->belongsTo(Competency::class);
    }
}