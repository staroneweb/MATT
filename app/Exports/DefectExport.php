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

use Carbon\Carbon;
//use function Ramsey\Uuid\v1;

//class DefectExport implements FromCollection
//class DefectExport implements FromCollection, WithHeadings
    class DefectExport implements FromQuery, WithHeadings, WithMapping, WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    /*public function collection()
    {
        return Defect::all();
    }*/
    protected $resolveFromDate;
    protected $resolveToDate;
    public function __construct($resolveFromDate = null, $resolveToDate = null){
        $this->resolveFromDate = $resolveFromDate;
        $this->resolveToDate = $resolveToDate;
    }

    public function query(){
        $query = Defect::query()
        ->leftJoin('defect_severities', 'defect_severities.defect_sev_id', '=', 'defects.defect_severity')
        ->leftJoin('defect_priorities', 'defect_priorities.defect_pri_id', '=', 'defects.defect_priority')
        ->leftJoin('defect_status',     'defect_status.defect_status_id', '=', 'defects.defect_status')
        ->leftJoin('defect_types', 'defect_types.defect_type_id', '=', 'defects.defect_type')
        ->leftJoin('users as ref_review', 'ref_review.user_id', '=', 'defects.reviewd_by')
        ->leftJoin('users as ref_ass_by', 'ref_ass_by.user_id', '=', 'defects.assigned_by')
        ->leftJoin('users as ref_ass_to', 'ref_ass_to.user_id', '=', 'defects.assigned_to')
        ->leftJoin('users as ref_created_by', 'ref_created_by.user_id', '=', 'defects.created_by')
        ->leftJoin('users as ref_updated_by', 'ref_updated_by.user_id', '=', 'defects.updated_by')
        ->leftJoin('executions as exe', 'exe.execution_id', '=', 'defects.execution_id') 
        ->leftJoin('testcases as tc', 'tc.test_case_id', '=', 'exe.test_case_id')        
        ->leftJoin('projects', 'projects.project_id', '=', 'tc.project_id')
        ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'tc.module_id')
        ->whereNotIn('defect_status.defect_status', ['Open', 'open', 'OPEN','Not Resolved', 'not resolved', 'NOT RESOLVED'])  
        ->select(
            'projects.project_name',            
            'project_modules.module_name',
            'tc.testcase_number',
            'defects.defect_Code',
            'defects.defect_title',
            'defects.defect_desc',
            'defect_severities.defect_severity',
            'defect_priorities.defect_priority',
            'defect_status.defect_status',
            'defect_types.defect_type',
            'defects.reviewed',
            'ref_review.name as reviewd_by',
            'defects.reviewed_dttm',
            'ref_ass_by.name as assigned_by',
            'ref_ass_to.name as assigned_to',
            'defects.defect_assigned_dttm',
            'defects.resolve_by_dt',
            'ref_created_by.name as created_by',
            'defects.created_on',
            'ref_updated_by.name as updated_by',
            'defects.updated_on',
            'defects.is_bug_issue'            
        );
        // Apply whereBetween only if both dates are provided and valid
        try {
            if ($this->resolveFromDate && $this->resolveToDate) {
                $query->whereBetween('defects.resolve_by_dt', [
                    Carbon::parse($this->resolveFromDate)->startOfDay(),
                    Carbon::parse($this->resolveToDate)->endOfDay()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Invalid date format in DefectExport: ' . $e->getMessage(), [
                'resolve_from_date' => $this->resolveFromDate,
                'resolve_to_date' => $this->resolveToDate
            ]);
            // Fallback to no date filter to avoid crashing
        }
        return $query;
        /*if ($this->resolveFromDate && $this->resolveToDate) {
            $query->whereBetween('defects.resolve_by_dt', [
                Carbon::parse($this->resolveFromDate)->startOfDay(),
                Carbon::parse($this->resolveToDate)->endOfDay()
            ]);
        }*/
    }
    public function headings(): array
    {
        return [
            'Project Name',
            'Module',
            'Testcase Number',
            'Defect Code',
            'Defect Title',
            'Defect Description',
            'Defect Severity',
            'Defect Priority',
            'Defect Status',
            'Defect Type',
            'Defect Reviewed?',
            'Reviewed By',
            'Review Date & Time',
            'Assigned By',
            'Assigned To',
            'Defect Assignment Date & Time',
            'Resolve By Date',
            'Created By',
            'Created At',
            'Updated By',
            'Updated At',
            'Bug/Issue or not?'                       
        ];
    }
    public function map($defect): array
    {
        return [
            $defect->project_name,
            $defect->module_name,
            $defect->testcase_number,
            $defect->defect_Code,
            $defect->defect_title,
            $defect->defect_desc,
            $defect->defect_severity,
            $defect->defect_priority,
            $defect->defect_status,
            $defect->defect_type,
            $defect->reviewed == 1 ? 'Yes' : 'No',
            $defect->reviewd_by,
            $defect->reviewed_dttm ? Carbon::parse($defect->reviewed_dttm)->format('d-m-Y h:i:s') : '',
            $defect->assigned_by,
            $defect->assigned_to,
            $defect->defect_assigned_dttm ? Carbon::parse($defect->defect_assigned_dttm)->format('d-m-Y h:i:s') : '',          
            $defect->resolve_by_dt ? Carbon::parse($defect->resolve_by_dt)->format('d-m-Y') : '',
            $defect->created_by,
            $defect->created_on ? Carbon::parse($defect->created_on)->format('d-m-Y h:i:s') : '',
            $defect->updated_by,
            $defect->updated_on ? Carbon::parse($defect->updated_on)->format('d-m-Y h:i:s') : '',
            $defect->is_bug_issue == 'Y' ? 'Yes' : 'No'        
        ];
    }
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Make header row bold
                $event->sheet->getStyle('A1:V1')->getFont()->setBold(true);

                // Get the highest row number
                $highestRow = $event->sheet->getHighestRow();

                // Current date in d-m-Y (e.g., 09-07-2025)
                $currentDate = Carbon::today()->format('d-m-Y');
                $currentDateParsed = Carbon::createFromFormat('d-m-Y', $currentDate);

                \Log::info('Starting styling for DefectExport', [
                    'highest_row' => $highestRow,
                    'current_date' => $currentDate
                ]);

                // Iterate through data rows (start from row 2)
                for ($row = 2; $row <= $highestRow; $row++) {
                    $status = $event->sheet->getCell("I{$row}")->getValue();
                    $resolveByDt = $event->sheet->getCell("Q{$row}")->getValue();

                    \Log::info('Processing row ' . $row, [
                        'defect_status' => $status,
                        'resolve_by_dt' => $resolveByDt
                    ]);

                    $isOverdue = false;
                    if ($resolveByDt) {
                        try {
                            $parsedDate = Carbon::createFromFormat('d-m-Y', $resolveByDt);
                            if ($parsedDate) {
                                $isOverdue = $parsedDate->lt($currentDateParsed);
                                \Log::info('Parsed resolve_by_dt for row ' . $row, [
                                    'parsed_date' => $parsedDate->format('d-m-Y'),
                                    'is_overdue' => $isOverdue
                                ]);
                            }
                        } catch (\Exception $e) {
                            \Log::warning('Invalid resolve_by_dt format in row ' . $row . ': ' . $resolveByDt, [
                                'error' => $e->getMessage()
                            ]);
                        }
                    }

                    if ($isOverdue && strtolower(trim($status)) === 'closed') {
                        \Log::info('Applying Scenario 2 for row ' . $row . ': Closed and overdue');
                        $event->sheet->getStyle("A{$row}:V{$row}")->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()
                            ->setARGB('FF92D050'); // Light green
                        $event->sheet->getStyle("I{$row}")->applyFromArray([
                            'font' => [
                                'bold' => true,
                                'color' => ['argb' => Color::COLOR_RED],
                            ],
                        ]);
                    } elseif ($isOverdue && strtolower(trim($status)) !== 'closed') {
                        \Log::info('Applying Scenario 1 for row ' . $row . ': Overdue and not Closed');
                        $event->sheet->getStyle("A{$row}:V{$row}")->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()
                            ->setARGB('FFFFCCCC'); // Light red
                    }
                }
            }
        ];
    }
}
