<?php

namespace App\Exports\Sheets;

use App\Models\Survey;
use Illuminate\Support\Str;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SurveySheetExport implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize
{
    protected $survey;

    public function __construct(Survey $survey)
    {
        $this->survey = $survey;
    }

    public function collection(): Enumerable
    {
        $responses = $this->survey->responses()
            ->with('answers.question')
            ->orderBy('submitted_at')
            ->get();

        $rows = collect();

        foreach ($responses as $response) {
            foreach ($response->answers as $answer) {
                $rows->push([
                    'ID Respons' => $response->id,

                    'Waktu Pengiriman' => $response->submitted_at
                        ? $response->submitted_at->format('d-m-Y H:i:s')
                        : '-',

                    'Kategori Responden' => $response->is_anonymous
                        ? 'Tidak dicantumkan'
                        : ($response->respondent_category ?? '-'),

                    'Jenis Responden' => $response->is_anonymous
                        ? 'Anonim'
                        : 'Terdaftar',

                    'Pertanyaan' => $answer->question
                        ? $answer->question->question_text
                        : ($answer->answer_type === 'feedback'
                            ? 'Kritik & Saran'
                            : '-'),

                    'Jenis Pertanyaan' => $answer->answer_type,

                    'Jawaban' => $answer->answer_text ?? '-',

                    'Nilai Rating' => $answer->rating_value ?? '-',

                    'Lampiran Gambar' => $answer->attachment_path
                        ? 'Ada lampiran'
                        : 'Tidak ada',
                ]);
            }
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'ID Respons',
            'Waktu Pengiriman',
            'Kategori Responden',
            'Jenis Responden',
            'Pertanyaan',
            'Jenis Pertanyaan',
            'Jawaban',
            'Nilai Rating',
            'Lampiran Gambar',
        ];
    }

    public function title(): string
    {
        $name = 'SRV-' . $this->survey->id . ' '
            . $this->survey->title;

        $name = str_replace(
            ['\\', '/', '?', '*', '[', ']', ':'],
            '-',
            $name
        );

        return Str::limit($name, 31, '');
    }
}
