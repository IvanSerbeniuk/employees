<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\AdminSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\EmployeesImport;
use App\Exports\EmployeesExport;

class EmployeeController extends Controller
{
    // ====================== Authorisation ======================
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate(['password' => 'required']);

        $setting = AdminSetting::first();
        if ($setting && Hash::check($request->password, $setting->password_hash)) {
            session(['admin_authenticated' => true]);
            return redirect()->route('admin.employees.index');
        }

        return back()->withErrors(['password' => 'incorrect password']);
    }

    public function logout()
    {
        session()->forget('admin_authenticated');
        return redirect()->route('admin.login');
    }

    // ====================== CRUD ======================
    public function index(Request $request)
    {
        $query = Employee::query();

        // === filtering ===
        $filters = $request->query('filter', []);
        if (is_array($filters)) {
            foreach ($filters as $field => $value) {
                if ($value !== '' && $value !== null) {
                    if ($field === 'salary') {
                        $operator = $request->query('operator.' . $field, '=');
                        $query->where($field, $operator, $value);
                    } else {
                        $query->where($field, 'LIKE', "%{$value}%");
                    }
                }
            }
        }

        // === sorting ===
        // sorting
        $sort = $request->get('sort', 'id');
        $dir  = $request->get('dir', 'desc');

        $allowedSorts = [
            'first_name',
            'last_name',
            'email',
            'position',
            'salary',
            'hire_date',
        ];

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'id';
        }

        if (!in_array($dir, ['asc', 'desc'])) {
            $dir = 'desc';
        }

        $query->orderBy($sort, $dir);

        $employees = $query->paginate(10)->withQueryString();

        return view('admin.employees.index', compact('employees'));
//        return view('admin.employees.index', compact('employees', 'sort', 'direction'));
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|regex:/^[^0-9]+$/',
            'last_name'  => 'required|string|regex:/^[^0-9]+$/',
            'email'      => 'required|email|unique:employees',
            'position'   => 'required|string',
            'salary'     => 'required|numeric|min:0',
            'hire_date'  => 'required|date',
            'phone'      => 'required|regex:/^[\+]?[0-9\s\-\(\)]+$/',
        ]);

        Employee::create($validated);


        return redirect()->route('admin.employees.index')
            ->with('success', 'employee added successfully');
    }

    public function edit(Employee $employee)
    {
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|regex:/^[^0-9]+$/',
            'last_name'  => 'required|string|regex:/^[^0-9]+$/',
            'email'      => 'required|email|unique:employees,email,' . $employee->id,
            'position'   => 'required|string',
            'salary'     => 'required|numeric|min:0',
            'hire_date'  => 'required|date',
            'phone'      => 'required|regex:/^[\+]?[0-9\s\-\(\)]+$/',
        ]);

        $employee->update($validated);
        return redirect()->route('admin.employees.index')->with('success', 'employee is updated');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('admin.employees.index')->with('success', 'Deleted');
    }


    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        Employee::whereIn('id', $ids)->delete();
        return response()->json(['success' => true]);
    }


    public function export(Request $request)
    {
        $query = Employee::query();

        $filters = $request->query('filter', []);
        if (is_array($filters)) {
            foreach ($filters as $field => $value) {
                if ($value !== '' && $value !== null) {
                    if ($field === 'salary') {
                        $operator = $request->query('operator.' . $field, '=');
                        $query->where($field, $operator, $value);
                    } else {
                        $query->where($field, 'LIKE', "%{$value}%");
                    }
                }
            }
        }

        $sort = $request->get('sort', 'id');
        $direction = $request->get('direction', 'desc');
        $query->orderBy($sort, $direction);

        return Excel::download(
            new EmployeesExport($query),
            'employees_' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:10240'
        ]);

        try {
            Excel::import(new EmployeesImport, $request->file('file'));

            return redirect()->route('admin.employees.index')
                ->with('success', 'Import done successfully');

        } catch (\Exception $e) {
            return redirect()->route('admin.employees.index')
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
