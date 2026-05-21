<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\MedicalRecord;

class MedicalRecordController extends Controller
{
    public function create(Patient $patient)
    {
        return view('medical_records.create', compact('patient'));
    }

    public function store(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'visit_date' => 'required|date',
            'diagnosis' => 'nullable|string|max:255',
            'treatment' => 'nullable|string',
            'prescription' => 'nullable|string',
            'doctor_notes' => 'nullable|string',
        ]);

        $data['patient_id'] = $patient->id;

        MedicalRecord::create($data);

        return redirect()->route('patients.show', $patient)->with('success', 'Medical record added');
    }

    public function edit(Patient $patient, MedicalRecord $medical_record)
    {
        return view('medical_records.edit', compact('patient','medical_record'));
    }

    public function update(Request $request, Patient $patient, MedicalRecord $medical_record)
    {
        $data = $request->validate([
            'visit_date' => 'required|date',
            'diagnosis' => 'nullable|string|max:255',
            'treatment' => 'nullable|string',
            'prescription' => 'nullable|string',
            'doctor_notes' => 'nullable|string',
        ]);

        $medical_record->update($data);

        return redirect()->route('patients.show', $patient)->with('success', 'Medical record updated');
    }

    public function destroy(Patient $patient, MedicalRecord $medical_record)
    {
        $medical_record->delete();
        return redirect()->route('patients.show', $patient)->with('success', 'Medical record deleted');
    }
}
