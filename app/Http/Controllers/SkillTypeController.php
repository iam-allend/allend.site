<?php

namespace App\Http\Controllers;

use App\Models\SkillType;
use Illuminate\Http\Request;
use Exception;

class SkillTypeController extends Controller
{
    public function index()
    {
        try {
            $skillTypes = SkillType::withCount('techs')->get();
            return view('backend.pages.skill_type.index', compact('skillTypes'))
                ->with('title', 'Skill Types');
        } catch (Exception $e) {
            notify()->error("Gagal memuat data: " . $e->getMessage(), 'Load Error');
            return back();
        }
    }


    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
            ]);

            $skillType = SkillType::create($request->only('name', 'description'));

            notify()->success("Skill Type '{$skillType->name}' berhasil ditambahkan!", 'Add Success');
        } catch (Exception $e) {
            notify()->error("Gagal menambahkan skill type: " . $e->getMessage(), 'Add Failed');
        }

        return back();
    }

    public function update(Request $request, $id)
    {
        try {
            $skillType = SkillType::findOrFail($id);

            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
            ]);

            $skillType->update($request->only('name', 'description'));

            notify()->success("Skill Type '{$skillType->name}' berhasil diperbarui!", 'Update Success');
        } catch (Exception $e) {
            notify()->error("Gagal memperbarui skill type: " . $e->getMessage(), 'Update Failed');
        }

        return back();
    }

    public function destroy($id)
    {
        try {
            $skillType = SkillType::withCount('techs')->findOrFail($id);
            $name = $skillType->name;

            // Cek apakah masih ada Tech terkait
            if ($skillType->techs_count > 0) {
                notify()->error("Skill Type '{$name}' tidak bisa dihapus karena masih digunakan oleh {$skillType->techs_count} Tech.", 'Delete Blocked');
                return back();
            }

            $skillType->delete();

            notify()->success("Skill Type '{$name}' berhasil dihapus!", 'Delete Success');
        } catch (Exception $e) {
            notify()->error("Gagal menghapus skill type: " . $e->getMessage(), 'Delete Failed');
        }

        return back();
    }

}
