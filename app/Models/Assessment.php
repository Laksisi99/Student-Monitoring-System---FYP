<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assessment extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = "assessments";
    protected $fillable = [
        "batch_code",
        "assessment_type",
        "semester",
    ];
    const ASSESSMENT_TYPE = [
        'assessments' => 'Assessments',
        'mid_exam' => 'Mid Exam',
        'end_exam' => 'End Exam',
    ];
}
