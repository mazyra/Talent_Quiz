<x-app-layout>
    {{-- Header --}}
    <x-slot name="header">
        <h2 class="text-xl sm:text-2xl md:text-3xl text-center font-bold py-4">
            📊 کارنامه تست علاقه‌مندی‌ها
            @if(isset($quizId) && $quizId == 4 && isset($results['type']))
                ({{ $results['type'] }})
            @endif
        </h2>
    </x-slot>

    @php
        $results = $results ?? [];
        $maxScores = $maxScores ?? [];
        $featuredPeople = $featuredPeople ?? collect();
        $featuredBooks = $featuredBooks ?? collect();
        $interpretations = $interpretations ?? [];

        // محاسبه مقاوم totalScore (نادیده گرفتن کلید 'type')
        $totalScore = 0;
        if (is_array($results) || $results instanceof \Illuminate\Support\Collection) {
            foreach ($results as $k => $v) {
                if ($k === 'type') continue;
                if (is_array($v) && isset($v['score']) && is_numeric($v['score'])) {
                    $totalScore += $v['score'];
                } elseif (is_numeric($v)) {
                    $totalScore += $v;
                }
            }
        }

        // مخرج درصد: برای MBTI از maxScores جمع شده استفاده می‌کنیم، در غیر این صورت رفتار قدیمی 200
        $denominator = (isset($quizId) && $quizId == 4)
                        ? max(1, collect($maxScores)->sum())
                        : 200;

        $percentage = round(($totalScore / $denominator) * 100);

        // آرایه‌های چارت — حذف کلید 'type'
        $chartLabels = [];
        $chartScores = [];
        foreach ($results as $k => $v) {
            if ($k === 'type') continue;
            $chartLabels[] = $k;
            if (is_array($v) && isset($v['score']) && is_numeric($v['score'])) {
                $chartScores[] = $v['score'];
            } elseif (is_numeric($v)) {
                $chartScores[] = $v;
            } else {
                $chartScores[] = 0;
            }
        }
    @endphp

    {{-- Background --}}
    <div class="fixed inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/top-view-desk-with-apple-paper-clips.jpg') }}');"></div>

    {{-- Main content --}}
    <div class="container-fluid relative flex flex-col items-center min-h-screen px-4 sm:px-6 lg:px-8 py-6">
        <div class="rounded-2xl p-6 sm:p-4 w-full max-w-7xl text-center">

            {{-- Final results header (animated) --}}
            <div id="final-results" class="lg:w-3/5 mx-auto opacity-0 translate-y-8 transition-all duration-1000 ease-out">
                <div class="mb-6 text-center text-white font-extrabold text-lg sm:text-2xl md:text-xl max-w-7xl mx-auto px-4 sm:px-6 bg-gradient-to-r from-[#04CCCC] to-[#1dd1a1] rounded-3xl shadow-lg py-4 animate-pulse" style="animation-duration: 3s; animation-iteration-count: infinite;">
                    <div class="flex flex-col sm:flex-row justify-center items-center gap-4 sm:gap-12">
                        <span>نام کاربر: {{ $user->name ?? 'کاربر مهمان' }}</span>
                        <span class="hidden sm:inline-block">|</span>
                        <span>کد ملی: {{ $user->national_code ?? '-' }}</span>
                    </div>
                </div>

                <h3 class="text-xl sm:text-2xl md:text-3xl font-extrabold mb-6 text-white text-center p-4 rounded-2xl bg-gradient-to-r from-[#04CCCC] to-[#1dd1a1] shadow-lg">
                    📊 نتایج نهایی شما
                    @if(isset($quizId) && $quizId == 4 && isset($results['type']))
                        ({{ $results['type'] }})
                    @endif
                </h3>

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

            {{-- Chart component --}}
            <x-chart-component :results="$results" :quiz-id="$quizId" />

            {{-- Sections / Score cards --}}
            <div class="mt-8 w-full">
                <h4 class="text-lg sm:text-xl md:text-2xl font-extrabold text-white mb-6 p-3 rounded-lg bg-[#04CCCC] text-center">🔍 تحلیل بخش‌ها</h4>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 justify-items-center">
                    @forelse($results as $section => $data)
                        @if($section !== 'type' && is_array($data))
                            @php
                                $peopleForSection = $featuredPeople->filter(fn($p)=> isset($p->related_talent) && strtolower($p->related_talent) === strtolower($section))->values();
                                $booksForSection = $featuredBooks->filter(fn($b)=> isset($b->related_talent) && strtolower($b->related_talent) === strtolower($section))->values();
                            @endphp

                            <x-score-card
                                :section="$section"
                                :data="$data"
                                :quiz-id="$quizId"
                                :max-scores="$maxScores"
                                :description="$data['description'] ?? ''"
                                :featured-people="$peopleForSection"
                                :featured-books="$booksForSection"
                                :suggestions="$data['suggestions'] ?? []"
                                :interpretation="$data['interpretation'] ?? ''"
                                :interpretations="$interpretations"
                            />
                        @endif
                    @empty
                        <p class="text-red-600 font-bold text-center">هیچ نتیجه‌ای یافت نشد.</p>
                    @endforelse
                </div>
            </div>

            {{-- Final score / lottie --}}
            <div class="mt-10 p-6 bg-white/60 border border-orange-400 rounded-2xl shadow-2xl hover:scale-105 w-11/12 md:w-3/5 mx-auto transition-all duration-300">
                <div class="flex justify-center mb-4">
                    <div id="success-lottie" class="w-32 h-32"></div>
                </div>
                <div class="text-center text-gray-800 text-lg sm:text-xl font-semibold leading-relaxed">
                    <p>🎉 تبریک! آزمون شما با موفقیت ارسال شد.</p>
                    <p class="mt-2 text-gray-600">برای ادامه مسیر یادگیری، آزمون‌های بیشتری را امتحان کنید.</p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="mt-6 flex justify-center gap-4">
                <a href="https://bonyadmelal.com" class="px-4 py-2 bg-[#1dd1a1] text-white rounded-lg shadow hover:bg-[#54a0ff]">🚀 بازگشت به صفحه آزمون‌ها</a>
                <a href="{{ route('user.results', ['userId' => $userId, 'quizId' => $quizId]) }}" class="px-4 py-2 bg-[#1dd1a1] text-white rounded-lg shadow hover:bg-[#54a0ff]">صفحه دانلود PDF</a>
                <button id="downloadPdfBtn" class="px-4 py-2 bg-[#04CCCC] text-white rounded-lg shadow hover:bg-[#029e9e]">دانلود PDF</button>
            </div>

        </div>
    </div>

    {{-- Share --}}
    <x-share-buttons :url="route('quiz.results', ['userId' => $userId, 'quizId' => $quizId])" :title="'📊 نتیجه آزمون من رو ببین!'" />

    {{-- Libraries (only once) --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.7.10/lottie.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Page scripts: fillProgress, modals, observers, chart refresh (chart-component draws its own chart) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // --- fillProgress: animation for <circle id="progressRing_xxx"> ---
            window.fillProgress = function(idSuffix, percent) {
                try {
                    const circle = document.getElementById('progressRing_' + idSuffix);
                    if (!circle) return;
                    // determine radius r (from circle attribute or from viewBox)
                    const r = parseFloat(circle.getAttribute('r')) || 50;
                    const circumference = 2 * Math.PI * r;
                    circle.style.strokeDasharray = String(circumference);
                    // set initial
                    circle.style.strokeDashoffset = String(circumference);
                    const offset = circumference * (1 - (Math.max(0, Math.min(100, percent)) / 100));
                    // animate
                    setTimeout(() => {
                        circle.style.transition = 'stroke-dashoffset 1200ms ease-in-out';
                        circle.style.strokeDashoffset = String(offset);
                    }, 30);
                } catch (e) {
                    console.error('fillProgress error', e);
                }
            };

            // --- Section boxes appear animation (for elements with class section-box) ---
            (function sectionBoxesObserver(){
                const boxes = document.querySelectorAll('.section-box');
                if (!boxes || boxes.length === 0) return;
                const obs = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.remove('opacity-0','translate-y-8');
                            entry.target.classList.add('opacity-100','translate-y-0');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.25 });
                boxes.forEach(b => obs.observe(b));
            })();

            // --- Modal wiring ---
            (function wireModals(){
                // Description buttons -> descriptionModal_{suffix}, close: closeModalDescription_{suffix}
                document.querySelectorAll('[id^="showDescriptionButton_"]').forEach(btn => {
                    const suffix = btn.id.replace('showDescriptionButton_', '');
                    const modalId = 'descriptionModal_' + suffix;
                    const closeId = 'closeModalDescription_' + suffix;
                    const modal = document.getElementById(modalId);
                    const close = document.getElementById(closeId);
                    if (!modal) return;
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        modal.classList.remove('opacity-0','pointer-events-none');
                        modal.classList.add('opacity-100','pointer-events-auto');
                    });
                    if (close) {
                        close.addEventListener('click', () => {
                            modal.classList.add('opacity-0','pointer-events-none');
                            modal.classList.remove('opacity-100','pointer-events-auto');
                        });
                    }
                    // close on backdrop click
                    modal.addEventListener('click', (ev) => {
                        if (ev.target === modal) {
                            modal.classList.add('opacity-0','pointer-events-none');
                            modal.classList.remove('opacity-100','pointer-events-auto');
                        }
                    });
                });

                // Solutions buttons -> solutionsModal_{suffix}, close: closeModalButton_{suffix}
                document.querySelectorAll('[id^="showSolutionsButton_"]').forEach(btn => {
                    const suffix = btn.id.replace('showSolutionsButton_', '');
                    const modalId = 'solutionsModal_' + suffix;
                    const closeId = 'closeModalButton_' + suffix;
                    const modal = document.getElementById(modalId);
                    const close = document.getElementById(closeId);
                    if (!modal) return;
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        // close any open solutions modals first
                        document.querySelectorAll('[id^="solutionsModal_"]').forEach(m => {
                            m.classList.add('opacity-0','pointer-events-none');
                            m.classList.remove('opacity-100','pointer-events-auto');
                        });
                        modal.classList.remove('opacity-0','pointer-events-none');
                        modal.classList.add('opacity-100','pointer-events-auto');
                    });
                    if (close) {
                        close.addEventListener('click', () => {
                            modal.classList.add('opacity-0','pointer-events-none');
                            modal.classList.remove('opacity-100','pointer-events-auto');
                        });
                    }
                    modal.addEventListener('click', (ev) => {
                        if (ev.target === modal) {
                            modal.classList.add('opacity-0','pointer-events-none');
                            modal.classList.remove('opacity-100','pointer-events-auto');
                        }
                    });
                });

                // Global close of modals when clicking outside (but not when clicking inside a modal)
                document.addEventListener('click', (e) => {
                    // if click is on a button or inside a modal, ignore
                    const isBtn = !!e.target.closest('[id^="showDescriptionButton_"], [id^="showSolutionsButton_"]');
                    const isInModal = !!e.target.closest('[id^="descriptionModal_"], [id^="solutionsModal_"]');
                    if (!isBtn && !isInModal) {
                        document.querySelectorAll('[id^="descriptionModal_"], [id^="solutionsModal_"]').forEach(m => {
                            m.classList.add('opacity-0','pointer-events-none');
                            m.classList.remove('opacity-100','pointer-events-auto');
                        });
                    }
                });
            })();

            // --- progress rings (for elements not using fillProgress directly) ---
            (function autoProgressRings(){
                const rings = document.querySelectorAll('[id^="progressRing_"], .progress-ring circle, .progress-ring');
                if (!rings) return;
                // If progressRing elements created by score-card call fillProgress themselves, this will be a fallback
                document.querySelectorAll('[id^="progressRing_"]').forEach(circle => {
                    // compute suffix
                    const id = circle.id; // progressRing_<suffix>
                    const suffix = id.replace('progressRing_', '');
                    // try to find parent element that has data percent shown (there is display percent in card)
                    // fallback: try to read data-percent attribute if provided
                    // do nothing here — score-card's x-init already calls fillProgress
                });
            })();

            // --- Lottie (play once when in view) ---
            (function initLottie(){
                const container = document.getElementById('success-lottie');
                if (!container || typeof lottie === 'undefined') return;
                let played = false;
                const obs = new IntersectionObserver(entries => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting && !played) {
                            played = true;
                            lottie.loadAnimation({
                                container: container,
                                renderer: 'svg',
                                loop: false,
                                autoplay: true,
                                path: 'https://assets5.lottiefiles.com/packages/lf20_jbrw3hcz.json'
                            });
                            obs.disconnect();
                        }
                    });
                }, { threshold: 0.6 });
                obs.observe(container);
            })();

            // --- Final results reveal (in case header area is hidden initially) ---
            (function revealFinalResults(){
                const el = document.getElementById('final-results');
                if (!el) return;
                const obs = new IntersectionObserver(entries => {
                    entries.forEach(entry => {
                        if(entry.isIntersecting) {
                            entry.target.classList.remove('opacity-0','translate-y-8');
                            entry.target.classList.add('opacity-100','translate-y-0');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.2 });
                obs.observe(el);
            })();

            // --- Download PDF button ---
            (function setupPdfDownload(){
                const btn = document.getElementById('downloadPdfBtn');
                if (!btn) return;
                btn.addEventListener('click', () => {
                    try {
                        // if jsPDF is loaded and available as window.jspdf.jsPDF
                        if (window.jspdf && window.jspdf.jsPDF) {
                            const { jsPDF } = window.jspdf;
                            const doc = new jsPDF();
                            const content = document.getElementById('pdf-content');
                            if (!content) { window.print(); return; }
                            const text = content.innerText || content.textContent || '';
                            const lines = doc.splitTextToSize(text, 180);
                            doc.text(lines, 10, 10);
                            doc.save('result.pdf');
                        } else {
                            window.print();
                        }
                    } catch (err) {
                        console.error(err);
                        window.print();
                    }
                });
            })();

        }); // DOMContentLoaded
    </script>
</x-app-layout>
