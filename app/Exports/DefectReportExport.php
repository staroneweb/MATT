<?php

namespace App\Exports;

use App\Models\Defect;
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

//class DefectReportExport implements FromCollection
class DefectReportExport implements FromQuery, WithHeadings, WithMapping, WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    /*public function collection()
    {
        return Defect::all();
    }*/
    protected $keyword;
    protected $testcase_number;
    protected $defect_priority;
    protected $defect_severity;
    protected $defect_status;
    protected $defect_type;
    protected $defect_created_date_from;
    protected $defect_created_date_to;
    public function __construct($keyword = null, $testcase_number = null, $defect_priority = null, $defect_severity = null, $defect_status = null, $defect_type = null, $defect_created_date_from = null, $defect_created_date_to = null){
        $this->keyword = $keyword;
        $this->testcase_number = $testcase_number;
        $this->defect_priority = $defect_priority;
        $this->defect_severity = $defect_severity;
        $this->defect_status = $defect_status;
        $this->defect_type = $defect_type;
        $this->defect_created_date_from = $defect_created_date_from;
        $this->defect_created_date_to = $defect_created_date_to;
    }
    public function query(){
        Log::info('Export Request Parameters:', request()->all());
        $defect_reportData = Defect::query()->select([
            'projects.project_name',
		    'project_modules.module_name',
            'testcases.testcase_number',
		    'testcases.test_case_title',
            'testcase_status.testcase_status',
            'defects.defect_Code',
            'defects.defect_title',
            'defects.defect_desc', 
            'defect_severities.defect_severity',
            'defect_priorities.defect_priority',
            'defect_status.defect_status',
            'defect_types.defect_type',
            'testcases.test_case_desc',
            'testcases.testcase_version',            
            'testcase_categories.tc_category',
            'testcase_priorities.tcase_priority',
            'testcases.expected_execution_date',            
            'testcases.testcase_pre_condition',
            'testcases.testcase_post_condition',
            'testcases.testcase_steps_and_data',            
            'testcases.testcase_expected_result',
            'testcases.testcase_actual_result',           
            'executions.execution_status',
            'exe_done_by.name as execution_done_by',
            'executions.created_on',
            'def_assigned_by.name as defect_assigned_by',
            'def_assigned_to.name as defect_assigned_to',
            'defects.defect_assigned_dttm',
            'defects.reviewed',
            'def_reviewed_by.name as defect_reviewed_by',
            'defects.reviewed_dttm',
            'defects.resolve_by_dt',
            'defects.is_bug_issue'
        ])
        ->leftJoin('executions', 'executions.execution_id', '=', 'defects.execution_id')
        ->leftJoin('testcases', 'testcases.test_case_id', '=', 'executions.test_case_id')        
        ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
        ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
        ->leftJoin('testcase_status', 'testcase_status.testcase_status_id', '=', 'testcases.testcase_status_id')
        ->leftJoin('defect_severities', 'defect_severities.defect_sev_id', '=', 'defects.defect_severity')
        ->leftJoin('defect_priorities', 'defect_priorities.defect_pri_id', '=', 'defects.defect_priority')
        ->leftJoin('defect_status', 'defect_status.defect_status_id', '=', 'defects.defect_status')
        ->leftJoin('defect_types', 'defect_types.defect_type_id', '=', 'defects.defect_type')
        ->leftJoin('testcase_categories', 'testcase_categories.tc_category_id', '=', 'testcases.testcase_category')
        ->leftJoin('testcase_priorities', 'testcase_priorities.tcase_pri_id', '=', 'testcase_priority')
        ->leftJoin('users as exe_done_by', 'exe_done_by.user_id', '=', 'executions.executed_by')
        ->leftJoin('users as def_assigned_by', 'def_assigned_by.user_id', '=', 'defects.assigned_by')
        ->leftJoin('users as def_assigned_to', 'def_assigned_to.user_id', '=', 'defects.assigned_to')
        ->leftJoin('users as def_reviewed_by', 'def_reviewed_by.user_id', '=', 'defects.reviewd_by');

        try {
            if ($this->defect_created_date_from && $this->defect_created_date_to) {
                $defect_reportData->whereBetween('defects.created_on', [
                    Carbon::parse($this->defect_created_date_from)->startOfDay(),
                    Carbon::parse($this->defect_created_date_to)->endOfDay()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Invalid date format in DefectExport: ' . $e->getMessage(), [
                'defect_created_date_from' => $this->defect_created_date_from,
                'defect_created_date_to' => $this->defect_created_date_to
            ]);
            // Fallback to no date filter to avoid crashing
        }

        if ($this->keyword) {
            $defect_reportData->where(function ($q) {
                $q->where('testcases.testcase_number', 'like', '%' . $this->keyword . '%')
                ->orWhere('testcases.test_case_title', 'like', '%' . $this->keyword . '%');
            });
        }

        // Filter by testcase_number (exact or partial match)
        if ($this->testcase_number) {
            $defect_reportData->where('testcases.testcase_number', 'like', '%' . $this->testcase_number . '%');
        }

        // defect priority //
        if ($this->defect_priority) {
            $defect_reportData->where('defects.defect_priority', '=', $this->defect_priority);
        }

        // defect severity //
        if ($this->defect_severity) {
            $defect_reportData->where('defects.defect_severity', '=', $this->defect_severity);
        }

        // defect status //
        if ($this->defect_status) {
            $defect_reportData->where('defects.defect_status', '=', $this->defect_status);
        }

        // defect type //
        if ($this->defect_type) {
            $defect_reportData->where('defects.defect_type', '=', $this->defect_type);
        }

        $results = $defect_reportData->get();
        Log::info('DefectReportExport Results', [
            'count' => $results->count(),
            'data' => $results->toArray()
        ]);

        return $defect_reportData;

    }

    public function headings(): array
    {
        return [
            'Project Name',
            'Module',
            'Testcase Number',
            'Testcse Title',
            'Testcse Status',
            'Defect Code',
            'Defect Title',
            'Defect Description',
            'Defect Severity',
            'Defect Priority',
            'Defect Status',
            'Defect Type',
            'Testcase Description',
            'Testcase Version',
            'Testcase Category',
            'Testcase Priority',
            'Expected Execution Date',
            'Pre-Condition',
            'Post-Condition',
            'Execution Steps & Data',
            'Expected Result',
            'Actual Result',         
            'Execution Status',
            'Execution Done By',
            'Execution Date & Time',
            'Defect Assigned By',
            'Defect Assigned To',
            'Defect Assigned Date & Time',
            'Defect Reviewed ?', 
            'Defect Reviewed By',
            'Defect Review Date & Time',
            'Defect Resolve By Date',
            "Defect Is Bug / Issue?"    
        ];
    }

    public function map($defect): array{
        $stepsAndData = $this->parseHtmlStepsAndData($defect->testcase_steps_and_data);

        return [
            $defect->project_name,
            $defect->module_name,
            $defect->testcase_number,
            $defect->test_case_title,
            $defect->testcase_status,
            $defect->defect_Code,
            $defect->defect_title,
            $defect->defect_desc,
            $defect->defect_severity,
            $defect->defect_priority,
            $defect->defect_status,
            $defect->defect_type,
            $defect->test_case_desc,
            $defect->testcase_version,            
            $defect->tc_category,
            $defect->tcase_priority,          
            $defect->expected_execution_date ? Carbon::parse($defect->expected_execution_date)->format('d-m-Y') : '',
            $defect->testcase_pre_condition,
            $defect->testcase_post_condition,
            $stepsAndData['text'], // Use parsed text
            $defect->testcase_expected_result,
            $defect->testcase_actual_result, 
            $defect->execution_status,
            $defect->execution_done_by,           
            //$defect->created_by,
            $defect->created_on ? Carbon::parse($defect->created_on)->format('d-m-Y h:i:s') : '',
            $defect->defect_assigned_by, 
            $defect->defect_assigned_to,
            $defect->defect_assigned_dttm ? Carbon::parse($defect->defect_assigned_dttm)->format('d-m-Y h:i:s') : '',
            $defect->reviewed == 1 ? 'Yes' : 'No',
            $defect->defect_reviewed_by, 
            $defect->reviewed_dttm ? Carbon::parse($defect->reviewed_dttm)->format('d-m-Y h:i:s') : '',
            $defect->resolve_by_dt ? Carbon::parse($defect->resolve_by_dt)->format('d-m-Y') : '',
            $defect->is_bug_issue == 1 ? 'Yes' : 'No',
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
                $highestColumn = $event->sheet->getHighestColumn();
                $headerRange = 'A1:' . $highestColumn . '1';

                $event->sheet->getStyle($headerRange)->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FFCCCCCC'], // Light gray
                    ],
                ]);

                // Auto-size columns
                $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);
                for ($col = 1; $col <= $highestColumnIndex; $col++) {
                    $event->sheet->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col))->setAutoSize(true);
                }
                /*foreach (range('A', 'S') as $column) {
                    $event->sheet->getColumnDimension($column)->setAutoSize(true);
                }*/
            }
        ];
    }
}
