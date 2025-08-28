@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">Mark Attendance for {{ $today }}</div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('attendance.today.store') }}">
                        @csrf
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Roll Number</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                    <tr>
                                        <td>{{ $student->name }}</td>
                                        <td>{{ $student->roll_number }}</td>
                                        <td>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio"
                                                    name="attendance[{{ $student->id }}]"
                                                    id="present{{ $student->id }}"
                                                    value="present"
                                                    {{ isset($attendance[$student->id]) && $attendance[$student->id]->status == 'present' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="present{{ $student->id }}">Present</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio"
                                                    name="attendance[{{ $student->id }}]"
                                                    id="absent{{ $student->id }}"
                                                    value="absent"
                                                    {{ isset($attendance[$student->id]) && $attendance[$student->id]->status == 'absent' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="absent{{ $student->id }}">Absent</label>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <button type="submit" class="btn btn-primary">Save Attendance</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
