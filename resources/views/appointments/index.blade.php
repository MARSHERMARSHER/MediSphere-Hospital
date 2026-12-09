@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Appointments</h1>
            <p class="text-gray-500">Manage hospital appointments efficiently</p>
        </div>

        <a href="{{ route('appointments.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
            + New Appointment
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">

        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-gray-500 text-sm">Total</p>
            <h2 class="text-2xl font-bold text-gray-800">{{ $totalAppointments ?? 0 }}</h2>
        </div>

        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-gray-500 text-sm">Today</p>
            <h2 class="text-2xl font-bold text-blue-600">{{ $todayAppointments ?? 0 }}</h2>
        </div>

        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-gray-500 text-sm">Pending</p>
            <h2 class="text-2xl font-bold text-yellow-600">{{ $pendingAppointments ?? 0 }}</h2>
        </div>

        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-gray-500 text-sm">Completed</p>
            <h2 class="text-2xl font-bold text-green-600">{{ $completedAppointments ?? 0 }}</h2>
        </div>

        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-gray-500 text-sm">Cancelled</p>
            <h2 class="text-2xl font-bold text-red-600">{{ $cancelledAppointments ?? 0 }}</h2>
        </div>
    </div>

    <!-- Appointments Table -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">

        <table class="min-w-full divide-y divide-gray-200">

            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-100">

                @forelse($appointments as $appointment)
                    <tr class="hover:bg-gray-50">

                        <td class="px-6 py-4 text-gray-800 font-medium">
                            {{ $appointment->patient->name ?? 'N/A' }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $appointment->doctor->name ?? 'N/A' }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $appointment->appointment_date }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $appointment->appointment_time }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs
                                @if($appointment->status == 'pending') bg-yellow-100 text-yellow-700
                                @elseif($appointment->status == 'completed') bg-green-100 text-green-700
                                @else bg-red-100 text-red-700 @endif">

                                {{ ucfirst($appointment->status) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-right space-x-2">

                            <a href="{{ route('appointments.edit', $appointment->id) }}"
                               class="text-indigo-600 hover:text-indigo-900 font-medium">
                                Edit
                            </a>

                            <form action="{{ route('appointments.destroy', $appointment->id) }}"
                                  method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Delete this appointment?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 hover:text-red-900 font-medium">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-gray-500">
                            No appointments found. Create a new appointment to get started.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>
@endsection