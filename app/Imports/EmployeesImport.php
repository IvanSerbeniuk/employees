<?php

namespace App\Imports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class EmployeesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $hireDate = null;
        $dateValue = $row['hiring_date']
            ?? $row['hire_date']
            ?? $row['hiring date']
            ?? $row['date']
            ?? null;

        if ($dateValue !== null) {
            try {
                if (is_numeric($dateValue)) {

                    $hireDate = Carbon::instance(
                        \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dateValue)
                    )->format('Y-m-d');
                } else {
                    $hireDate = Carbon::parse($dateValue)->format('Y-m-d');
                }
            } catch (\Exception $e) {
                $hireDate = now()->format('Y-m-d');
            }
        }

        if (!$hireDate) {
            $hireDate = now()->format('Y-m-d');
        }

        return new Employee([
            'first_name' => trim($row['name'] ?? $row['first_name'] ?? ''),
            'last_name'  => trim($row['second_name'] ?? $row['second_n'] ?? ''),
            'email'      => trim($row['email'] ?? ''),
            'position'   => trim($row['position'] ?? ''),
            'salary'     => (float) ($row['salary'] ?? 0),
            'hire_date'  => $hireDate,
            'phone'      => trim($row['phone'] ?? ''),
        ]);
    }

    public function headingRow(): int
    {
        return 1;
    }
}
