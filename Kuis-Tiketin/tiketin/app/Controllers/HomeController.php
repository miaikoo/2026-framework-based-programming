<?php

namespace App\Controllers;

use App\Models\EventModel;

class HomeController extends BaseController
{
    protected $helpers = ['url', 'tiketin'];

    public function index(): string
    {
        $model      = new EventModel();
        $categories = $model->categories();

        // Parameter bisa dikirim sebagai array (?q[]=x), jadi hanya string yang diterima.
        $q        = $this->request->getGet('q');
        $category = $this->request->getGet('kategori');
        $q        = is_string($q) ? mb_substr(trim($q), 0, 80) : '';
        $category = is_string($category) && isset($categories[$category]) ? $category : '';

        $filtered = $q !== '' || $category !== '';

        return view('home/index', [
            'title'      => 'TIKETIN: pesan tiket acara online',
            'categories' => $categories,
            'counts'     => $model->countByCategory(),
            'q'          => $q,
            'category'   => $category,
            'filtered'   => $filtered,
            'results'    => $filtered ? $model->search($q, $category) : [],
            'next'       => $model->upcoming()[0],
            'popular'    => $model->popular(3),
            'latest'     => $model->latest(4),
            'events'     => $model->upcoming(),
        ]);
    }

    public function comingSoon(): string
    {
        return view('home/coming_soon', ['title' => 'Segera hadir | TIKETIN']);
    }
}
