@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Doctors</h1>
            <p class="text-gray-500">Manage all registered doctors in the system</p>
        </div>

        <a href="{{ route('doctors.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
            + Add Doctor
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">

        <table class="min-w-full divide-y divide-gray-200">

            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Specialization</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-100">

                @forelse($doctors as $doctor)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $doctor->id }}
                        </td>

                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $doctor->name }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $doctor->email }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $doctor->phone }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs">
                                {{ $doctor->specialization }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-right space-x-2">

                            <!-- Edit -->
                            <a href="{{ route('doctors.edit', $doctor->id) }}"
                               class="text-indigo-600 hover:text-indigo-900 font-medium">
                                Edit
                            </a>

                            <!-- Delete -->
                            <form action="{{ route('doctors.destroy', $doctor->id) }}"
                                  method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Are you sure you want to delete this doctor?')">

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
                            No doctors found. Click “Add Doctor” to create one.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>
@endsection