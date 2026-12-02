<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DharmaQuizCard extends Model
{
    protected $table = 'dharma_quiz_cards';

    protected $fillable = ['question_text', 'answer_line', 'sutta_source', 'age_band', 'points', 'checked', 'explanation'];

    protected $casts = ['checked' => 'boolean'];
}
