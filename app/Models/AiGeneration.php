<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiGeneration extends Model
{
    protected $fillable = [
        'prompt_text',
        'generated_image_url',
        'design_details',
    ];

    protected $casts = [
        'design_details' => 'array',
    ];
}