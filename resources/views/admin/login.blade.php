@extends('admin.layout')

@section('content')
    <div class="d-flex justify-content-center align-items-center vh-100 bg-light">
        <div class="card shadow" style="width: 420px;">
            <div class="card-body p-5">
                <h3 class="text-center mb-4">Login in admin panel</h3>

                <form method="POST" action="{{ route('admin.login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password"
                               name="password"
                               class="form-control form-control-lg"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        Log in
                    </button>
                </form>

                @if ($errors->any())
                    <div class="alert alert-danger mt-3">
                        {{ $errors->first('password') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
