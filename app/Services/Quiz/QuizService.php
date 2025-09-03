<?php

namespace App\Services\Quiz;

use App\Models\AllQuestion;

class QuizService
{
    /**
     * گرفتن سوالات آزمون بر اساس quizId
     */
    public function getQuizQuestions($quizId)
    {
        return AllQuestion::where('quiz_id', $quizId)
            ->orderBy('section')
            ->orderBy('id')
            ->get()
            ->groupBy('section');
    }

    /**
     * محاسبه نتیجه آزمون بر اساس پاسخ‌های کاربر
     */
    public function calculateResult(array $answers)
    {
        $mapping = [
            'برون‌گرایی / درون‌گرایی' => ['yes' => 'E', 'no' => 'I'],
            'حسی / شهودی'             => ['yes' => 'S', 'no' => 'N'],
            'تفکری / احساسی'          => ['yes' => 'T', 'no' => 'F'],
            'قضاوتی / ادراکی'         => ['yes' => 'J', 'no' => 'P'],
        ];

        $scores = ['E'=>0,'I'=>0,'S'=>0,'N'=>0,'T'=>0,'F'=>0,'J'=>0,'P'=>0];

        foreach ($answers as $questionId => $answer) {
            $question = AllQuestion::find($questionId);

            if ($question && isset($mapping[$question->section][$answer])) {
                $trait = $mapping[$question->section][$answer];
                $scores[$trait]++;
            }
        }

        $result = 
            ($scores['E'] >= $scores['I'] ? 'E' : 'I') .
            ($scores['S'] >= $scores['N'] ? 'S' : 'N') .
            ($scores['T'] >= $scores['F'] ? 'T' : 'F') .
            ($scores['J'] >= $scores['P'] ? 'J' : 'P');

        return [
            'scores' => $scores,
            'result' => $result
        ];
    }
}
