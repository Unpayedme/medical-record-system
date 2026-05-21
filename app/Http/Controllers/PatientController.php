<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $patient_id = $request->input('patient_id');

        $query = Patient::query();

        if ($q) {
            $query->where('full_name', 'like', "%{$q}%");
        }

        if ($patient_id) {
            $query->where('patient_id', 'like', "%{$patient_id}%");
        }

        $patients = $query->orderBy('full_name')->paginate(15)->withQueryString();

        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0|max:150',
            'sex' => 'nullable|in:Male,Female,Other',
            'address' => 'nullable|string|max:500',
            'contact_number' => 'nullable|string|max:50',
            'blood_type' => 'nullable|string|max:10',
            'allergies' => 'nullable|string',
        ]);

        $data['patient_id'] = 'P'.time();

        $patient = Patient::create($data);

        return redirect()->route('patients.show', $patient)->with('success', 'Patient created');
    }

    public function show(Patient $patient)
    {
        $medicalRecords = $patient->medicalRecords()->orderByDesc('visit_date')->get();
        return view('patients.show', compact('patient', 'medicalRecords'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0|max:150',
            'sex' => 'nullable|in:Male,Female,Other',
            'address' => 'nullable|string|max:500',
            'contact_number' => 'nullable|string|max:50',
            'blood_type' => 'nullable|string|max:10',
            'allergies' => 'nullable|string',
        ]);

        $patient->update($data);

        return redirect()->route('patients.show', $patient)->with('success', 'Patient updated');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient deleted');
    }
}
