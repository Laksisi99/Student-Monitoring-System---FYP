<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssessmentResult extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = "assessments_results";
    protected $fillable = [
        "result",
    ];

    public static function calculateGrade($result)
    {
        $result = intval($result);
        if ($result >= 85 && $result <= 100) {
            return ['grade' => 'A+', 'grade_points' => 4.00];
        } elseif ($result >= 80 && $result <= 84) {
            return ['grade' => 'A', 'grade_points' => 4.00];
        } elseif ($result >= 75 && $result <= 79) {
            return ['grade' => 'A-', 'grade_points' => 3.70];
        } elseif ($result >= 70 && $result <= 74) {
            return ['grade' => 'B+', 'grade_points' => 3.30];
        } elseif ($result >= 65 && $result <= 69) {
            return ['grade' => 'B', 'grade_points' => 3.00];
        } elseif ($result >= 60 && $result <= 64) {
            return ['grade' => 'B-', 'grade_points' => 2.70];
        } elseif ($result >= 55 && $result <= 59) {
            return ['grade' => 'C+', 'grade_points' => 2.30];
        } elseif ($result >= 50 && $result <= 54) {
            return ['grade' => 'C', 'grade_points' => 2.00];
        } elseif ($result >= 45 && $result <= 49) {
            return ['grade' => 'C-', 'grade_points' => 1.70];
        } elseif ($result >= 40 && $result <= 44) {
            return ['grade' => 'D+', 'grade_points' => 1.30];
        } elseif ($result >= 35 && $result <= 39) {
            return ['grade' => 'D', 'grade_points' => 1.00];
        } elseif ($result >= 0 && $result <= 34) {
            return ['grade' => 'E', 'grade_points' => 0.00];
        } else {
            return ['grade' => 'Invalid', 'grade_points' => 0.00];
        }
    }

    public static function predictionLabel($label)
    {
        if ($label == 1) {
            return 'You are in Danger ! Please Work Hard 🚨🚨🚨';
        } elseif ($label == 2) {
            return 'Do not continue this progress. You will fail ! Please Work Hard 🚨🚨';
        } elseif ($label == 3) {
            return 'Not so impressive ! Please Work Hard 🚨';
        } elseif ($label == 4) {
            return 'Need to work hard to achieve best results ⚠️';
        } elseif ($label == 5) {
            return 'Not Bad, But Need Improve 👍';
        } elseif ($label == 6) {
            return 'Out of Danger , But you can do more 👍👍';
        } elseif ($label == 7) {
            return 'Good 👍👍👍';
        } elseif ($label == 8) {
            return 'Good Job, Continue 👍😃';
        } elseif ($label == 9) {
            return 'Impressive, Continue 🤜🤛';
        } elseif ($label == 10) {
            return 'Excellent! Keep it up ✌️';
        }
    }
}
