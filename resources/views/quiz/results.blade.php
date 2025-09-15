<x-app-layout>
    {{-- 🎯 عنوان صفحه --}}
    <x-slot name="header">
        <h2 class="text-xl sm:text-2xl md:text-3xl text-center font-bold py-4">
            📊 کارنامه تست علاقه‌مندی‌ها
            @if($quizId == 4 && isset($results['type']))
                ({{ $results['type'] }})
            @endif
        </h2>
    </x-slot>

    @php
        // محاسبه امتیاز کل
        $totalScore = collect($results)->filter(fn($v, $k) => $k !== 'type')
                        ->sum(fn($r) => is_array($r) && isset($r['score']) ? $r['score'] : 0);

        $percentage = $quizId == 4
                        ? round(($totalScore / max(1, collect($maxScores)->sum())) * 100)
                        : round(($totalScore / 200) * 100);

        // مقداردهی پیش‌فرض برای جلوگیری از خطا
        $featuredPeople = $featuredPeople ?? collect();
        $featuredBooks = $featuredBooks ?? collect();
        $interpretations = $interpretations ?? [];
    @endphp

    <div id="main-wrapper"></div>

    {{-- پس‌زمینه --}}
    <div class="fixed inset-0 bg-cover bg-center"
         style="background-image: url('{{ asset('images/top-view-desk-with-apple-paper-clips.jpg') }}');"></div>

    <div class="container-fluid relative flex flex-col items-center min-h-screen px-4 sm:px-6 lg:px-8 py-5">
        <div class="rounded-2xl p-6 sm:p-2 w-full max-w-7xl text-center">
            {{-- 🔸 بخش نتایج نهایی --}}
            <div id="pdf-content">
                <div id="final-results"
                     class="lg:w-3/5 mx-auto opacity-0 translate-y-8 transition-all duration-1000 ease-out">
                    {{-- اطلاعات کاربر --}}
                    <div class="mb-6 text-center text-white font-extrabold text-lg sm:text-2xl md:text-xl max-w-7xl mx-auto px-4 sm:px-6 bg-gradient-to-r from-[#04CCCC] to-[#1dd1a1] rounded-3xl shadow-lg py-4 animate-pulse"
                         style="animation-duration: 3s; animation-iteration-count: infinite;">
                        <div class="flex flex-col sm:flex-row justify-center items-center gap-4 sm:gap-12">
                            <span>نام کاربر: {{ $user->name ?? 'کاربر مهمان' }}</span>
                            <span class="hidden sm:inline-block">|</span>
                            <span>کد ملی: {{ $user->national_code ?? '-' }}</span>
                        </div>
                    </div>

                    {{-- عنوان نتایج --}}
                    <h3 class="text-xl sm:text-2xl md:text-3xl font-extrabold mb-6 text-white text-center p-4 rounded-2xl bg-gradient-to-r from-[#04CCCC] to-[#1dd1a1] shadow-lg">
                        📊 نتایج نهایی شما
                        @if($quizId == 4 && isset($results['type']))
                            ({{ $results['type'] }})
                        @endif
                    </h3>

                    {{-- تفسیر نهایی --}}
                    @if(!empty($desResults))
                    <div class="p-2 text-left rounded-3xl bg-yellow-50/80 backdrop-blur-xl shadow-2xl mb-12 text-gray-900 leading-relaxed space-y-6 border border-amber-200">
                        <p class="text-base sm:text-lg md:text-xl font-extrabold text-black">
                            {!! $desResults !!}
                        </p>
                        <p class="text-base sm:text-lg md:text-xl font-bold text-amber-700 flex items-center gap-2">
                            📌 <span>تفسیر نمرات:</span>
                        </p>
                        <ul class="bg-white/80 p-6 text-left rounded-xl text-base sm:text-lg md:text-xl font-semibold text-gray-800 space-y-4 border border-orange-100 shadow-inner">
                            <li class="hover:text-green-600">✅ ۱۷ تا ۲۰: استعداد بالا در این زمینه</li>
                            <li class="hover:text-yellow-600">⚠️ ۱۲ تا ۱۶: استعداد متوسط که با تقویت رشد می‌کند</li>
                            <li class="hover:text-red-600">🔻 ۵ تا ۱۱: نیاز به تمرین و توجه بیشتر</li>
                        </ul>
                    </div>
                    @endif
                </div>

                {{-- 📊 نمودار --}}
                <x-chart-component :results="$results" :quiz-id="$quizId" />

                {{-- 🔍 تحلیل بخش‌ها --}}
                <div class="mt-4 flex flex-col items-center" dir="rtl">
                    <h4 class="text-lg sm:text-xl md:text-2xl font-bold text-white mb-8 bg-[#04CCCC] p-3 rounded-lg w-3/4 text-center">
                        🔍 تحلیل بخش‌ها
                    </h4>

                    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 justify-items-center w-6/7 gap-3 lg:gap-4">
                        @forelse ($results as $section => $data)
                            @if($section !== 'type' && is_array($data))
                                <x-score-card
                                    :section="$section"
                                    :data="$data"
                                    :quiz-id="$quizId"
                                    :max-scores="$maxScores"
                                    :description="$data['description'] ?? ''"
                                    :featured-people="$featuredPeople"
                                    :featured-books="$featuredBooks"
                                    :suggestions="$data['suggestions'] ?? []"
                                    :interpretations="$interpretations"
                                />
                            @endif
                        @empty
                            <p class="col-span-full text-red-600 font-bold text-center text-base sm:text-lg md:text-xl">
                                هیچ نتیجه‌ای یافت نشد.
                            </p>
                        @endforelse
                    </div>
                </div>

                {{-- ✅ امتیاز نهایی --}}
                <div class="mt-10 p-6 bg-white/60 border border-orange-400 rounded-2xl text-right shadow-2xl hover:scale-105 w-11/12 md:w-3/5 mx-auto transition-all duration-300">
                    <div class="flex justify-center">
                        <div id="success-lottie" class="w-1/3 h-1/3"></div>
                    </div>

                    <div class="text-center text-gray-800 text-lg sm:text-xl font-semibold leading-relaxed mb-6">
                        <p>🎉 تبریک! آزمون شما با موفقیت به پایان رسید.</p>
                        <p class="mt-2 text-gray-600">شما یک قدم به پیشرفت نزدیک‌تر شدید!</p>
                        <p class="text-gray-600">برای ادامه مسیر یادگیری، به سراغ آزمون‌های بعدی بروید.</p>
                    </div>
                </div>

                {{-- دکمه بازگشت --}}
                <div class="w-full flex justify-center mt-8">
                    <a href="https://bonyadmelal.com"
                       class="text-sm sm:text-base md:text-lg px-3 py-3 mx-3 bg-[#1dd1a1] text-white rounded-xl hover:bg-[#54a0ff] transition transform hover:scale-105 shadow-lg font-medium">
                        🚀 بازگشت به صفحه آزمون‌ها
                    </a>
                    <a class="text-sm mx-3 sm:text-base md:text-lg px-3 py-3 bg-[#1dd1a1] text-white rounded-xl hover:bg-[#54a0ff] transition transform hover:scale-105 shadow-lg font-medium"
                       href="{{ route('user.results', ['userId' => $userId, 'quizId' => $quizId]) }}">
                        صفحه دانلود PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    <x-share-buttons :url="route('quiz.results', ['userId' => $userId, 'quizId' => $quizId])"
                     :title="'📊 نتیجه آزمون من رو ببین!'" />
</x-app-layout>
