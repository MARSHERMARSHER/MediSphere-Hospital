@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">Patients</h1>
            <p class="text-gray-500">Manage hospital patients efficiently</p>
        </div>

        <a href="{{ route('patients.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl shadow">
            + Add Patient
        </a>

    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-gray-500">Total Patients</p>
            <h2 class="text-3xl font-bold text-blue-600">
                {{ $patients->count() }}
            </h2>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-gray-500">Active Cases</p>
            <h2 class="text-3xl font-bold text-green-600">
                {{ $patients->count() }}
            </h2>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-gray-500">Today Visits</p>
            <h2 class="text-3xl font-bold text-purple-600">
                0
            </h2>
        </div>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">
                <tr>
                    <th class="text-left p-4">Patient</th>
                    <th class="text-left p-4">Gender</th>
                    <th class="text-left p-4">Age</th>
                    <th class="text-right p-4">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($patients as $patient)

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-4 font-semibold">
                        {{ $patient->full_name }}
                    </td>

                    <td class="p-4">
                        {{ $patient->gender }}
                    </td>

                    <td class="p-4">
                        {{ $patient->age }}
                    </td>

                    <td class="p-4 text-right space-x-2">

                        <!-- VIEW -->
                        <a href="{{ route('patients.show', $patient->id) }}"
                           class="bg-blue-100 text-blue-700 px-3 py-1 rounded-lg">
                            View
                        </a>

                        <!-- EDIT -->
                        <a href="{{ route('patients.edit', $patient->id) }}"
                           class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-lg">
                            Edit
                        </a>

                        <!-- DELETE -->
                        <form action="{{ route('patients.destroy', $patient->id) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this patient?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg">

                                Delete

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="4" class="text-center p-6 text-gray-500">
                        No patients found
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection