<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $doctor = $user->doctor;
        $categories = Category::where('is_active', true)
            ->when($doctor->category_id, fn ($q) => $q->orWhere('id', $doctor->category_id))
            ->orderBy('name')
            ->get();

        return view('doctor.profile.index', compact('user', 'doctor', 'categories'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $doctor = $user->doctor;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['required', 'string', 'max:20'],
            'qualification' => ['required', 'string', 'max:255'],
            'category_id' => ['required_without:specialization', 'nullable', 'exists:categories,id'],
            'specialization' => ['required_without:category_id', 'nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'years_of_experience' => ['required', 'integer', 'min:0', 'max:70'],
        ]);

        $category = !empty($validated['category_id'])
            ? Category::findOrFail($validated['category_id'])
            : null;
        $specialization = $category ? $category->name : ($validated['specialization'] ?? $doctor->specialization);
        $department = !empty($validated['department'])
            ? $validated['department']
            : ($category ? $category->department : $doctor->department);

        DB::beginTransaction();
        try {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
            ]);

            $doctor->update([
                'category_id' => $category ? $category->id : $doctor->category_id,
                'qualification' => $validated['qualification'],
                'specialization' => $specialization,
                'department' => $department,
                'years_of_experience' => $validated['years_of_experience'],
            ]);

            ActivityLog::record('Profile Updated', "Dr. {$user->name} updated profile details.");

            DB::commit();

            return back()->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error updating profile: ' . $e->getMessage());
        }
    }

    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLog::record('Password Changed', "Dr. " . Auth::user()->name . " changed password.");

        return back()->with('success', 'Password updated successfully.');
    }
}
