@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto p-6">

    <h1 class="text-3xl font-bold text-blue-700 text-center mb-6">
        ADD DOCTOR
    </h1>

    <form method="POST" action="{{ route('doctors.store') }}"
          class="bg-white p-6 rounded-lg shadow-md">

        @csrf

        <!-- Name -->
        <input type="text"
               name="name"
               placeholder="Full Name"
               class="w-full border rounded-lg p-3 mb-4">

        <!-- Email -->
        <input type="email"
               name="email"
               placeholder="Email"
               class="w-full border rounded-lg p-3 mb-4">

        <!-- Phone -->
        <input type="text"
               name="phone"
               placeholder="Phone"
               class="w-full border rounded-lg p-3 mb-4">

        <!-- Specialization -->
        <input type="text"
               name="specialization"
               placeholder="Specialization"
               class="w-full border rounded-lg p-3 mb-4">

        <!-- Submit -->
        <button type="submit"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg w-full">
            Save Doctor
        </button>

    </form>

</div>

@endsection