<?php

namespace App\Controllers;

use App\Models\TeamModel;
use App\Models\MatchModel;
use App\Models\AnnouncementModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $teamModel = new TeamModel();
        $matchModel = new MatchModel();

        $data = [
            'title' => 'Dashboard',
            'css' => 'dashboard.css',
            'active' => 'dashboard',
            'stats' => $teamModel->getStats(),
            'recentTeams' => $teamModel->orderBy('created_at', 'DESC')->findAll(10),
            'totalMatches' => $matchModel->countAllResults(),
            'completedMatches' => $matchModel->where('status', 'completed')->countAllResults(),
        ];

        return view('admin/dashboard', $data);
    }
}
