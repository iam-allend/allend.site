<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Exception;

class CvController extends Controller
{
    public function index()
    {
        try {
            $cvs = Cv::latest()->get();
            return view('backend.pages.cv.index', compact('cvs'))
                ->with('title', 'CV');
        } catch (Exception $e) {
            notify()->error("Gagal memuat data: " . $e->getMessage(), 'Load Error');
            return back();
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'cv_file' => 'required|mimes:pdf,doc,docx|max:5120',
            ]);

            $path = $request->file('cv_file')->store('private/cv');

            Cv::create([
                'url_path' => $path,
            ]);

            notify()->success("CV berhasil diupload!", 'Add Success');
        } catch (Exception $e) {
            notify()->error("Gagal menambahkan CV: " . $e->getMessage(), 'Add Failed');
        }

        return back();
    }

    public function update(Request $request, $id)
    {
        try {
            $cv = Cv::findOrFail($id);

            $request->validate([
                'cv_file' => 'required|mimes:pdf,doc,docx|max:5120',
            ]);

            // hapus file lama
            if (Storage::exists($cv->url_path)) {
                Storage::delete($cv->url_path);
            }

            // upload file baru
            $path = $request->file('cv_file')->store('private/cv');

            $cv->update([
                'url_path' => $path,
            ]);

            notify()->success("CV berhasil diperbarui!", 'Update Success');
        } catch (Exception $e) {
            notify()->error("Gagal memperbarui CV: " . $e->getMessage(), 'Update Failed');
        }

        return back();
    }


    public function destroy($id)
    {
        try {
            $cv = Cv::findOrFail($id);

            if ($cv->is_active) {
                notify()->error("CV aktif tidak bisa dihapus!", 'Delete Blocked');
                return back();
            }

            if (Cv::count() <= 1) {
                notify()->error("Minimal harus ada 1 CV tersimpan!", 'Delete Blocked');
                return back();
            }

            Storage::delete($cv->url_path);
            $cv->delete();

            notify()->success("CV berhasil dihapus!", 'Delete Success');
        } catch (Exception $e) {
            notify()->error("Gagal menghapus CV: " . $e->getMessage(), 'Delete Failed');
        }

        return back();
    }


    public function download($id)
    {
        try {
            $cv = Cv::findOrFail($id);

            if (!Storage::exists($cv->url_path)) {
                notify()->error("File CV tidak ditemukan.", 'Download Failed');
                return back();
            }

            return Storage::download($cv->url_path, 'CV-Anur Mustakim' . '.' . pathinfo($cv->url_path, PATHINFO_EXTENSION));
        } catch (Exception $e) {
            notify()->error("Gagal mendownload CV: " . $e->getMessage(), 'Download Failed');
            return back();
        }
    }

    public function preview($id)
    {
        try {
            $cv = Cv::findOrFail($id);

            if (!Storage::exists($cv->url_path)) {
                abort(404, "CV not found");
            }

            $mime = Storage::mimeType($cv->url_path);

            // hanya allow pdf untuk preview
            if ($mime !== 'application/pdf') {
                abort(403, "Preview hanya tersedia untuk file PDF");
            }

            return response()->file(storage_path('app/' . $cv->url_path));
        } catch (Exception $e) {
            abort(500, "Gagal preview CV: " . $e->getMessage());
        }
    }

    public function activate($id)
    {
        try {
            $cv = Cv::findOrFail($id);

            // set semua CV jadi non aktif
            Cv::where('is_active', true)->update(['is_active' => false]);

            // aktifkan CV ini
            $cv->update(['is_active' => true]);

            notify()->success("CV berhasil diaktifkan!", 'Activate Success');
        } catch (Exception $e) {
            notify()->error("Gagal mengaktifkan CV: " . $e->getMessage(), 'Activate Failed');
        }

        return back();
    }


}
