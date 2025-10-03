<?php

namespace App\Exports;

use App\Models\Testcase;

//use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Illuminate\Support\Facades\Log;

use Carbon\Carbon;
use DOMDocument;

//class TestcaseReportExport implements FromCollection
class TestcaseReportExport implements FromQuery, WithHeadings, WithMapping, WithEvents{
    /**
    * @return \Illuminate\Support\Collection
    */
    /*public function collection()
    {
        return Testcase::all();
    }*/

    protected $created_date_from;
    protected $created_date_to;
    protected $keyword;
    protected $testcase_number;
    protected $testcase_category;
    protected $testcase_priority;
    protected $testcase_status;

    public function __construct($keyword = null, $testcase_number = null, $testcase_category = null, $testcase_priority = null, $testcase_status = null, $created_date_from = null, $created_date_to = null){        
        $this->keyword = $keyword;
        $this->testcase_number = $testcase_number;
        $this->testcase_category = $testcase_category;
        $this->testcase_priority = $testcase_priority;
        $this->testcase_status = $testcase_status;
        $this->created_date_from = $created_date_from;
        $this->created_date_to = $created_date_to;
    }
    public function query(){
        $query = Testcase::query()->select([
            'projects.project_name',
            'project_modules.module_name',
            'testcases.testcase_number',
            'testcases.test_case_title',
            'testcases.test_case_desc',
            'testcase_categories.tc_category',
            'testcase_priorities.tcase_priority',
            'testcase_status.testcase_status',
            'testcases.testcase_version',
            'testcases.expected_execution_date',
            'testcases.testcase_pre_condition',            
            'testcases.testcase_post_condition',
            'testcases.testcase_steps_and_data',
            'testcases.testcase_expected_result',
            'testcases.testcase_actual_result',     
            'tc_created_by.name as created_by',
            'testcases.created_on',
            'tc_updated_by.name as updated_by',
            'testcases.updated_on'          
        ])
        ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
        ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
        ->leftJoin('testcase_categories', 'testcase_categories.tc_category_id', '=', 'testcases.testcase_category')
        ->leftJoin('testcase_priorities', 'testcase_priorities.tcase_pri_id', '=', 'testcase_priority')
        ->leftJoin('testcase_status', 'testcase_status.testcase_status_id', '=', 'testcases.testcase_status_id')
        ->leftJoin('users as tc_created_by', 'tc_created_by.user_id', '=', 'testcases.created_by')
        ->leftJoin('users as tc_updated_by', 'tc_updated_by.user_id', '=', 'testcases.updated_by');

        try {
            if ($this->created_date_from && $this->created_date_to) {
                $query->whereBetween('testcases.created_on', [
                    Carbon::parse($this->created_date_from)->startOfDay(),
                    Carbon::parse($this->created_date_to)->endOfDay()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Invalid date format in DefectExport: ' . $e->getMessage(), [
                'resolve_from_date' => $this->created_date_from,
                'resolve_to_date' => $this->created_date_to
            ]);
            // Fallback to no date filter to avoid crashing
        }
        
        // Filter by keyword (search in testcase_number or test_case_title)
        if ($this->keyword) {
            $query->where(function ($q) {
                $q->where('testcases.testcase_number', 'like', '%' . $this->keyword . '%')
                ->orWhere('testcases.test_case_title', 'like', '%' . $this->keyword . '%');
            });
        }

        // Filter by testcase_number (exact or partial match)
        if ($this->testcase_number) {
            $query->where('testcases.testcase_number', 'like', '%' . $this->testcase_number . '%');
        }

        // Filter by testcase_category (assuming tc_category_id is passed)
        if ($this->testcase_category) {
            $query->where('testcases.testcase_category', '=', $this->testcase_category);
        }

        // Filter by testcase_priority (assuming tcase_pri_id is passed)
        if ($this->testcase_priority) {
            $query->where('testcases.testcase_priority', '=', $this->testcase_priority);
        }

        // Filter by testcase_status (assuming testcase_status_id is passed)
        if ($this->testcase_status) {
            $query->where('testcases.testcase_status_id', '=', $this->testcase_status);
        }
        // Log the query and parameters for debugging
        Log::info('TestcaseReportExport Query', [
            'sql' => $query->toSql(),
            'bindings' => $query->getBindings(),
            'parameters' => [
                'keyword' => $this->keyword,
                'testcase_number' => $this->testcase_number,
                'testcase_category' => $this->testcase_category,
                'testcase_priority' => $this->testcase_priority,
                'testcase_status' => $this->testcase_status,
                'created_date_from' => $this->created_date_from,
                'created_date_to' => $this->created_date_to
            ]
        ]);

        // Log the query results
        $results = $query->get();
        Log::info('TestcaseReportExport Results', [
            'count' => $results->count(),
            'data' => $results->toArray()
        ]);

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
            'Testcase Status',
            'Testcase Version',
            'Expected Execution Date',
            'Testcase Pre-Condition',
            'Testcase Post-Condition',
            'Testcase Steps & Data',
            'Testcase Expected Result',
            'Testcase Actual Result',            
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
            $testcase->testcase_status,
            $testcase->testcase_version,
            $testcase->expected_execution_date ? Carbon::parse($testcase->expected_execution_date)->format('d-m-Y') : '',
            $testcase->testcase_pre_condition,
            $testcase->testcase_post_condition,
            //$testcase->testcase_steps_and_data,
            $stepsAndData['text'], // Use parsed text
            $testcase->testcase_expected_result,
            $testcase->testcase_actual_result,            
            $testcase->created_by,
            $testcase->created_on ? Carbon::parse($testcase->created_on)->format('d-m-Y h:i:s') : '',
            $testcase->updated_by,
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
                // Style header row
                $event->sheet->getStyle('A1:S1')->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FFCCCCCC'], // Light gray
                    ],
                ]);

                // Auto-size columns
                foreach (range('A', 'S') as $column) {
                    $event->sheet->getColumnDimension($column)->setAutoSize(true);
                }
            }
        ];
    }
    /*public function registerEvents(): array{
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
    }*/
}
