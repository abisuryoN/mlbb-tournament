<?php

namespace App\Controllers;

use App\Models\TeamModel;
use App\Models\SettingModel;
use App\Models\AnnouncementModel;

class Home extends BaseController
{
    public function index()
    {
        $teamModel = new TeamModel();
        $settingModel = new SettingModel();

        $data = [
            'title' => 'Home',
            'css' => 'home.css',
            'stats' => $teamModel->getStats(),

            // Setting Tournament
            'tournamentName' => $settingModel->getSetting('tournament_name', 'MLBB Tournament 2026'),
            'tournamentDate' => $settingModel->getSetting('tournament_date', '2026-03-15'),

            // UBAH JADI 6 JUTA
            'prizePool' => $settingModel->getSetting('prize_pool', 'Rp 6.000.000'),

            'registrationOpen' => $settingModel->getSetting('registration_open', '1'),
        ];

        return view('home', $data);
    }
}