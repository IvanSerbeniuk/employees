@extends('admin.layout')

@section('content')
    <div class="p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Employees</h2>
            <div>
                <button class="btn btn-outline-secondary me-2" onclick="toggleFilter()">
                    <i class="bi bi-filter"></i> Filters
                </button>
                <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#createModal">
                    <i class="bi bi-plus-lg"></i> Add employee
                </button>
                <a href="{{ route('admin.employees.export') }}?{{ request()->getQueryString() }}" class="btn btn-info text-white me-2">
                    <i class="bi bi-download"></i> Export Excel
                </a>
                <form action="{{ route('admin.employees.import') }}" method="POST" enctype="multipart/form-data" class="d-inline">
                    @csrf
                    <input type="file" name="file" class="form-control d-inline w-auto" accept=".xlsx,.xls" required>
                    <button type="submit" class="btn btn-primary">Import from Excel</button>
                </form>
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Filters -->
        <div id="filterMenu" class="filter-menu" style="display: none;">
            <form method="GET">
                @csrf
                <div class="row g-3">
                    <div class="col-12"><strong>Filter</strong></div>

                    <div class="col-12">
                        <label>Name</label>
                        <input type="text" name="filter[first_name]" class="form-control" value="{{ request('filter.first_name') }}">
                    </div>
                    <div class="col-12">
                        <label>Second name</label>
                        <input type="text" name="filter[last_name]" class="form-control" value="{{ request('filter.last_name') }}">
                    </div>
                    <div class="col-12">
                        <label>Email</label>
                        <input type="text" name="filter[email]" class="form-control" value="{{ request('filter.email') }}">
                    </div>
                    <div class="col-12">
                        <label>Position</label>
                        <input type="text" name="filter[position]" class="form-control" value="{{ request('filter.position') }}">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3 w-100">Apply filters</button>
                <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary mt-2 w-100">Reset filters</a>
            </form>
        </div>

        <!-- Table -->
        <div class="table-wrapper" style="height: 518px">
            <table class="table table-hover table-bordered mt-3">
            <thead class="table-dark">
            <tr>
                <th width="40"><input type="checkbox" onclick="toggleAll(this)"></th>
                <th>
                    <a href="?sort=first_name&dir={{ request('dir') === 'asc' ? 'desc' : 'asc' }}">
                        Name
                        @if(request('sort') == 'first_name')
                            {{ request('dir') == 'asc' ? '↑' : '↓' }}
                        @endif
                    </a>
                </th>
                <th>Second name</th>
                <th>Email</th>
                <th>Position</th>
                <th>Salary</th>
                <th>Date of hire</th>
                <th>Phone</th>
                <th width="120">Action</th>
            </tr>
            </thead>
            <tbody>
            @forelse($employees ?? [] as $employee)
                <tr>
                    <td><input type="checkbox" class="row-check" value="{{ $employee->id }}"></td>
                    <td>{{ $employee->first_name }}</td>
                    <td>{{ $employee->last_name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->position }}</td>
                    <td>{{ number_format($employee->salary, 2) }} ₴</td>
                    <td>{{ $employee->hire_date->format('d.m.Y') }}</td>
                    <td>{{ $employee->phone }}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick="editEmployee({{ json_encode($employee) }})">Edit</button>
                        <form action="{{ route('admin.employees.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Del</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center py-4">No employee</td>
                </tr>
            @endforelse
            </tbody>
        </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center">
            {{ $employees->links() ?? '' }}
            <button class="btn btn-danger" onclick="bulkDelete()">Delete selected</button>
        </div>
    </div>

    <!-- Modal adding -->
    <!-- Modal Add / Edit Employee -->
    <div class="modal fade" id="employeeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="employeeForm" method="POST" class="modal-content">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Добавить сотрудника</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name </label>
                        <input type="text" pattern="^[A-Za-zА-Яа-яЁё\s]+$" name="first_name" id="first_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Second Name </label>
                        <input type="text" pattern="^[A-Za-zА-Яа-яЁё\s]+$" name="last_name" id="last_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Position</label>
                        <input type="text" name="position" id="position" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Salary</label>
                        <input type="number" step="0.01" name="salary" id="salary" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hiring date</label>
                        <input type="date" name="hire_date" id="hire_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input   name="phone" type="tel"  pattern="[\+]?[0-9\s\-\(\)]+" id="phone" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="submitBtn">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleFilter() {
            const menu = document.getElementById('filterMenu');
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        }

        function toggleAll(cb) {
            document.querySelectorAll('.row-check').forEach(ch => ch.checked = cb.checked);
        }

        function bulkDelete() {
            const ids = Array.from(document.querySelectorAll('.row-check:checked')).map(ch => ch.value);
            if (ids.length === 0) return alert('Выберите сотрудников');
            if (!confirm('Удалить выбранных?')) return;

            fetch('{{ route("admin.employees.bulk-delete") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ ids: ids })
            }).then(() => location.reload());
        }

        // === Edit & Create Modal ===
        let currentEmployeeId = null;

        function showCreateModal() {
            currentEmployeeId = null;
            document.getElementById('modalTitle').textContent = 'Добавить сотрудника';
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('employeeForm').action = '{{ route("admin.employees.store") }}';
            document.getElementById('employeeForm').reset();

            const modal = new bootstrap.Modal(document.getElementById('employeeModal'));
            modal.show();
        }

        function editEmployee(emp) {
            currentEmployeeId = emp.id;

            document.getElementById('modalTitle').textContent = 'Редактировать сотрудника';
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('employeeForm').action = `/admin/employees/${emp.id}`;

            // Заполняем форму
            document.getElementById('first_name').value = emp.first_name || '';
            document.getElementById('last_name').value  = emp.last_name || '';
            document.getElementById('email').value      = emp.email || '';
            document.getElementById('position').value   = emp.position || '';
            document.getElementById('salary').value     = emp.salary || '';
            document.getElementById('phone').value      = emp.phone || '';

            let hireDate = '';
            if (emp.hire_date) {
                if (typeof emp.hire_date === 'string') {
                    hireDate = emp.hire_date.substring(0, 10);
                }
                else if (emp.hire_date.date) {
                    hireDate = emp.hire_date.date.substring(0, 10);
                }
            }
            document.getElementById('hire_date').value = hireDate;

            const modal = new bootstrap.Modal(document.getElementById('employeeModal'));
            modal.show();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const addBtn = document.querySelector('[data-bs-target="#createModal"]');
            if (addBtn) {
                addBtn.setAttribute('onclick', 'showCreateModal()');
                addBtn.removeAttribute('data-bs-target'); // убираем старый modal
            }
        });
    </script>
@endsection
