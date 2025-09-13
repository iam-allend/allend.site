<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class Home extends Controller {
    public function index(): View {

        return view('pages.home', [
            'projects' => $this->getProjects(),
            'skills' => $this->getSkills(),
            'tittle' => 'ALLEND',
        ]);
    }

    public function portofolio(): View {
        return view('pages.portofolio', [
            'projects' => $this->getProjects(),
            'tittle' => 'Portofolio',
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
            // Tambahkan project lainnya...
        ];
    }

    private function getSkills() {
        return [
            'Bahasa' => ['Bangla', 'English', '日本語'],
            'Pemrograman' => ['PHP', 'C++', 'JavaScript'],
            'Web' => ['HTML', 'CSS', 'Bootstrap']
        ];
    }
}