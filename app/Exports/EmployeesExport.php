<?php
namespace App\Exports;
use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EmployeesExport implements FromQuery, WithHeadings
{
    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query->select([
            'first_name',
            'last_name',
            'email',
            'position',
            'salary',
            'hire_date',
            'phone',
        ]);
    }


    public function headings(): array
    {
        return ['Name', 'Second Name', 'Email', 'Position', 'Salary', 'Hiring Date', 'Phone'];
    }

}
