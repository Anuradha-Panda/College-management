<?php

namespace App\Imports;

use App\Models\Teacher;
use App\Models\TeacherAttendance;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AttendanceImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $teacher = Teacher::where('employee_id', trim($row['employee_id']))->first();

        if (!$teacher) {
            return null;
        }

        // Convert Excel date (45931 → 2025-10-30)
        $formattedDate = is_numeric($row['date'])
            ? Date::excelToDateTimeObject($row['date'])->format('Y-m-d')
            : Carbon::parse($row['date'])->format('Y-m-d');

        // ✅ Convert Excel time decimal to time string (H:i:s)
        $entryTime = isset($row['entry_time']) && is_numeric($row['entry_time'])
            ? Date::excelToDateTimeObject($row['entry_time'])->format('H:i:s')
            : null;

        $exitTime = isset($row['exit_time']) && is_numeric($row['exit_time'])
            ? Date::excelToDateTimeObject($row['exit_time'])->format('H:i:s')
            : null;

        return TeacherAttendance::updateOrCreate(
            [
                'teacher_id'      => $teacher->id,
                'attendance_date' => $formattedDate,
            ],
            [
                'status'     => strtolower(trim($row['status'])),
                'entry_time' => $entryTime,
                'exit_time'  => $exitTime,
            ]
        );
    }
}
