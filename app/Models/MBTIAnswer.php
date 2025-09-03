<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MbtiAnswer extends Model
{
    use HasFactory;

    protected $table = 'mbti_answers';

    protected $fillable = [
        'user_id',
        'quiz_id',
        'question_id',
        'answer',
    ];
}
