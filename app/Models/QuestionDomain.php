<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionDomain extends Model
{
    protected $fillable = ['jenis', 'tahap', 'urutan', 'nama_domain'];

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('nomor_urut');
    }
}