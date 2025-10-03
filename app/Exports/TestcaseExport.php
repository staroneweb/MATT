<?php

namespace App\Exports;

use App\Models\Testcase;
use Carbon\Carbon;
//use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

use DOMDocument;

//class TestcaseExport implements FromCollection
class TestcaseExport implements FromQuery, WithHeadings, WithMapping, WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    /*public function collection()
    {
        return Testcase::all();
    }*/
    public function query(){
        $query = Testcase::query()
        ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
        ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
        ->leftJoin('testcase_categories', 'testcase_categories.tc_category_id', '=', 'testcases.testcase_category')
        ->leftJoin('testcase_priorities', 'testcase_priorities.tcase_pri_id', '=', 'testcases.testcase_priority')
        ->leftJoin('testcase_status','testcase_status.testcase_status_id', '=', 'testcases.testcase_status_id')
        ->leftJoin('users as tc_created_by', 'tc_created_by.user_id', '=', 'testcases.created_by')
        ->leftJoin('users as tc_updated_by', 'tc_updated_by.user_id', '=', 'testcases.updated_by')
        ->select(
            'projects.project_name',            
            'project_modules.module_name',
            'testcases.testcase_number',
            'testcases.test_case_title',
            'testcases.test_case_desc',
            'testcase_categories.tc_category',
            'testcase_priorities.tcase_priority',
            'testcases.testcase_version',
            'testcases.expected_execution_date',
            'testcases.testcase_pre_condition',
            'testcases.testcase_post_condition',
            'testcases.testcase_steps_and_data',
            'testcases.testcase_expected_result',
            'testcases.testcase_actual_result',
            'testcase_status.testcase_status',
            'tc_created_by.name as tc_created_by',
            'testcases.created_on',
            'tc_updated_by.name as tc_updated_by',
            'testcases.updated_on'
        );
        return $query;
    }
    public function headings(): array{
        return [
            'Project Name',
            'Project Module',
            'Testcase Number',
            'Testcase Title',
            'Testcase Description',
            'Testcase Category',
            'Testcase Priority',
            'Testcase Version',
            'Expected Execution Date',
            'Testcase Pre-Condition',
            'Testcase Post-Condition',
            'Testcase Steps & Data',
            'Testcase Expected Result',
            'Testcase Actual Result',
            'Testcase Status',
            'Created By',
            'Created At',
            'Updated By',
            'Updated At'                      
        ];
    }
    public function map($testcase): array{
        $stepsAndData = $this->parseHtmlStepsAndData($testcase->testcase_steps_and_data);

        return [
            $testcase->project_name,
            $testcase->module_name,
            $testcase->testcase_number,
            $testcase->test_case_title,
            $testcase->test_case_desc,
            $testcase->tc_category,
            $testcase->tcase_priority,
            $testcase->testcase_version,
            $testcase->expected_execution_date ? Carbon::parse($testcase->expected_execution_date)->format('d-m-Y') : '',
            $testcase->testcase_pre_condition,
            $testcase->testcase_post_condition,
            //$testcase->testcase_steps_and_data,
            $stepsAndData['text'], // Use parsed text
            $testcase->testcase_expected_result,
            $testcase->testcase_actual_result,
            $testcase->testcase_status,
            $testcase->tc_created_by,
            $testcase->created_on ? Carbon::parse($testcase->created_on)->format('d-m-Y h:i:s') : '',
            $testcase->tc_updated_by,
            $testcase->updated_on ? Carbon::parse($testcase->updated_on)->format('d-m-Y h:i:s') : ''
        ];
    }
    private function parseHtmlStepsAndData($html){
        if (empty($html)) {
            return ['text' => '', 'color' => null, 'isBold' => false, 'isUnderline' => false];
        }

        $doc = new DOMDocument();
        @$doc->loadHTML('<?xml encoding="UTF-8">' . $html); // Suppress warnings for malformed HTML
        $text = [];
        $color = null;
        $isBold = false;
        $isUnderline = false;

        // Process ordered lists
        $olNodes = $doc->getElementsByTagName('ol');
        foreach ($olNodes as $index => $ol) {
            $liNodes = $ol->getElementsByTagName('li');
            foreach ($liNodes as $liIndex => $li) {
                $liText = trim($li->textContent);
                if ($liText) {
                    $text[] = ($index + 1) . '.' . ($liIndex + 1) . ". $liText"; // e.g., "1.1. User photo uploaded"
                }
                // Check for font color or bold in <li>
                $fontNodes = $li->getElementsByTagName('font');
                if ($fontNodes->length > 0 && $fontNodes->item(0)->hasAttribute('color')) {
                    $color = $this->normalizeColor($fontNodes->item(0)->getAttribute('color'));
                }
                if ($li->getElementsByTagName('b')->length > 0) {
                    $isBold = true;
                }
                if ($li->getElementsByTagName('u')->length > 0) {
                    $isUnderline = true;
                }
            }
        }

        // Process paragraphs
        $pNodes = $doc->getElementsByTagName('p');
        foreach ($pNodes as $p) {
            $pText = trim($p->textContent);
            if ($pText) {
                $text[] = $pText;
            }
            // Check for font color, bold, or underline in <p>
            $fontNodes = $p->getElementsByTagName('font');
            if ($fontNodes->length > 0 && $fontNodes->item(0)->hasAttribute('color')) {
                $color = $this->normalizeColor($fontNodes->item(0)->getAttribute('color'));
            }
            if ($p->getElementsByTagName('b')->length > 0) {
                $isBold = true;
            }
            if ($p->getElementsByTagName('u')->length > 0) {
                $isUnderline = true;
            }
        }

        // Combine text with newlines
        $combinedText = implode("\n", $text);

        return [
            'text' => $combinedText,
            'color' => $color,
            'isBold' => $isBold,
            'isUnderline' => $isUnderline
        ];
    }

    private function normalizeColor($color){
        // Convert HTML color (e.g., #e79439, red) to ARGB format for PhpSpreadsheet
        if (str_starts_with($color, '#')) {
            return 'FF' . ltrim($color, '#'); // Add full opacity
        }
        // Map named colors to ARGB
        $colorMap = [
            'red' => 'FFFF0000',
            'black' => 'FF000000',
            // Add more named colors as needed
        ];
        return $colorMap[strtolower($color)] ?? 'FF000000'; // Default to black
    }
    public function registerEvents(): array{
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Make header row bold
                $event->sheet->getStyle('A1:S1')->getFont()->setBold(true);

                // Get all test cases from the query
                $testcases = $this->query()->get();
                $today = Carbon::today();

                // Start from row 2 (row 1 is header)
                foreach ($testcases as $index => $testcase) {
                    $rowNumber = $index + 2; // Excel rows are 1-based, plus header row
                    if ($testcase->expected_execution_date && Carbon::parse($testcase->expected_execution_date)->lessThan($today)) {
                        // Apply light red background to the entire row (A to S)
                        $event->sheet->getStyle("A{$rowNumber}:S{$rowNumber}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFE4E1'); // Light red (Misty Rose)
                    }
                }
            }
        ];
    }
}
