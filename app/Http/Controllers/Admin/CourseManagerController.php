<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseCareerPath;
use App\Models\CourseFaq;
use App\Models\CourseSetting;
use App\Models\CurriculumYear;
use App\Models\FeeStructure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseManagerController extends Controller
{
    public function index()
    {
        $courseSetting = CourseSetting::current();
        $curriculums = CurriculumYear::orderBy('year_number')->orderBy('order')->get();
        $fees = FeeStructure::orderBy('order')->get();
        $careers = CourseCareerPath::orderBy('order')->get();
        $faqs = CourseFaq::orderBy('order')->get();

        return view('admin.course', compact('courseSetting', 'curriculums', 'fees', 'careers', 'faqs'));
    }

    public function updateOverview(Request $request)
    {
        $setting = CourseSetting::current();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'badge_text' => 'nullable|string|max:255',
            'subheading' => 'nullable|string',
            'duration' => 'required|string|max:100',
            'intake_seats' => 'required|string|max:100',
            'affiliation' => 'required|string|max:255',
            'approvals' => 'required|string|max:255',
            'overview_title' => 'nullable|string|max:255',
            'overview_p1' => 'nullable|string',
            'overview_p2' => 'nullable|string',
            'inc_eligibility_p1' => 'nullable|string',
            'inc_eligibility_p2' => 'nullable|string',
            'inc_eligibility_p3' => 'nullable|string',
            'inc_eligibility_p4' => 'nullable|string',
            'inc_eligibility_p5' => 'nullable|string',
            'inc_regulatory_note' => 'nullable|string',
            'brochure' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        if ($request->hasFile('brochure')) {
            if ($setting->brochure_url && str_starts_with($setting->brochure_url, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $setting->brochure_url);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('brochure')->store('brochures', 'public');
            $validated['brochure_url'] = '/storage/' . $path;
        }

        $setting->update($validated);

        return redirect()->route('admin.course', ['tab' => 'overview'])->with('success', 'Course details and INC criteria updated successfully!');
    }

    // --- Curriculum CRUD ---

    public function storeCurriculum(Request $request)
    {
        $validated = $request->validate([
            'year_number' => 'required|integer|min:1|max:10',
            'year_title' => 'required|string|max:100',
            'badge' => 'nullable|string|max:100',
            'subjects' => 'required|string',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        CurriculumYear::create($validated);

        return redirect()->route('admin.course', ['tab' => 'curriculum'])->with('success', 'Curriculum year added successfully!');
    }

    public function updateCurriculum(Request $request, CurriculumYear $curriculum)
    {
        $validated = $request->validate([
            'year_number' => 'required|integer|min:1|max:10',
            'year_title' => 'required|string|max:100',
            'badge' => 'nullable|string|max:100',
            'subjects' => 'required|string',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        $curriculum->update($validated);

        return redirect()->route('admin.course', ['tab' => 'curriculum'])->with('success', 'Curriculum year updated successfully!');
    }

    public function destroyCurriculum(CurriculumYear $curriculum)
    {
        $curriculum->delete();
        return redirect()->route('admin.course', ['tab' => 'curriculum'])->with('success', 'Curriculum year deleted successfully!');
    }

    public function toggleCurriculum(CurriculumYear $curriculum)
    {
        $curriculum->update(['is_active' => !$curriculum->is_active]);
        return redirect()->route('admin.course', ['tab' => 'curriculum'])->with('success', 'Curriculum year status toggled!');
    }

    // --- Fee Structure CRUD ---

    public function storeFee(Request $request)
    {
        $validated = $request->validate([
            'component_name' => 'required|string|max:255',
            'year_1' => 'required|string|max:50',
            'year_2' => 'required|string|max:50',
            'year_3' => 'required|string|max:50',
            'year_4' => 'required|string|max:50',
            'notes' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        FeeStructure::create($validated);

        return redirect()->route('admin.course', ['tab' => 'fees'])->with('success', 'Fee component added successfully!');
    }

    public function updateFee(Request $request, FeeStructure $fee)
    {
        $validated = $request->validate([
            'component_name' => 'required|string|max:255',
            'year_1' => 'required|string|max:50',
            'year_2' => 'required|string|max:50',
            'year_3' => 'required|string|max:50',
            'year_4' => 'required|string|max:50',
            'notes' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        $fee->update($validated);

        return redirect()->route('admin.course', ['tab' => 'fees'])->with('success', 'Fee component updated successfully!');
    }

    public function destroyFee(FeeStructure $fee)
    {
        $fee->delete();
        return redirect()->route('admin.course', ['tab' => 'fees'])->with('success', 'Fee component deleted successfully!');
    }

    public function toggleFee(FeeStructure $fee)
    {
        $fee->update(['is_active' => !$fee->is_active]);
        return redirect()->route('admin.course', ['tab' => 'fees'])->with('success', 'Fee component status toggled!');
    }

    // --- Career & Scope CRUD ---

    public function storeCareer(Request $request)
    {
        $validated = $request->validate([
            'badge_number' => 'required|string|max:20',
            'title' => 'required|string|max:255',
            'points' => 'required|string',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        CourseCareerPath::create($validated);

        return redirect()->route('admin.course', ['tab' => 'career'])->with('success', 'Career opportunity pathway added successfully!');
    }

    public function updateCareer(Request $request, CourseCareerPath $career)
    {
        $validated = $request->validate([
            'badge_number' => 'required|string|max:20',
            'title' => 'required|string|max:255',
            'points' => 'required|string',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        $career->update($validated);

        return redirect()->route('admin.course', ['tab' => 'career'])->with('success', 'Career opportunity pathway updated successfully!');
    }

    public function destroyCareer(CourseCareerPath $career)
    {
        $career->delete();
        return redirect()->route('admin.course', ['tab' => 'career'])->with('success', 'Career pathway deleted successfully!');
    }

    public function toggleCareer(CourseCareerPath $career)
    {
        $career->update(['is_active' => !$career->is_active]);
        return redirect()->route('admin.course', ['tab' => 'career'])->with('success', 'Career pathway status toggled!');
    }

    // --- FAQ CRUD ---

    public function storeFaq(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        CourseFaq::create($validated);

        return redirect()->route('admin.course', ['tab' => 'faqs'])->with('success', 'Course FAQ added successfully!');
    }

    public function updateFaq(Request $request, CourseFaq $faq)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        $faq->update($validated);

        return redirect()->route('admin.course', ['tab' => 'faqs'])->with('success', 'Course FAQ updated successfully!');
    }

    public function destroyFaq(CourseFaq $faq)
    {
        $faq->delete();
        return redirect()->route('admin.course', ['tab' => 'faqs'])->with('success', 'Course FAQ deleted successfully!');
    }

    public function toggleFaq(CourseFaq $faq)
    {
        $faq->update(['is_active' => !$faq->is_active]);
        return redirect()->route('admin.course', ['tab' => 'faqs'])->with('success', 'Course FAQ status toggled!');
    }
}
