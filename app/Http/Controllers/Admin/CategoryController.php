<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display all medical categories with management actions and counts.
     */
    public function index(Request $request): View
    {
        $query = Category::withCount(['doctors', 'approvedDoctors', 'appointments']);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $categories = $query->orderBy('name')->get();

        $totalCategories = Category::count();
        $activeCategories = Category::where('is_active', true)->count();
        $totalAssignedDoctors = Doctor::whereNotNull('category_id')->count();
        $totalCategoryAppointments = Appointment::whereNotNull('category_id')->count();

        return view('admin.categories.index', compact(
            'categories',
            'totalCategories',
            'activeCategories',
            'totalAssignedDoctors',
            'totalCategoryAppointments'
        ));
    }

    /**
     * Show the form for creating a new medical category.
     */
    public function create(): View
    {
        $iconOptions = self::iconOptions();

        return view('admin.categories.create', compact('iconOptions'));
    }

    /**
     * Store a newly created medical category.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:categories,name'],
            'department' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $description = isset($validated['description']) && trim($validated['description']) !== ''
            ? trim($validated['description'])
            : null;

        $category = Category::create([
            'name' => trim($validated['name']),
            'slug' => Category::generateUniqueSlug($validated['name']),
            'department' => trim($validated['department']),
            'description' => $description,
            'icon' => !empty($validated['icon']) ? trim($validated['icon']) : 'bi-heart-pulse',
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record(
            'Category Created',
            "Admin created medical category: {$category->name} ({$category->department})"
        );

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Medical category '{$category->name}' added successfully.");
    }

    /**
     * Display a specific category with its doctors and recent appointments.
     */
    public function show(int $id): View
    {
        $category = Category::with([
            'doctors.user',
            'appointments' => fn ($query) => $query->with(['patient', 'doctor.user'])->latest('appointment_date')->take(10),
        ])
            ->withCount(['doctors', 'approvedDoctors', 'appointments'])
            ->findOrFail($id);

        return view('admin.categories.show', compact('category'));
    }

    /**
     * Show the form for editing an existing medical category.
     */
    public function edit(int $id): View
    {
        $category = Category::findOrFail($id);
        $iconOptions = self::iconOptions();

        return view('admin.categories.edit', compact('category', 'iconOptions'));
    }

    /**
     * Update a medical category and synchronize linked doctors.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('categories', 'name')->ignore($category->id)],
            'department' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::beginTransaction();
        try {
            $newName = trim($validated['name']);
            $newDepartment = trim($validated['department']);
            $description = isset($validated['description']) && trim($validated['description']) !== ''
                ? trim($validated['description'])
                : null;

            $category->update([
                'name' => $newName,
                'slug' => Category::generateUniqueSlug($newName, $category->id),
                'department' => $newDepartment,
                'description' => $description,
                'icon' => !empty($validated['icon']) ? trim($validated['icon']) : 'bi-heart-pulse',
                'is_active' => $request->boolean('is_active'),
            ]);

            $category->doctors()->update([
                'specialization' => $category->name,
                'department' => $category->department,
            ]);

            ActivityLog::record(
                'Category Updated',
                "Admin updated medical category: {$category->name} ({$category->department})"
            );

            DB::commit();

            return redirect()
                ->route('admin.categories.show', $category->id)
                ->with('success', "Category '{$category->name}' updated and linked doctors synchronized.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Error updating category: ' . $e->getMessage());
        }
    }

    /**
     * Toggle active/inactive visibility for a medical category.
     */
    public function toggleStatus(int $id): RedirectResponse
    {
        $category = Category::findOrFail($id);
        $newStatus = !$category->is_active;

        $category->update(['is_active' => $newStatus]);

        $statusLabel = $newStatus ? 'active' : 'inactive';
        ActivityLog::record(
            'Category Status Changed',
            "Admin set medical category '{$category->name}' to {$statusLabel}."
        );

        return back()->with('success', "Category '{$category->name}' is now {$statusLabel}.");
    }

    /**
     * Delete an unused medical category.
     */
    public function destroy(int $id): RedirectResponse
    {
        $category = Category::findOrFail($id);

        if ($category->doctors()->exists()) {
            return back()->with(
                'error',
                "Cannot delete '{$category->name}' because doctors are currently assigned to it. Reassign those doctors or deactivate the category instead."
            );
        }

        $name = $category->name;
        $category->delete();

        ActivityLog::record('Category Deleted', "Admin deleted medical category: {$name}");

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Medical category '{$name}' deleted successfully.");
    }

    /**
     * Curated clinical Bootstrap Icons for category creation and editing.
     *
     * @return array<string, string>
     */
    public static function iconOptions(): array
    {
        return [
            'bi-heart-pulse' => 'Heart & Cardiology',
            'bi-activity' => 'Neurology & Vitals',
            'bi-emoji-smile' => 'Pediatrics & Child Care',
            'bi-bandaid' => 'Dermatology & Skin Care',
            'bi-universal-access' => 'Orthopedics & Mobility',
            'bi-gender-female' => 'Gynecology & Maternity',
            'bi-eye' => 'Ophthalmology & Vision',
            'bi-ear' => 'ENT (Ear, Nose & Throat)',
            'bi-peace' => 'Psychiatry & Mental Health',
            'bi-hospital' => 'General & Internal Medicine',
            'bi-lungs' => 'Pulmonology & Respiratory',
            'bi-capsule' => 'Pharmacology & Therapy',
            'bi-clipboard2-pulse' => 'Diagnostics & Pathology',
            'bi-shield-plus' => 'Preventive & Emergency Care',
        ];
    }
}
