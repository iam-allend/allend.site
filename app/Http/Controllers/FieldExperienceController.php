<?php

namespace App\Http\Controllers;

use App\Models\FieldExperience;
use Illuminate\Http\Request;
use Exception;

class FieldExperienceController extends Controller
{
    public function index()
    {
        try {
            $experiences = FieldExperience::withCount('portofolios')->get();

            return view('backend.pages.field_experience.index', compact('experiences'))
                ->with('title', 'Field Experience');
        } catch (Exception $e) {
            notify()->error("Gagal memuat data: " . $e->getMessage(), 'Load Error');
            return redirect()->back();
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'years' => 'nullable|numeric',
            ]);

            $experience = FieldExperience::create($request->only(['title', 'description', 'years']));

            notify()->success("Experience '{$experience->title}' berhasil ditambahkan!", 'Add Success');
        } catch (Exception $e) {
            notify()->error("Gagal menambahkan Experience: " . $e->getMessage(), 'Add Failed');
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'years' => 'nullable|numeric',
            ]);

            $experience = FieldExperience::findOrFail($id);
            $experience->update($request->only(['title', 'description', 'years']));

            notify()->success("Experience '{$experience->title}' berhasil diperbarui!", 'Update Success');
        } catch (Exception $e) {
            notify()->error("Gagal memperbarui Experience: " . $e->getMessage(), 'Update Failed');
        }

        return redirect()->back();
    }

    public function destroy($id)
    {
        try {
            $experience = FieldExperience::withCount('portofolios')->findOrFail($id);
            $title = $experience->title;

            // Cek apakah masih ada portofolio terkait
            if ($experience->portofolios_count > 0) {
                notify()->error(
                    "Tidak bisa menghapus Experience '{$title}' karena masih terhubung dengan {$experience->portofolios_count} project!",
                    'Delete Failed'
                );
                return redirect()->back();
            }

            // Jika aman, hapus
            $experience->delete();
            notify()->success("Experience '{$title}' berhasil dihapus!", 'Delete Success');

        } catch (\Exception $e) {
            notify()->error("Gagal menghapus Experience: " . $e->getMessage(), 'Delete Failed');
        }

        return redirect()->back();
    }

}
