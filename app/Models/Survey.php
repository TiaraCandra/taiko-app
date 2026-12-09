<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'business_sector',
        'invite_token',
        'respondent_name',
        'respondent_role',
        'score_ov',
        'score_ldi',
        'score_ins',
        'score_ops',
        'score_weq',
        'score_ect',
        'total_percentage',
        'health_category',
        'recommendation',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}