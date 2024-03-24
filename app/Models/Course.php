<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'courses';
    protected $fillable = [
        'name',
        'code',
        'type',
        'credit',
        'number_of_assessment',
        'syllabus',
        'owner_id',
        'assistant_id',
        'created_by',
        'updated_by',
    ];

    const COURSE_TYPE = [
        'theory_course' => 'Theory Course',
        'project_base_course' => 'Project Base Course'
    ];

    const SYLLABUS = [
        'software_engineering' => 'Software Engineering',
        'cyber_security' => 'Cyber Security',
        'data_science' => 'Data Science',
        'cloud_computer' => 'Cloud Computer',
    ];
}
