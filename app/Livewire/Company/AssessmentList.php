<?php

namespace App\Livewire\Company;

use App\Models\Company;
use App\Models\Placement;
use App\Models\Assessment;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class AssessmentList extends Component
{
    use WithPagination;

    public $company;

    // Assessment form states
    public $isAssessing = false;
    public $selectedPlacement = null;
    public $existingAssessment = null;

    // Attitude scores (30% weight)
    public $discipline_score = 80;
    public $responsibility_score = 80;
    public $cooperation_score = 80;
    public $initiative_score = 80;
    public $attendance_score = 80;

    // Skill scores (50% weight)
    public $technical_skill_score = 80;
    public $communication_score = 80;
    public $problem_solving_score = 80;
    public $work_quality_score = 80;
    public $work_speed_score = 80;

    // Knowledge scores (20% weight)
    public $knowledge_score = 80;
    public $application_score = 80;

    // Text feedback
    public $strengths = '';
    public $weaknesses = '';
    public $recommendations = '';
    public $comments = '';

    public function mount()
    {
        $user = Auth::user();
        $this->company = Company::where('user_id', $user->id)->first();

        if (!$this->company && $user->hasRole('company-mentor')) {
            if ($user->company_id) {
                $this->company = Company::find($user->company_id);
            }
            if (!$this->company) {
                $this->company = Company::whereHas('placements', function ($q) use ($user) {
                    $q->where('company_mentor_id', $user->id);
                })->first();
            }
        }
    }

    public function startAssessment($placementId)
    {
        $this->isAssessing = true;
        $this->selectedPlacement = Placement::with(['student.user', 'student.class'])->find($placementId);

        // Check if assessment exists
        $this->existingAssessment = Assessment::where('placement_id', $placementId)
            ->where('assessor_type', 'mentor')
            ->first();

        if ($this->existingAssessment) {
            // Load existing scores
            $this->discipline_score = $this->existingAssessment->discipline_score ?? 80;
            $this->responsibility_score = $this->existingAssessment->responsibility_score ?? 80;
            $this->cooperation_score = $this->existingAssessment->cooperation_score ?? 80;
            $this->initiative_score = $this->existingAssessment->initiative_score ?? 80;
            $this->attendance_score = $this->existingAssessment->attendance_score ?? 80;
            $this->technical_skill_score = $this->existingAssessment->technical_skill_score ?? 80;
            $this->communication_score = $this->existingAssessment->communication_score ?? 80;
            $this->problem_solving_score = $this->existingAssessment->problem_solving_score ?? 80;
            $this->work_quality_score = $this->existingAssessment->work_quality_score ?? 80;
            $this->work_speed_score = $this->existingAssessment->work_speed_score ?? 80;
            $this->knowledge_score = $this->existingAssessment->knowledge_score ?? 80;
            $this->application_score = $this->existingAssessment->application_score ?? 80;
            $this->strengths = $this->existingAssessment->strengths ?? '';
            $this->weaknesses = $this->existingAssessment->weaknesses ?? '';
            $this->recommendations = $this->existingAssessment->recommendations ?? '';
            $this->comments = $this->existingAssessment->comments ?? '';
        } else {
            $this->resetScores();
        }
    }

    protected function resetScores()
    {
        $this->discipline_score = 80;
        $this->responsibility_score = 80;
        $this->cooperation_score = 80;
        $this->initiative_score = 80;
        $this->attendance_score = 80;
        $this->technical_skill_score = 80;
        $this->communication_score = 80;
        $this->problem_solving_score = 80;
        $this->work_quality_score = 80;
        $this->work_speed_score = 80;
        $this->knowledge_score = 80;
        $this->application_score = 80;
        $this->strengths = '';
        $this->weaknesses = '';
        $this->recommendations = '';
        $this->comments = '';
    }

    public function cancelAssessment()
    {
        $this->isAssessing = false;
        $this->selectedPlacement = null;
        $this->existingAssessment = null;
        $this->resetScores();
    }

    public function getAttitudeAverageProperty()
    {
        return round(($this->discipline_score + $this->responsibility_score + $this->cooperation_score + $this->initiative_score + $this->attendance_score) / 5);
    }

    public function getSkillAverageProperty()
    {
        return round(($this->technical_skill_score + $this->communication_score + $this->problem_solving_score + $this->work_quality_score + $this->work_speed_score) / 5);
    }

    public function getKnowledgeAverageProperty()
    {
        return round(($this->knowledge_score + $this->application_score) / 2);
    }

    public function getTotalScoreProperty()
    {
        // Weighted: Attitude 30%, Skills 50%, Knowledge 20%
        return round(($this->attitudeAverage * 0.3) + ($this->skillAverage * 0.5) + ($this->knowledgeAverage * 0.2), 2);
    }

    public function getGradeProperty()
    {
        $score = $this->totalScore;
        return match (true) {
            $score >= 90 => 'A',
            $score >= 80 => 'B',
            $score >= 70 => 'C',
            $score >= 60 => 'D',
            default => 'E',
        };
    }

    public function saveAssessment()
    {
        $data = [
            'placement_id' => $this->selectedPlacement->id,
            'student_id' => $this->selectedPlacement->student_id,
            'assessor_id' => Auth::id(),
            'assessor_type' => 'mentor',
            'assessment_type' => 'final',
            'assessment_date' => now(),
            'discipline_score' => $this->discipline_score,
            'responsibility_score' => $this->responsibility_score,
            'cooperation_score' => $this->cooperation_score,
            'initiative_score' => $this->initiative_score,
            'attendance_score' => $this->attendance_score,
            'technical_skill_score' => $this->technical_skill_score,
            'communication_score' => $this->communication_score,
            'problem_solving_score' => $this->problem_solving_score,
            'work_quality_score' => $this->work_quality_score,
            'work_speed_score' => $this->work_speed_score,
            'knowledge_score' => $this->knowledge_score,
            'application_score' => $this->application_score,
            'strengths' => $this->strengths,
            'weaknesses' => $this->weaknesses,
            'recommendations' => $this->recommendations,
            'comments' => $this->comments,
            'status' => 'submitted',
        ];

        if ($this->existingAssessment) {
            $this->existingAssessment->update($data);
            session()->flash('success', 'Penilaian berhasil diperbarui!');
        } else {
            Assessment::create($data);
            session()->flash('success', 'Penilaian berhasil disimpan!');
        }

        $this->cancelAssessment();
    }

    public $search = '';
    public $schoolFilter = '';

    public function updatingSchoolFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $placements = collect([]);

        if ($this->company) {
            $query = Placement::select('placements.*')
                ->join('students', 'placements.student_id', '=', 'students.id')
                ->join('schools', 'students.school_id', '=', 'schools.id')
                ->with([
                    'student.user',
                    'student.class',
                    'assessments' => function ($q) {
                        $q->where('assessor_type', 'company');
                    }
                ])
                ->where('placements.company_id', $this->company->id)
                ->whereIn('placements.status', ['active', 'completed']);

            if ($this->search) {
                $query->whereHas('student.user', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                });
            }

            if ($this->schoolFilter) {
                $query->where('students.school_id', $this->schoolFilter);
            }

            $placements = $query->orderBy('placements.start_date', 'desc')
                ->paginate(10);
        }

        // Get unique schools from company placements
        $schools = collect([]);
        if ($this->company) {
            $schoolIds = \App\Models\Placement::where('company_id', $this->company->id)
                ->join('students', 'placements.student_id', '=', 'students.id')
                ->distinct()
                ->pluck('students.school_id');

            $schools = \App\Models\School::whereIn('id', $schoolIds)
                ->orderBy('name')
                ->get();
        }

        return view('livewire.company.assessment-list', [
            'placements' => $placements,
            'schools' => $schools,
        ])->layout('layouts.app');
    }
}
