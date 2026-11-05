<?php

namespace App\Http\Controllers;

use App\Repositories\CatalogueRepository;
use Illuminate\Http\Request;

class ChangeLogController extends Controller
{
    protected CatalogueRepository $catalogueRepo;

    public function __construct(CatalogueRepository $catalogueRepo)
    {
        $this->catalogueRepo = $catalogueRepo;
    }

    public function index()
    {
        $logs = $this->catalogueRepo->getLogs();
        return view('changelogs.index', compact('logs'));
    }
}

