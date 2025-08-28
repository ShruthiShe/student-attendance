@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Welcome to Student Attendance Tracker</div>

                <div class="card-body">
                    <h4>Features:</h4>
                    <ul>
                        <li>Add, view, and delete students</li>
                        <li>Mark daily attendance (Present/Absent)</li>
                        <li>View attendance report for each student by date</li>
                        <li>Filter attendance reports by date range</li>
                    </ul>

                    <div class="mt-4">
                        <a href="{{ route('students.index') }}" class="btn btn-primary mr-2">Manage Students</a>
                        <a href="{{ route('attendance.today') }}" class="btn btn-success">Mark Today's Attendance</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
