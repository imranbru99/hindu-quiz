<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DharmaCard extends Model
{
    protected $table = 'dharma_cards';

    protected $fillable = ['question_text', 'answer_line', 'source_name', 'age_band', 'points', 'checked', 'explanation'];

    protected $casts = ['checked' => 'boolean'];
}
