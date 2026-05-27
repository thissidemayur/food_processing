<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return match (true) {
            $user->hasRole('admin') => view('dashboards.admin', $this->adminData()),
            $user->hasRole('manager') => view('dashboards.manager', $this->managerData()),
            $user->hasRole('processing_staff') => view('dashboards.staff', $this->staffData()),
            $user->hasRole('qc_inspector') => view('dashboards.qc', $this->qcData()),
            $user->hasRole('distributor') => view('dashboards.distributor', $this->distributorData()),
            default => view('dashboards.default'),
        };
    }

    private function adminData(): array
    {
        // We'll fill these in when we build the dashboard module
        return [];
    }

    private function managerData(): array
    {
        return [];
    }
    private function staffData(): array
    {
        return [];
    }
    private function qcData(): array
    {
        return [];
    }
    private function distributorData(): array
    {
        return [];
    }
}