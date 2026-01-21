<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamAttemptAnswer;
use App\Models\QuestionBank;
use Illuminate\Support\Facades\DB;

/**
 * Exam Service
 * Handles exam-related business logic
 */
class ExamService
{
    /**
     * Start exam attempt
     */
    public function startExamAttempt(Exam $exam, $userId): ExamAttempt
    {
        return ExamAttempt::create([
            'exam_id' => $exam->id,
            'user_id' => $userId,
            'started_at' => now(),
            'status' => 'in_progress',
            'total_marks' => $exam->total_marks,
        ]);
    }

    /**
     * Submit exam answer
     */
    public function submitAnswer(ExamAttempt $attempt, int $questionBankId, array $answer): ExamAttemptAnswer
    {
        $question = QuestionBank::find($questionBankId);
        
        if (!$question) {
            throw new \Exception('Question not found');
        }

        // Check if answer is correct
        $isCorrect = $this->checkAnswer($question, $answer);
        
        // Calculate marks
        $marksObtained = 0;
        if ($isCorrect) {
            $marksObtained = $question->marks;
        } elseif ($question->negative_marks > 0) {
            $marksObtained = -$question->negative_marks;
        }

        return ExamAttemptAnswer::updateOrCreate(
            [
                'exam_attempt_id' => $attempt->id,
                'question_bank_id' => $questionBankId,
            ],
            [
                'answer' => $answer,
                'marks_obtained' => $marksObtained,
                'is_correct' => $isCorrect,
            ]
        );
    }

    /**
     * Check if answer is correct
     */
    protected function checkAnswer(QuestionBank $question, array $userAnswer): bool
    {
        $correctAnswers = $question->correct_answers ?? [];

        if ($question->question_type === 'multiple_choice') {
            // For multiple choice, check if arrays match
            sort($userAnswer);
            sort($correctAnswers);
            return $userAnswer === $correctAnswers;
        } else {
            // For single choice or true/false
            return !empty($userAnswer) && $userAnswer[0] == ($correctAnswers[0] ?? null);
        }
    }

    /**
     * Submit exam attempt
     */
    public function submitExamAttempt(ExamAttempt $attempt): ExamAttempt
    {
        // Calculate total marks
        $totalMarks = ExamAttemptAnswer::where('exam_attempt_id', $attempt->id)
            ->sum('marks_obtained');

        $percentage = 0;
        if ($attempt->total_marks > 0) {
            $percentage = ($totalMarks / $attempt->total_marks) * 100;
        }

        $exam = $attempt->exam;
        $isPassed = $percentage >= $exam->pass_marks;

        $attempt->update([
            'submitted_at' => now(),
            'obtained_marks' => $totalMarks,
            'percentage' => $percentage,
            'status' => 'submitted',
            'is_passed' => $isPassed,
        ]);

        return $attempt->fresh();
    }
}
