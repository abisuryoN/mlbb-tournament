<?php

namespace App\Controllers;

use App\Models\TeamModel;
use App\Models\PlayerModel;
use App\Models\MatchModel;
use App\Models\AnnouncementModel;

class Participant extends BaseController
{
    public function index($token)
    {
        $teamModel = new TeamModel();
        $playerModel = new PlayerModel();
        $matchModel = new MatchModel();
        $announcementModel = new AnnouncementModel();

        // Ambil team
        $team = $teamModel
            ->where('access_token', $token)
            ->first();

        if (!$team) {
            return view('participant/not_found', [
                'title' => 'Not Found',
                'css' => 'participant.css'
            ]);
        }

        // Ambil player
        $players = $playerModel
            ->where('team_id', (int)$team['id'])
            ->findAll();

        // Ambil match
        $matches = $matchModel
            ->groupStart()
                ->where('team1_id', (int)$team['id'])
                ->orWhere('team2_id', (int)$team['id'])
            ->groupEnd()
            ->orderBy('round', 'ASC')
            ->findAll();

        // Ambil semua nama team
        $teams = $teamModel->findAll();

        $teamNames = [];
        foreach ($teams as $t) {
            $teamNames[(int)$t['id']] = $t;
        }

        // Ambil pengumuman (LIMIT HARUS INTEGER)
        $announcements = $announcementModel
            ->orderBy('created_at', 'DESC')
            ->findAll(5); // INTEGER bukan string


        $data = [
            'title' => 'Participant Panel',
            'css' => 'participant.css',
            'team' => $team,
            'players' => $players,
            'matches' => $matches,
            'teamNames' => $teamNames,
            'announcements' => $announcements,
        ];

        return view('participant/panel', $data);
    }
}