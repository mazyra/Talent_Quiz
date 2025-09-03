<?php

namespace App\Http\Controllers\Mbti;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Quiz\QuizService;

class QuizController extends Controller
{
    protected $quizService;

    public function __construct(QuizService $quizService)
    {
        $this->quizService = $quizService;
    }

    /**
     * نمایش سوالات آزمون MBTI
     */
    public function showQuiz($quizId)
    {
        $questions = $this->quizService->getQuizQuestions($quizId);
        return view('mbti.show', compact('quizId', 'questions'));
    }

    /**
     * دریافت و پردازش پاسخ‌ها
     */
    public function submitAnswers(Request $request, $quizId)
    {
        $answers = $request->input('answers', []);
        $resultData = $this->quizService->calculateResult($answers);

        return view('mbti.result', [
            'scores' => $resultData['scores'],
            'result' => $resultData['result']
        ]);
    }
}
