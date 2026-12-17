<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $services = Service::active()->ordered()->take(6)->get();
        $portfolios = Portfolio::featured()->latest('project_date')->take(3)->get();

        return view('pages.home', compact('services', 'portfolios'));
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function services(): View
    {
        $services = Service::active()->ordered()->get();

        return view('pages.services', compact('services'));
    }



    public function portfolio(): View
    {
        $portfolios = Portfolio::latest('project_date')->paginate(12);
        $categories = Portfolio::whereNotNull('category')->distinct()->pluck('category');

        return view('pages.portfolio', compact('portfolios', 'categories'));
    }

    public function portfolioDetail(Portfolio $portfolio): View
    {
        $relatedPortfolios = Portfolio::where('id', '!=', $portfolio->id)
            ->latest('project_date')
            ->take(3)
            ->get();

        return view('pages.portfolio-detail', compact('portfolio', 'relatedPortfolios'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
    public function serviceDetail(Service $service)
{
    // Mengambil semua data layanan untuk ditampilkan di menu list (sidebar)
    $services = Service::where('is_active', 1)->orderBy('order', 'asc')->get();

    // Mengirimkan data layanan utama ($service) DAN daftar semua layanan ($services) ke view
    return view('pages.service-detail', compact('service', 'services'));
}
}

