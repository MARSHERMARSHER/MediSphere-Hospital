<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class PatientController extends Controller
{
    /**
     * 📋 Display all patients
     */
    public function index()
    {
        $patients = Patient::latest()->get();

        return view('patients.index', compact('patients'));
    }

    /**
     * ➕ Show create form
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * 💾 Store new patient
     */
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'gender'    => 'required|string',
            'age'       => 'required|integer|min:0',
            'phone'     => 'nullable|string|max:20',
        ]);

        Patient::create([
            'full_name' => $request->full_name,
            'gender'    => $request->gender,
            'age'       => $request->age,
            'phone'     => $request->phone,
        ]);

        return redirect()->route('patients.index')
                         ->with('success', 'Patient created successfully.');
    }

    /**
     * 👤 Show single patient
     */
    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    /**
     * ✏️ Show edit form
     */
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    /**
     * 🔄 Update patient
     */
    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'gender'    => 'required|string',
            'age'       => 'required|integer|min:0',
            'phone'     => 'nullable|string|max:20',
        ]);

        $patient->update([
            'full_name' => $request->full_name,
            'gender'    => $request->gender,
            'age'       => $request->age,
            'phone'     => $request->phone,
        ]);

        return redirect()->route('patients.index')
                         ->with('success', 'Patient updated successfully.');
    }

    /**
     * 🗑️ Delete patient
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('patients.index')
                         ->with('success', 'Patient deleted successfully.');
    }
}