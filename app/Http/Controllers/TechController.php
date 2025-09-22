<?php

namespace App\Http\Controllers;

use App\Models\Tech;
use App\Models\SkillType;
use Illuminate\Http\Request;
use Exception;

class TechController extends Controller
{
    public function index()
    {
        try {
            $techs = Tech::with('skillType')->get();
            $skillTypes = SkillType::all();

            return view('backend.pages.tech.index', compact('techs', 'skillTypes'))
                ->with('title', 'Tech');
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
                'id_skillType' => 'required|integer|exists:skill_type,id_skillType',
            ]);

            $tech = Tech::create($request->only('name', 'id_skillType'));

            notify()->success("Tech '{$tech->name}' berhasil ditambahkan!", 'Add Success');
        } catch (Exception $e) {
            notify()->error("Gagal menambahkan tech: " . $e->getMessage(), 'Add Failed');
        }

        return back();
    }

    public function update(Request $request, $id)
    {
        try {
            $tech = Tech::findOrFail($id);

            $request->validate([
                'name' => 'required|string|max:255',
                'id_skillType' => 'required|integer|exists:skill_type,id_skillType',
            ]);

            $tech->update($request->only('name', 'id_skillType'));

            notify()->success("Tech '{$tech->name}' berhasil diperbarui!", 'Update Success');
        } catch (Exception $e) {
            notify()->error("Gagal memperbarui tech: " . $e->getMessage(), 'Update Failed');
        }

        return back();
    }

    public function destroy($id)
    {
        try {
            $tech = Tech::withCount('portofolios')->findOrFail($id);

            if ($tech->portofolios_count > 0) {
                notify()->error("Tech '{$tech->name}' tidak bisa dihapus karena masih digunakan di {$tech->portofolios_count} portofolio.", 'Delete Blocked');
                return back();
            }

            $tech->delete();
            notify()->success("Tech '{$tech->name}' berhasil dihapus!", 'Delete Success');

        } catch (Exception $e) {
            notify()->error("Gagal menghapus tech: " . $e->getMessage(), 'Delete Failed');
        }

        return back();
    }

}
