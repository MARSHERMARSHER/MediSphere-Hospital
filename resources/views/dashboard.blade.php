@extends('layouts.app')

@section('content')

<div class="p-6">

    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white rounded-2xl p-8 shadow-lg mb-8">

        <div class="flex flex-col md:flex-row items-center justify-between">

            <div>
                <h1 class="text-4xl font-bold mb-3 font family:Times New Roman, Times, serif;">
                    Medisphere Hospital Management System
                </h1>

                <p class="text-lg text-blue-100">
                    Manage patients, doctors, appointments, reports, and hospital operations efficiently.
                </p>

                <div class="mt-6 flex gap-4">

                    <a href="{{ route('patients.index') }}"
                       class="bg-white text-blue-700 px-5 py-3 rounded-xl font-semibold shadow hover:bg-gray-100 transition">
                        View Patients
                    </a>

                    <a href="#"
                       class="bg-blue-500 px-5 py-3 rounded-xl font-semibold hover:bg-blue-600 transition">
                        Generate Reports
                    </a>

                </div>
            </div>

            <!-- Icon Section -->
            <div class="hidden md:block">
                <div class="bg-white/10 p-6 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-32 w-32 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.5"
                              d="M8 9h8M8 13h6m-7 8h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>

        </div>

    </div>

    <!-- Dashboard Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Patients -->
        <div class="bg-white rounded-2xl shadow p-6 hover:shadow-xl transition">

            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-700">Patients</h2>

                <div class="bg-blue-100 text-blue-700 p-3 rounded-xl">
                    👨‍⚕️
                </div>
            </div>

            <p class="text-gray-500 mb-4">
                Manage all registered patients.
            </p>

            <a href="{{ route('patients.index') }}"
               class="text-blue-600 font-semibold hover:underline">
                Open Module →
            </a>

        </div>

        <!-- Doctors -->
        <div class="bg-white rounded-2xl shadow p-6 hover:shadow-xl transition">

            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-700">Doctors</h2>

                <div class="bg-green-100 text-green-700 p-3 rounded-xl">
                    🩺
                </div>
            </div>

            <p class="text-gray-500 mb-4">
                View and manage doctors.
            </p>

            <a href="{{ route('doctors.index') }}"
               class="text-green-600 font-semibold hover:underline">
                Open Module →
            </a>

        </div>

        <!-- Appointments -->
        <div class="bg-white rounded-2xl shadow p-6 hover:shadow-xl transition">

            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-700">Appointments</h2>

                <div class="bg-yellow-100 text-yellow-700 p-3 rounded-xl">
                    📅
                </div>
            </div>

            <p class="text-gray-500 mb-4">
                Schedule and monitor appointments.
            </p>

             <a href="{{ route('appointments.index') }}"
               class="text-yellow-600 font-semibold hover:underline">
                Open Module →
            </a>

        </div>

        <!-- Reports -->
        <div class="bg-white rounded-2xl shadow p-6 hover:shadow-xl transition">

            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-700">Reports</h2>

                <div class="bg-red-100 text-red-700 p-3 rounded-xl">
                    📊
                </div>
            </div>

            <p class="text-gray-500 mb-4">
                Generate hospital analytics and reports.
            </p>

            <a href="#"
               class="text-red-600 font-semibold hover:underline">
                Open Module →
            </a>

        </div>
        <div class="bg-white rounded-2xl shadow p-6 hover:shadow-xl transition">

            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-700">Payments</h2>

                <div class="bg-red-100 text-red-700 p-3 rounded-xl">
                    💳
                </div>
            </div>

            <p class="text-gray-500 mb-4">
                 View Payments Here.
            </p>

            <a href="#"
               class="text-red-600 font-semibold hover:underline">
                Open Module →
            </a>

        </div>

    </div>

</div>

@endsection