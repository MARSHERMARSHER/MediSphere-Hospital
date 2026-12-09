@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto p-6 bg-white rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-6">Edit Patient</h1>

    <form action="{{ route('patients.update', $patient->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Full Name</label>

            <input type="text"
                   name="full_name"
                   value="{{ $patient->full_name }}"
                   class="w-full border rounded-lg p-3">
        </div>

        <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg">
            Update Patient
        </button>

    </form>

</div>

@endsection