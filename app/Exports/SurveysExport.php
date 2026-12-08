<?php

namespace App\Exports;

use App\Exports\Sheets\SurveySheetExport;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SurveysExport implements Export, WithMultipleSheets
{
    protected $surveys;

    public function __construct($surveys)
    {
        $this->surveys = $surveys;
    }

    public function sheets(): array
    {
        $sheets = [];

        foreach ($this->surveys as $survey) {
            $sheets[] = new SurveySheetExport($survey);
        }

        return $sheets;
    }
}
