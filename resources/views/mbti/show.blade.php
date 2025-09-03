@extends('layouts.mbti-app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">آزمون MBTI</h1>

    <form action="{{ route('mbti.quiz.submit', $quizId) }}" method="POST">
        @csrf

        @foreach($questions as $section => $sectionQuestions)
            <div class="mb-6">
                <h2 class="text-xl font-semibold mb-3">{{ $section }}</h2>
                @foreach($sectionQuestions as $question)
                    <div class="mb-2 p-3 border rounded-lg flex justify-between items-center">
                        <span>{{ $question->question }}</span>
                        <div>
                            <label class="mr-2">
                                <input type="radio" name="answers[{{ $question->id }}]" value="yes" required>
                                بله
                            </label>
                            <label>
                                <input type="radio" name="answers[{{ $question->id }}]" value="no" required>
                                خیر
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach

        <button type="submit" class="mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            ارسال پاسخ‌ها
        </button>
    </form>
</div>
@endsection
