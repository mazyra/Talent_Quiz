@props([
    'section',
    'data' => [],
    'quizId' => null,
    'maxScores' => [],
    'description' => '',
    'featuredPeople' => [],
    'featuredBooks' => [],
    'suggestions' => [],
    'interpretations' => [],
])

@php
    $score = $data['score'] ?? 0;
    $max = ($quizId == 4) ? 100 : ($maxScores[$section] ?? 20);
    $percent = $max > 0 ? round(($score / $max) * 100) : 0;
@endphp

<div x-data="{ percent: {{ $percent }}, displayPercent: 0 }"
     x-init="let interval = setInterval(() => {
                if(displayPercent < percent) {
                    displayPercent++;
                } else {
                    clearInterval(interval);
                }
            }, 20)"
     class="relative bg-white/80 backdrop-blur-xl rounded-2xl shadow-lg p-6 w-full max-w-xs text-center border border-gray-200 hover:scale-105 transition-transform duration-300">

    {{-- 🔵 دایره درصد --}}
    <div class="relative flex items-center justify-center mx-auto mb-4 w-32 h-32">
        <svg class="transform -rotate-90 w-32 h-32">
            <circle cx="64" cy="64" r="58" stroke="#e5e7eb" stroke-width="10" fill="none" />
            <circle cx="64" cy="64" r="58"
                    stroke="#04CCCC"
                    stroke-width="10"
                    fill="none"
                    stroke-linecap="round"
                    stroke-dasharray="364"
                    :stroke-dashoffset="364 - (displayPercent / 100) * 364"
                    style="transition: stroke-dashoffset 0.3s ease;" />
        </svg>
        <span class="absolute text-lg font-extrabold text-gray-800"
              x-text="displayPercent + '%'"></span>
    </div>

    {{-- 📌 عنوان بخش --}}
    <h5 class="text-base sm:text-lg font-bold text-gray-900 mb-2">
        {{ $section }}
    </h5>

    {{-- 📊 نمره --}}
    <p class="text-sm text-gray-700 mb-3">
        امتیاز: <span class="font-bold">{{ $score }}</span> / {{ $max }}
    </p>

    {{-- 📖 توضیحات کوتاه --}}
    @if($description)
        <p class="text-xs text-gray-600 mb-3 line-clamp-3">
            {{ $description }}
        </p>
    @endif

    {{-- 🔍 دکمه جزئیات --}}
    <button @click="$dispatch('open-modal', { id: 'modal-{{ Str::slug($section) }}' })"
            class="px-4 py-2 bg-[#04CCCC] text-white text-xs sm:text-sm rounded-xl hover:bg-[#00a3a3] transition">
        جزئیات بیشتر
    </button>
</div>

{{-- 📌 مودال جزئیات --}}
<div x-data="{ open: false }"
     x-on:open-modal.window="if($event.detail.id === 'modal-{{ Str::slug($section) }}') open = true"
     x-show="open"
     style="display: none"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-2xl shadow-xl w-11/12 md:w-2/3 lg:w-1/2 p-6 relative">
        <button @click="open = false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800">✖</button>

        <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-4">
            {{ $section }} - جزئیات
        </h3>

        @if($description)
            <p class="text-sm text-gray-700 mb-4">{{ $description }}</p>
        @endif

        @if(!empty($suggestions))
            <h4 class="text-sm font-semibold text-gray-800 mt-4 mb-2">🔑 پیشنهادها:</h4>
            <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
                @foreach($suggestions as $s)
                    <li>{{ $s }}</li>
                @endforeach
            </ul>
        @endif

        @if(!empty($interpretations))
            <h4 class="text-sm font-semibold text-gray-800 mt-4 mb-2">📌 تفسیرها:</h4>
            <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
                @foreach($interpretations as $i)
                    <li>{{ $i }}</li>
                @endforeach
            </ul>
        @endif

        @if($featuredPeople->isNotEmpty())
            <h4 class="text-sm font-semibold text-gray-800 mt-4 mb-2">👤 افراد شاخص:</h4>
            <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
                @foreach($featuredPeople as $p)
                    <li>{{ $p->name }}</li>
                @endforeach
            </ul>
        @endif

        @if($featuredBooks->isNotEmpty())
            <h4 class="text-sm font-semibold text-gray-800 mt-4 mb-2">📚 کتاب‌های پیشنهادی:</h4>
            <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
                @foreach($featuredBooks as $b)
                    <li>{{ $b->title }}</li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
