@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6">

    <h2 class="text-2xl font-bold mb-4">Create Appointment</h2>

    <form method="POST" action="{{ route('appointments.store') }}">
        @csrf

        <input type="text" name="doctor_id" placeholder="Doctor ID" class="w-full mb-3 p-2 border">

        <input type="text" name="patient_id" placeholder="Patient ID" class="w-full mb-3 p-2 border">

        <input type="date" name="appointment_date" class="w-full mb-3 p-2 border">

        <input type="time" name="appointment_time" class="w-full mb-3 p-2 border">

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Save Appointment
        </button>

    </form>

</div>
@endsection