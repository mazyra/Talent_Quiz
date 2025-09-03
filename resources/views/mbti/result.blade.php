@extends('layouts.mbti-app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">نتیجه آزمون MBTI</h1>

    <div class="mb-4 p-4 border rounded-lg bg-gray-100">
        <h2 class="text-xl font-semibold mb-2">تیپ شخصیتی شما: <span class="text-blue-600">{{ $result }}</span></h2>
        <ul>
            @foreach($scores as $trait => $score)
                <li>{{ $trait }}: {{ $score }}</li>
            @endforeach
        </ul>
    </div>

    <a href="{{ route('mbti.quiz.show', 4) }}" class="mt-4 inline-block px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
        دوباره امتحان کن
    </a>
</div>
@endsection
