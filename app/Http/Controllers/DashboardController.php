<?php

namespace App\Http\Controllers;

use App\Repositories\CatalogueRepository;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected CatalogueRepository $catalogueRepo;

    public function __construct(CatalogueRepository $catalogueRepo)
    {
        $this->catalogueRepo = $catalogueRepo;
    }

    public function index()
    {
        $counts = $this->catalogueRepo->getCounts();
        $recentServices = $this->catalogueRepo->getRecentServices(5);

        return view('dashboard.index', compact('counts', 'recentServices'));
    }
}

