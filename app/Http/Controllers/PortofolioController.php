<?php

namespace App\Http\Controllers;

use App\Models\Portofolio;
use App\Models\FieldExperience;
use App\Models\Tech;
use App\Models\PortofolioImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Exception;

class PortofolioController extends Controller
{
    public function index()
    {
        try {
            $portofolios = Portofolio::with(['fieldExperience', 'images', 'techs'])->latest()->get();
            $fieldExperiences = FieldExperience::all();
            $techs = Tech::all();

            return view('backend.pages.portofolio.index', compact('portofolios', 'fieldExperiences', 'techs'))
                ->with('title', 'Portofolio');
        } catch (Exception $e) {
            notify()->error("Gagal memuat data: " . $e->getMessage(), 'Load Error');
            return back();
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'role' => 'nullable|string|max:255',
                'id_fieldExperience' => 'required|integer',
                'start' => 'nullable|date',
                'end' => 'nullable|date|after_or_equal:start',
                'status' => 'required|string',
                'url_project' => 'nullable|url',
                'url_github' => 'nullable|url',
                'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $portofolio = Portofolio::create($request->only([
                'title', 'description', 'role', 'id_fieldExperience',
                'start', 'end', 'status', 'url_project', 'url_github'
            ]));

            // upload images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $img) {
                    $path = $img->store('public/img/portofolio');
                    $portofolio->images()->create(['url_path' => str_replace('public/', '', $path)]);
                }
            }

            // sync techs
            if ($request->techs) {
                $portofolio->techs()->sync($request->techs);
            }

            notify()->success("Portofolio '{$portofolio->title}' berhasil ditambahkan!", 'Add Success');
        } catch (Exception $e) {
            notify()->error("Gagal menambahkan portofolio: " . $e->getMessage(), 'Add Failed');
        }

        return back();
    }

    public function update(Request $request, $id)
    {
        try {
            $portofolio = Portofolio::findOrFail($id);

            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'role' => 'nullable|string|max:255',
                'id_fieldExperience' => 'required|integer',
                'start' => 'nullable|date',
                'end' => 'nullable|date|after_or_equal:start',
                'status' => 'required|string',
                'url_project' => 'nullable|url',
                'url_github' => 'nullable|url',
                'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $portofolio->update($request->only([
                'title', 'description', 'role', 'id_fieldExperience',
                'start', 'end', 'status', 'url_project', 'url_github'
            ]));

            // upload images baru
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $img) {
                    $path = $img->store('public/img/portofolio');
                    $portofolio->images()->create(['url_path' => str_replace('public/', '', $path)]);
                }
            }

            // update techs
            if ($request->techs) {
                $portofolio->techs()->sync($request->techs);
            }

            notify()->success("Portofolio '{$portofolio->title}' berhasil diperbarui!", 'Update Success');
        } catch (Exception $e) {
            notify()->error("Gagal memperbarui portofolio: " . $e->getMessage(), 'Update Failed');
        }

        return back();
    }

    public function destroy($id)
    {
        try {
            $portofolio = Portofolio::findOrFail($id);

            // simpan dulu title untuk notifikasi
            $title = $portofolio->title;

            // hapus gambar
            foreach ($portofolio->images as $image) {
                Storage::delete('public/' . $image->url_path);
                $image->delete();
            }

            $portofolio->delete();

            notify()->success("Portofolio '{$title}' berhasil dihapus!", 'Delete Success');
        } catch (Exception $e) {
            notify()->error("Gagal menghapus portofolio: " . $e->getMessage(), 'Delete Failed');
        }

        return back();
    }

    public function deleteImage($id)
    {
        try {
            $image = PortofolioImage::findOrFail($id);

            // hapus file dari storage
            Storage::delete('public/' . $image->url_path);

            // simpan info
            $title = $image->portofolio->title ?? 'Unknown';

            // hapus record
            $image->delete();

            notify()->success("Gambar dari portofolio '{$title}' berhasil dihapus!", 'Image Deleted');
        } catch (Exception $e) {
            notify()->error("Gagal menghapus gambar: " . $e->getMessage(), 'Delete Failed');
        }

        return back();
    }
}
