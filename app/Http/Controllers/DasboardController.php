<?php

namespace App\Http\Controllers;

use App\Services\TopsisService;
use Illuminate\View\View;

class DasboardController extends Controller
{
    protected TopsisService $topsisService;

    public function __construct(TopsisService $topsisService)
    {
        $this->topsisService = $topsisService;
    }

    public function index(): View
    {
        $data = $this->topsisService->hitung();

        return view('peta', compact('data'));
    }
}
