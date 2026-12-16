<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\Galeri;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $paketPopuler = Proposal::with(['PaketWisata', 'proposalDestinasi.destinasi'])
            ->where('status', 'publish')
            ->oldest()
            ->take(6)
            ->get();

        $testimonials = Testimonial::with('user')
            ->where('is_published', true)
            ->latest()
            ->get();

        $galeriTerbaru = Galeri::latest()->take(6)->get();

        // Daftar pilihan durasi hari yang tersedia
        $durasiList = Proposal::where('status', 'publish')
            ->select('jumlah_hari')
            ->distinct()
            ->orderBy('jumlah_hari', 'asc')
            ->pluck('jumlah_hari');

        return view('frontend.home', compact('paketPopuler', 'galeriTerbaru', 'testimonials', 'durasiList'));
    }

    public function profil()
    {
        return view('frontend.profil');
    }

    public function galeri()
    {
        $galeriList = Galeri::latest()->paginate(12);
        return view('frontend.galeri', compact('galeriList'));
    }

    public function kontak()
    {
        return view('frontend.kontak');
    }
}
