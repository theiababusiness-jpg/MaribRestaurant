<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Support\SiteSettings;

class DashboardController extends Controller
{
    public function index()
    {
        return view('engineer.dashboard', [
            'siteConfig' => SiteSettings::current(),
            'panelEnabled' => (bool) env('ENGINEER_PANEL_ENABLED', true),
        ]);
    }
}
