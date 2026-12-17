<?php

namespace App\Http\Controllers;

use App\Models\ActivityCategory;
use App\Models\UserCategoryPreference;
use App\Models\UserProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $user = Auth::user()->load(['profile', 'categoryPreferences']);

        // Ambil kategori yang sesuai dengan segmen user + kategori ALL
        $categories = ActivityCategory::where('is_active', true)
            ->whereIn('applicable_to', ['ALL', $user->user_type])
            ->orderBy('activity_domain')
            ->orderBy('category_id')
            ->get()
            ->groupBy('activity_domain');

        // Mapping preferensi existing berdasarkan category_id
        $preferences = $user->categoryPreferences->keyBy('category_id');
        $isOnboarding = !$user->profile;

        return view('profile.setup', compact('user', 'categories', 'preferences', 'isOnboarding'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'timezone' => ['required', 'string', 'max:60'],
            'institution_or_company' => ['nullable', 'string', 'max:160'],
            'occupation_or_program' => ['nullable', 'string', 'max:160'],
            'education_level' => ['required', 'in:SMA_SMK,D3,D4_S1,S2,S3,NOT_APPLICABLE'],
            'faculty_or_department' => ['nullable', 'string', 'max:120'],
            'study_or_work_year' => ['nullable', 'integer', 'min:1', 'max:50'],
            'preferred_work_start' => ['nullable', 'date_format:H:i'],
            'preferred_work_end' => ['nullable', 'date_format:H:i'],
            'daily_productive_target_minutes' => ['required', 'integer', 'min:30', 'max:960'],
            'daily_rest_target_minutes' => ['required', 'integer', 'min:15', 'max:720'],
            'profile_notes' => ['nullable', 'string', 'max:1000'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:activity_categories,category_id'],
            'custom_labels' => ['nullable', 'array'],
            'custom_labels.*' => ['nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($user, $validated) {
            // 1. Update data dasar user
            $user->update([
                'full_name' => $validated['full_name'],
                'timezone' => $validated['timezone'],
            ]);

            // 2. Simpan atau perbarui user_profiles
            UserProfile::updateOrCreate(
                ['user_id' => $user->user_id],
                [
                    'institution_or_company' => $validated['institution_or_company'] ?? null,
                    'occupation_or_program' => $validated['occupation_or_program'] ?? null,
                    'education_level' => $user->isProfessional() ? 'NOT_APPLICABLE' : $validated['education_level'],
                    'faculty_or_department' => $validated['faculty_or_department'] ?? null,
                    'study_or_work_year' => $validated['study_or_work_year'] ?? null,
                    'preferred_work_start' => !empty($validated['preferred_work_start']) ? $validated['preferred_work_start'] . ':00' : null,
                    'preferred_work_end' => !empty($validated['preferred_work_end']) ? $validated['preferred_work_end'] . ':00' : null,
                    'daily_productive_target_minutes' => $validated['daily_productive_target_minutes'],
                    'daily_rest_target_minutes' => $validated['daily_rest_target_minutes'],
                    'profile_notes' => $validated['profile_notes'] ?? null,
                ]
            );

            // 3. Sinkronisasi user_category_preferences
            $selectedIds = array_map('intval', $validated['categories'] ?? []);
            $customLabels = $validated['custom_labels'] ?? [];

            $applicableCategoryIds = ActivityCategory::where('is_active', true)
                ->whereIn('applicable_to', ['ALL', $user->user_type])
                ->pluck('category_id');

            foreach ($applicableCategoryIds as $catId) {
                $isEnabled = in_array($catId, $selectedIds, true);
                $label = isset($customLabels[$catId]) && trim($customLabels[$catId]) !== ''
                    ? trim($customLabels[$catId])
                    : null;

                if ($isEnabled) {
                    UserCategoryPreference::updateOrCreate(
                        ['user_id' => $user->user_id, 'category_id' => $catId],
                        ['custom_label' => $label, 'is_enabled' => true]
                    );
                } else {
                    UserCategoryPreference::where('user_id', $user->user_id)
                        ->where('category_id', $catId)
                        ->update(['is_enabled' => false]);
                }
            }
        });

        return redirect()
            ->route('dashboard')
            ->with('success', 'Profil dan preferensi kategori berhasil disimpan!');
    }
}