<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assessment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'placement_id',
        'student_id',
        'assessor_id',
        'assessor_type',
        'assessment_type',
        'assessment_date',
        'discipline_score',
        'responsibility_score',
        'cooperation_score',
        'initiative_score',
        'attendance_score',
        'technical_skill_score',
        'communication_score',
        'problem_solving_score',
        'work_quality_score',
        'work_speed_score',
        'knowledge_score',
        'application_score',
        'total_score',
        'grade',
        'strengths',
        'weaknesses',
        'recommendations',
        'comments',
        'status',
    ];

    protected $casts = [
        'assessment_date' => 'date',
        'total_score' => 'decimal:2',
    ];

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessor_id');
    }

    public function calculateTotalScore(): float
    {
        $attitudeScores = array_filter([
            $this->discipline_score,
            $this->responsibility_score,
            $this->cooperation_score,
            $this->initiative_score,
            $this->attendance_score,
        ]);

        $skillScores = array_filter([
            $this->technical_skill_score,
            $this->communication_score,
            $this->problem_solving_score,
            $this->work_quality_score,
            $this->work_speed_score,
        ]);

        $knowledgeScores = array_filter([
            $this->knowledge_score,
            $this->application_score,
        ]);

        $attitudeAvg = count($attitudeScores) ? array_sum($attitudeScores) / count($attitudeScores) : 0;
        $skillAvg = count($skillScores) ? array_sum($skillScores) / count($skillScores) : 0;
        $knowledgeAvg = count($knowledgeScores) ? array_sum($knowledgeScores) / count($knowledgeScores) : 0;

        // Weighted: Attitude 30%, Skills 50%, Knowledge 20%
        return round(($attitudeAvg * 0.3) + ($skillAvg * 0.5) + ($knowledgeAvg * 0.2), 2);
    }

    public function determineGrade(): string
    {
        $score = $this->total_score ?? $this->calculateTotalScore();

        return match (true) {
            $score >= 90 => 'A',
            $score >= 80 => 'B',
            $score >= 70 => 'C',
            $score >= 60 => 'D',
            default => 'E',
        };
    }

    protected static function booted()
    {
        static::saving(function ($assessment) {
            $assessment->total_score = $assessment->calculateTotalScore();
            $assessment->grade = $assessment->determineGrade();
        });
    }
}
