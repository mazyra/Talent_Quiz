@props([
    'section',
    'data' => [],
    'quizId' => null,
    'maxScores' => [],
    'description' => '',
    'featuredPeople' => [],
    'featuredBooks' => [],
    'suggestions' => [],
    'interpretation' => '',
])

@php
    $score = is_array($data) && isset($data['score']) ? $data['score'] : (is_numeric($data) ? $data : 0);
    $max = ($quizId == 4) ? 100 : ($maxScores[$section] ?? 20);
    $percent = $max > 0 ? round(($score / $max) * 100) : 0;
    $modalSuffix = md5($section);
@endphp

<div x-data="{ loaded: false, percent: 0, showShimmer: true, displayPercent: 0 }"
     x-init="
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !loaded) {
                    loaded = true;
                    showShimmer = false;
                    percent = {{ $percent }};
                    displayPercent = 0;
                    $nextTick(() => {
                        fillProgress('{{ $modalSuffix }}', percent);
                        let interval = setInterval(() => {
                            if(displayPercent < percent) displayPercent++;
                            else clearInterval(interval);
                        }, 20);
                    });
                    observer.disconnect();
                }
            });
        }, { threshold: 0.5 });
        observer.observe($el);
        setTimeout(() => { showShimmer = false }, 2000);
     "
     class="bg-white/80 section-box pt-4 opacity-0 translate-y-8 transition-all duration-700 ease-out border border-orange-300 rounded-xl shadow-xl flex flex-col items-center w-full max-w-[230px] min-h-[250px] hover:scale-105">

    <p class="text-sm lg:text-lg font-bold text-[#1dd1a1] mb-1">{{ $section }}</p>

    {{-- شِیمر --}}
    <template x-if="showShimmer">
        <div class="relative w-16 h-16 sm:w-20 sm:h-20 shimmer">
            <svg width="70" height="70" viewBox="0 0 120 120" class="rotate-90 drop-shadow-md">
                <circle cx="60" cy="60" r="50" stroke="#f3f4f6" stroke-width="8" fill="none" />
                <circle cx="60" cy="60" r="50" stroke="#f97316" stroke-width="8" fill="none"
                        stroke-dasharray="314.16" stroke-dashoffset="314.16" stroke-linecap="round" />
            </svg>
        </div>
    </template>

    {{-- نمودار درصد --}}
    <template x-if="!showShimmer && loaded">
        <div class="relative w-20 h-20 sm:w-24 sm:h-24">
            <svg viewBox="0 0 120 120" class="absolute inset-0 w-full h-full rotate-90 drop-shadow-md">
                <defs>
                    <linearGradient id="progressGradient_{{ $modalSuffix }}" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#1dd1a1" />
                        <stop offset="100%" stop-color="#54a0ff" />
                    </linearGradient>
                </defs>
                <circle cx="60" cy="60" r="50" stroke="#f3f4f6" stroke-width="8" fill="none" />
                <circle id="progressRing_{{ $modalSuffix }}" cx="60" cy="60" r="50" stroke="url(#progressGradient_{{ $modalSuffix }})"
                        stroke-width="8" fill="none" stroke-dasharray="314.16" stroke-dashoffset="314.16" stroke-linecap="round" />
            </svg>
            <div class="absolute inset-0 flex items-center justify-center text-sm sm:text-md font-extrabold text-[#54a0ff]"
                 x-text="displayPercent + '%'"></div>
        </div>
    </template>

    {{-- دکمه توضیح استعداد --}}
    @if(!empty($description))
        <button id="showDescriptionButton_{{ $modalSuffix }}" class="mt-2 px-4 py-2 bg-[#54a0ff] text-white text-xs sm:text-sm rounded-lg hover:bg-[#1dd1a1] transition">
            📘 توضیح استعداد
        </button>
    @endif

    {{-- دکمه راهکارها --}}
    @if(!empty($data['suggestions']) || count($featuredPeople) || count($featuredBooks))
        <button id="showSolutionsButton_{{ $modalSuffix }}" class="mt-2 mb-4 px-4 py-2 bg-[#1dd1a1] text-white text-xs sm:text-sm rounded-lg hover:bg-[#54a0ff] transition">
            💡 مشاهده راهکارها
        </button>
    @endif

    {{-- مدال‌ها --}}
    @include('components.score-card-modals', [
        'descriptionModalId' => "descriptionModal_{$modalSuffix}",
        'descriptionCloseId' => "closeModalDescription_{$modalSuffix}",
        'descriptionButtonId' => "showDescriptionButton_{$modalSuffix}",
        'solutionsModalId' => "solutionsModal_{$modalSuffix}",
        'solutionsCloseId' => "closeModalButton_{$modalSuffix}",
        'solutionsButtonId' => "showSolutionsButton_{$modalSuffix}",
        'description' => $description,
        'sectionBooks' => $featuredBooks,
        'sectionPeople' => $featuredPeople,
        'sectionSuggestions' => $data['suggestions'] ?? [],
        'interpretationForSection' => $interpretation
    ])
</div>
