<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\FieldExperience;
use App\Models\Portofolio;


class Home extends Controller {


    public function index(): View 
    {
        return view('pages.home', [
            'projects'         => $this->getProjects(),
            'skills'           => $this->getSkills(),
            'fieldExperiences' => FieldExperience::orderBy('sort_order', 'asc')->get(),
            'portfolios'       => Portofolio::with(['fieldExperience', 'images', 'techs'])->latest()->get(),
            'tittle'           => 'ALLEND',
        ]);
    }


    public function portofolio(): View {
        return view('pages.portofolio', [
            'projects' => $this->getProjects(),
            'tittle'   => 'Portofolio',
        ]);
    }

    private function getProjects() {
        return [
            [
                'title' => 'Weather Report App',
                'image' => 'img/works/thumbnail/weather_app.jpg',
                'technologies' => ['VueJS', 'HTML5', 'API'],
                'description' => 'Aplikasi pemantau cuaca yang menampilkan laporan cuaca real-time untuk kota mana pun.'
            ],
        ];
    }

    private function getSkills() {
        return [
            'Bahasa' => ['Bangla', 'English', '日本語'],
            'Pemrograman' => ['PHP', 'C++', 'JavaScript'],
            'Web' => ['HTML', 'CSS', 'Bootstrap']
        ];
    }

    public function portfolioByField($id): View {
        $field = FieldExperience::with('portofolios')->findOrFail($id);

        return view('pages.portofolio_field', [
            'field' => $field,
            'projects' => $field->portofolios,
            'tittle' => 'Portofolio - ' . $field->title,
        ]);
    }

}
