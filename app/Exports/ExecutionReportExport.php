<?php

namespace App\Exports;

use App\Models\Execution;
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

//class ExecutionReportExport implements FromCollection
class ExecutionReportExport implements FromQuery, WithHeadings, WithMapping, WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    /*public function collection()
    {
        return Execution::all();
    }*/
    protected $exe_created_date_from;
    protected $exe_created_date_to;
    protected $execution_status;
    public function __construct($exe_created_date_from = null, $exe_created_date_to = null, $execution_status = null){
        $this->exe_created_date_from = $exe_created_date_from;
        $this->exe_created_date_to = $exe_created_date_to;
        $this->execution_status = $execution_status;
    }
    public function query(){
        \Log::info('Export Request Parameters:', request()->all());
        $exe_reportData = Execution::query()->select([
            'projects.project_name',
            'project_modules.module_name',
            'testcases.testcase_number',
            'testcases.test_case_title',
            'testcase_status.testcase_status',
            'executions.execution_status',
            'exe_done_by.name as execution_done_by',
            'executions.created_on',           
            'testcases.testcase_version',
            'testcase_categories.tc_category',
            'testcase_priorities.tcase_priority',            
            'testcases.expected_execution_date',
            'testcases.testcase_pre_condition',            
            'testcases.testcase_post_condition',
            'testcases.testcase_steps_and_data',
            'testcases.testcase_expected_result',
            'testcases.testcase_actual_result',   
        ])
        ->leftJoin('testcases', 'testcases.test_case_id', '=', 'executions.test_case_id')
        ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
        ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
        ->leftJoin('testcase_status', 'testcase_status.testcase_status_id', '=', 'testcases.testcase_status_id')
        ->leftJoin('users as exe_done_by', 'exe_done_by.user_id', '=', 'executions.executed_by')
        ->leftJoin('testcase_categories', 'testcase_categories.tc_category_id', '=', 'testcases.testcase_category')
        ->leftJoin('testcase_priorities', 'testcase_priorities.tcase_pri_id', '=', 'testcase_priority');

        try {
            if ($this->exe_created_date_from && $this->exe_created_date_to) {
                $exe_reportData->whereBetween('executions.created_on', [
                    Carbon::parse($this->exe_created_date_from)->startOfDay(),
                    Carbon::parse($this->exe_created_date_to)->endOfDay()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Invalid date format in DefectExport: ' . $e->getMessage(), [
                'resolve_from_date' => $this->exe_created_date_from,
                'resolve_to_date' => $this->exe_created_date_to
            ]);
            // Fallback to no date filter to avoid crashing
        }
        /*if (!empty($execution_status)) {
            $exe_reportData->where('executions.execution_status', $execution_status);
        }*/
        if (!empty($this->execution_status)) {
            $exe_reportData->whereRaw('LOWER(executions.execution_status) = ?', [strtolower($this->execution_status)]);
        }

        Log::info('Export Query:', ['query' => $exe_reportData->toSql(), 'bindings' => $exe_reportData->getBindings()]);

        $results = $exe_reportData->get();
        return $exe_reportData;
    }
    public function headings(): array
    {
        return [
            'Project Name',
            'Module',
            'Testcase Number',
            'Testcse Title',
            'Testcse Status',
            'Execution Status',
            'Execution Done By',
            'Execution Date & Time',
            'Testcase Version',
            'Testcase Category',
            'Testcase Priority',
            'Expected Execution Date',
            'Pre-Condition',
            'Post-Condition',
            'Execution Steps & Data',
            'Expected Result',
            'Actual Result'                   
        ];
    }
    public function map($execution): array{
        $stepsAndData = $this->parseHtmlStepsAndData($execution->testcase_steps_and_data);
        return [
            $execution->project_name,
            $execution->module_name,
            $execution->testcase_number,
            $execution->test_case_title,
            $execution->testcase_status,
            $execution->execution_status,
            $execution->execution_done_by,
            $execution->created_on ? Carbon::parse($execution->created_on)->format('d-m-Y h:i:s') : '',
            $execution->testcase_version,
            $execution->tc_category,
            $execution->tcase_priority,
            $execution->expected_execution_date ? Carbon::parse($execution->expected_execution_date)->format('d-m-Y') : '',         
            $execution->testcase_pre_condition,
            $execution->testcase_post_condition,
            $stepsAndData['text'],
            $execution->testcase_expected_result,
            $execution->testcase_actual_result 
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
                $event->sheet->getStyle('A1:Q1')->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FFCCCCCC'], // Light gray
                    ],
                ]);

                // Auto-size columns
                foreach (range('A', 'Q') as $column) {
                    $event->sheet->getColumnDimension($column)->setAutoSize(true);
                }
            }
        ];
    }
}
