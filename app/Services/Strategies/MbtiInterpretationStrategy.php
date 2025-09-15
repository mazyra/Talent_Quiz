<?php
namespace App\Services\Strategies;

use App\Models\TalentInsight;

class MbtiInterpretationStrategy implements InterpretationStrategyInterface
{
    public function analyze(array $answers): array
    {
        // تعریف ابعاد MBTI
        $dimensions = [
            'I/E' => ['I' => 0, 'E' => 0],
            'N/S' => ['N' => 0, 'S' => 0],
            'T/F' => ['T' => 0, 'F' => 0],
            'J/P' => ['J' => 0, 'P' => 0],
        ];

        // جمع امتیازها بر اساس trait هر جواب
        foreach ($answers as $answer) {
            $trait = $answer->trait; // فرض می‌کنیم trait با یکی از کلیدهای بالا مطابقت دارد
            $value = (int)$answer->answer_value;

            if (!$trait) continue;

            foreach ($dimensions as $dim => $traits) {
                if (array_key_exists($trait, $traits)) {
                    $dimensions[$dim][$trait] += $value;
                }
            }
        }

        $results = [];
        $mbtiType = '';

        // محاسبه درصد هر بعد و تعیین نوع MBTI
        foreach ($dimensions as $dim => $scores) {
            $total = array_sum($scores);
            if ($total == 0) {
                $percentages = array_map(fn($v) => 0, $scores);
            } else {
                $percentages = array_map(fn($v) => round(($v / $total) * 100), $scores);
            }

            // انتخاب trait غالب برای MBTI
            $dominantTrait = array_keys($percentages, max($percentages))[0];
            $mbtiType .= $dominantTrait;

            // گرفتن تفسیر از DB (TalentInsight)
            $insight = TalentInsight::where('section', $dim)->first();

            $results[$dim] = [
                'score' => max($percentages), // برای فرانت‌اند به عنوان درصد پر شدن کارت
                'percentages' => $percentages, // درصد هر گزینه
                'dominant' => $dominantTrait,
                'level' => null,
                'interpretation' => $insight ? $insight->interpretation : '',
                'suggestions' => $insight && $insight->suggestions
                    ? array_filter(preg_split('/\r\n|\r|\n/', trim($insight->suggestions)))
                    : [],
            ];
        }

        // اضافه کردن نوع نهایی MBTI به یک کلید خاص
        $results['type'] = $mbtiType;

        return $results;
    }
}
