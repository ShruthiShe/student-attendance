@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Attendance Report for {{ $student->name }} ({{ $student->roll_number }})</span>
                    <a href="{{ route('students.index') }}" class="btn btn-sm btn-secondary">Back to Students</a>
                </div>

                <div class="card-body">
                    <form method="GET" action="{{ route('attendance.show', $student->id) }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="from_date">From Date</label>
                                <input type="date" class="form-control" id="from_date" name="from_date"
                                    value="{{ request('from_date') }}">
                            </div>
                            <div class="col-md-4">
                                <label for="to_date">To Date</label>
                                <input type="date" class="form-control" id="to_date" name="to_date"
                                    value="{{ request('to_date') }}">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary mr-2">Filter</button>
                                <a href="{{ route('attendance.show', $student->id) }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </form>

                    @if($attendances->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Day</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attendances as $attendance)
                                        <tr>
                                            <td>{{ $attendance->date->format('Y-m-d') }}</td>
                                            <td>{{ $attendance->date->format('l') }}</td>
                                            <td>
                                                <span class="badge bg-{{ $attendance->status == 'present' ? 'success' : 'danger' }}">
                                                    {{ ucfirst($attendance->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            <h5>Summary</h5>
                            <p>Total Days: {{ $attendances->count() }}</p>
                            <p>Present: {{ $attendances->where('status', 'present')->count() }} days</p>
                            <p>Absent: {{ $attendances->where('status', 'absent')->count() }} days</p>
                            <p>Attendance Percentage:
                                {{ number_format(($attendances->where('status', 'present')->count() / max($attendances->count(), 1)) * 100, 2) }}%
                            </p>
                        </div>
                    @else
                        <p class="text-center">No attendance records found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
