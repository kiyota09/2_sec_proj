<?php
// ============================================
// FILE LOCATION: app/Models/hrm/InterviewEvaluation.php
// PURPOSE: Structured interview evaluation for HRM
// ============================================

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use App\Models\applicant\ApplicantApplication;
use App\Models\User;

class InterviewEvaluation extends Model
{
    protected $table = 'interview_evaluations';

    // Applicant's 8 criteria ratings (1-5)
    const RATING_POOR = 1;
    const RATING_BELOW_EXPECTATIONS = 2;
    const RATING_MEETS_EXPECTATIONS = 3;
    const RATING_GOOD = 4;
    const RATING_EXCELLENT = 5;

    // Interview result
    const RESULT_PASSED = 'passed';
    const RESULT_FAILED = 'failed';
    const RESULT_PENDING_REVIEW = 'pending_review';

    // Interviewer recommendations (exactly one is required)
    const RECOMMENDATION_PROCEED_TO_FINAL_INTERVIEW = 'proceed_to_final_interview';
    const RECOMMENDATION_ONBOARDING_TRAINING = 'recommend_onboarding_training';
    const RECOMMENDATION_DO_NOT_PROCEED = 'do_not_proceed';

    // Final Interview recommendations
    const RECOMMENDATION_PROCEED_TO_ONBOARDING_TRAINING = 'proceed_to_onboarding_training';
    const RECOMMENDATION_FURTHER_ASSESSMENT_REQUIRED = 'further_assessment_required';

    public static array $allowedResults = [
        self::RESULT_PASSED,
        self::RESULT_FAILED,
        self::RESULT_PENDING_REVIEW,
    ];

    public static array $allowedRatings = [
        self::RATING_POOR,
        self::RATING_BELOW_EXPECTATIONS,
        self::RATING_MEETS_EXPECTATIONS,
        self::RATING_GOOD,
        self::RATING_EXCELLENT,
    ];

    public static array $allowedRecommendations = [
        self::RECOMMENDATION_PROCEED_TO_FINAL_INTERVIEW,
        self::RECOMMENDATION_ONBOARDING_TRAINING,
        self::RECOMMENDATION_DO_NOT_PROCEED,
        self::RECOMMENDATION_PROCEED_TO_ONBOARDING_TRAINING,
        self::RECOMMENDATION_FURTHER_ASSESSMENT_REQUIRED,
    ];

    // Recommendations available on the initial (first) interview.
    public static array $initialInterviewRecommendations = [
        self::RECOMMENDATION_PROCEED_TO_FINAL_INTERVIEW,
        self::RECOMMENDATION_ONBOARDING_TRAINING,
        self::RECOMMENDATION_DO_NOT_PROCEED,
    ];

    // Recommendations available on the final interview.
    public static array $finalInterviewRecommendations = [
        self::RECOMMENDATION_PROCEED_TO_ONBOARDING_TRAINING,
        self::RECOMMENDATION_DO_NOT_PROCEED,
        self::RECOMMENDATION_FURTHER_ASSESSMENT_REQUIRED,
    ];

    /**
     * Return the recommendation choices allowed for a given interview type.
     */
    public static function recommendationsFor(?string $interviewType): array
    {
        return strcasecmp((string) $interviewType, 'Final Interview') === 0
            ? self::$finalInterviewRecommendations
            : self::$initialInterviewRecommendations;
    }

    protected $fillable = [
        'interview_id',
        'application_id',
        'interviewer_id',
        'communication_skills',
        'relevant_skills',
        'technical_knowledge',
        'problem_solving',
        'work_experience',
        'adaptability',
        'teamwork',
        'professionalism',
        'overall_score',
        'strengths',
        'concerns',
        'interview_notes',
        'result',
        'recommendation',
        'submitted_at',
    ];

    protected $casts = [
        'overall_score' => 'float',
        'submitted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function interview()
    {
        return $this->belongsTo(Interview::class, 'interview_id');
    }

    public function application()
    {
        return $this->belongsTo(ApplicantApplication::class, 'application_id');
    }

    public function interviewer()
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }

    // ============================================
    // HELPERS
    // ============================================

    public static function computeOverallScore(array $ratings): float
    {
        if (count($ratings) === 0) {
            return 0;
        }

        return round(array_sum($ratings) / count($ratings), 2);
    }
}