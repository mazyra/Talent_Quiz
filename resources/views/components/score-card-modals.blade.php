@props([
    'section',
    'data' => [],
    'description' => '',
    'sectionPeople' => [],
    'sectionBooks' => [],
    'sectionSuggestions' => [],
    'interpretationForSection' => ''
])

@php
    $descriptionModalId = 'descriptionModal_' . md5($section);
    $descriptionButtonId = 'showDescriptionButton_' . md5($section);
    $descriptionCloseId = 'closeDescriptionButton_' . md5($section);

    $solutionsModalId = 'solutionsModal_' . md5($section);
    $solutionsButtonId = 'showSolutionsButton_' . md5($section);
    $solutionsCloseId = 'closeSolutionsButton_' . md5($section);
@endphp

{{-- مدال توضیح استعداد --}}
@if(!empty($description))
<div id="{{ $descriptionModalId }}" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-[999999] flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300">
    <div class="bg-white rounded-lg w-11/12 sm:w-2/3 md:w-3/4 p-4 max-h-[80vh] overflow-y-auto">
        <h3 class="text-sm md:text-base font-semibold text-[#54a0ff] mb-4">📘 توضیح استعداد</h3>
        <div class="p-4 text-sm text-gray-700 leading-relaxed">
            ✅ {!! nl2br(e($description)) !!}
        </div>

        @if(!empty($interpretationForSection))
        <div class="border-t pt-2 mt-2 text-sm text-gray-700">
            <strong>📌 تفسیر توانایی‌ها:</strong>
            <p>{!! nl2br(e($interpretationForSection)) !!}</p>
        </div>
        @endif

        <button id="{{ $descriptionCloseId }}" class="mt-6 px-4 py-2 bg-gray-500 text-white text-sm rounded hover:bg-gray-600 w-full">
            بستن
        </button>
    </div>
</div>
@endif

{{-- مدال راهکارها --}}
@if(!empty($sectionSuggestions) || !empty($sectionPeople) || !empty($sectionBooks))
<div id="{{ $solutionsModalId }}" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-[999999] flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300">
    <div class="bg-white rounded-lg w-11/12 sm:w-2/3 md:w-3/4 p-4 max-h-[80vh] overflow-y-auto">
        <h3 class="text-sm md:text-base font-semibold text-[#1dd1a1] mb-4">💡 راهکارها و افراد شاخص</h3>

        {{-- پیشنهادات --}}
        @if(!empty($sectionSuggestions))
        <div class="mb-4 text-sm text-gray-700">
            <strong>🚀 راهکارها:</strong>
            <ul class="list-disc list-inside">
                @foreach($sectionSuggestions as $tip)
                    <li>{{ $tip }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- افراد شاخص --}}
        @if($sectionPeople->isNotEmpty())
        <div class="mb-4 text-sm text-gray-700">
            <strong>🎯 افراد شاخص:</strong>
            <div class="flex overflow-x-auto gap-4 mt-2">
                @foreach($sectionPeople as $person)
                    <div class="flex-shrink-0 w-24 text-center">
                        <img src="{{ asset($person->image_url) }}" alt="{{ $person->name }}" class="w-16 h-16 rounded-full object-cover mx-auto mb-1">
                        <p class="text-xs font-bold">{{ $person->name }}</p>
                        <p class="text-xs text-gray-500">{{ $person->related_talent }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- کتاب‌ها --}}
        @if($sectionBooks->isNotEmpty())
        <div class="mb-4 text-sm text-gray-700">
            <strong>📚 کتاب‌های پیشنهادی:</strong>
            <div class="flex overflow-x-auto gap-4 mt-2">
                @foreach($sectionBooks as $book)
                    <div class="flex-shrink-0 w-24 text-center">
                        <img src="{{ asset($book->image_url) }}" alt="{{ $book->name }}" class="w-16 h-24 rounded-lg object-cover mx-auto mb-1">
                        <p class="text-xs font-bold">{{ $book->name }}</p>
                        @if($book->general_talent)
                        <p class="text-xs text-gray-500">{{ $book->general_talent }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <button id="{{ $solutionsCloseId }}" class="mt-6 px-4 py-2 bg-gray-500 text-white text-sm rounded hover:bg-gray-600 w-full">
            بستن
        </button>
    </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modals = [
        { buttonId: '{{ $descriptionButtonId ?? null }}', modalId: '{{ $descriptionModalId ?? null }}', closeId: '{{ $descriptionCloseId ?? null }}' },
        { buttonId: '{{ $solutionsButtonId ?? null }}', modalId: '{{ $solutionsModalId ?? null }}', closeId: '{{ $solutionsCloseId ?? null }}' }
    ];

    modals.forEach(({ buttonId, modalId, closeId }) => {
        if(!buttonId || !modalId || !closeId) return;
        const button = document.getElementById(buttonId),
              modal = document.getElementById(modalId),
              close = document.getElementById(closeId);
        if(button && modal && close) {
            const modalContent = modal.querySelector('.bg-white');
            const openModal = () => { modal.classList.remove('opacity-0','pointer-events-none'); modal.classList.add('opacity-100'); }
            const closeModal = () => { modal.classList.add('opacity-0','pointer-events-none'); modal.classList.remove('opacity-100'); }
            button.addEventListener('click', openModal);
            close.addEventListener('click', closeModal);
            modal.addEventListener('click', e => { if(!modalContent.contains(e.target)) closeModal(); });
        }
    });
});
</script>
