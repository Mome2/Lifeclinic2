<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of patients with search and filters
     */
    public function index(Request $request)
    {
        $query = Patient::with(['lastVisit', 'createdBy'])
            ->active();

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Gender filter
        if ($request->filled('gender')) {
            $query->gender($request->gender);
        }

        // Status filter (new vs returning)
        if ($request->filled('status')) {
            if ($request->status === 'new') {
                $query->doesntHave('visits');
            } elseif ($request->status === 'returning') {
                $query->has('visits');
            }
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $patients = $query->paginate(15)->withQueryString();

        return view('patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a new patient
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Store a newly created patient
     */
    public function store(StorePatientRequest $request)
    {
        $patient = Patient::create($request->validated());

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', __('patients.patient_created_successfully'));
    }

    /**
     * Display the specified patient
     */
    public function show(Patient $patient)
    {
        $patient->load(['visits' => function ($query) {
            $query->with('doctor')->latest('visit_date');
        }]);

        return view('patients.show', compact('patient'));
    }

    /**
     * Show the form for editing the specified patient
     */
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    /**
     * Update the specified patient
     */
    public function update(UpdatePatientRequest $request, Patient $patient)
    {
        $patient->update($request->validated());

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', __('patients.patient_updated_successfully'));
    }

    /**
     * Remove the specified patient (soft delete)
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('success', __('patients.patient_deleted_successfully'));
    }

    /**
     * Toggle patient active status
     */
    public function toggleStatus(Patient $patient)
    {
        $patient->is_active
            ? $patient->deactivate()
            : $patient->activate();

        return back()->with('success', __('patients.status_updated_successfully'));
    }
}
