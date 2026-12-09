@extends('layouts.app')

@section('content')

<div style="max-width: 900px; margin: auto;">

    <div style="background: blue; color: white; padding: 20px; border-radius: 10px;">
        <h2>Patient Profile</h2>
        <p>{{ $patient->full_name }}</p>
    </div>

    <br>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">

        <div style="padding: 15px; background: #f4f4f4; border-radius: 10px;">
            <strong>Gender:</strong> {{ $patient->gender }}
        </div>

        <div style="padding: 15px; background: #f4f4f4; border-radius: 10px;">
            <strong>Age:</strong> {{ $patient->age }}
        </div>

        <div style="padding: 15px; background: #f4f4f4; border-radius: 10px;">
            <strong>Phone:</strong> {{ $patient->phone }}
        </div>

        <div style="padding: 15px; background: #f4f4f4; border-radius: 10px;">
            <strong>Email:</strong> {{ $patient->email }}
        </div>

        <div style="padding: 15px; background: #f4f4f4; border-radius: 10px;">
            <strong>Blood Group:</strong> {{ $patient->blood_group }}
        </div>

        <div style="padding: 15px; background: #f4f4f4; border-radius: 10px;">
            <strong>National ID:</strong> {{ $patient->national_id }}
        </div>

        <div style="padding: 15px; background: #f4f4f4; border-radius: 10px;">
            <strong>Bed ID:</strong> {{ $patient->bed_id }}
        </div>

    </div>

    <br>

    <div style="background: #fff3cd; padding: 20px; border-radius: 10px;">
        <h3>Medical History</h3>
        <p>{{ $patient->medical_history }}</p>
    </div>

    <br>

    <a href="{{ route('patients.index') }}"
       style="padding: 10px 15px; background:blue; color: white; text-decoration: none; border-radius: 5px;">
       ← Back
    </a>

</div>

@endsection