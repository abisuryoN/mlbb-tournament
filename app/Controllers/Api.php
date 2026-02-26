<?php

namespace App\Controllers;

use App\Models\TeamModel;
use App\Models\MatchModel;
use App\Models\AnnouncementModel;
use App\Models\SettingModel;
use CodeIgniter\API\ResponseTrait;

class Api extends BaseController
{
    use ResponseTrait;

    public function stats()
    {
        $teamModel = new TeamModel();

        return $this->respond(
            $teamModel->getStats()
        );
    }

    public function teams()
    {
        $teamModel = new TeamModel();

        $teams = $teamModel
            ->select('team_code, team_name, city, status')
            ->orderBy('team_code','ASC')
            ->findAll(1000); // FIX LIMIT INT

        return $this->respond($teams);
    }

    public function bracket()
    {
        $matchModel = new MatchModel();
        $teamModel = new TeamModel();

        $bracket = $matchModel
            ->getBracketData();

        $teamNames = [];

        foreach ($teamModel->findAll(1000) as $t)
        {
            $teamNames[$t['id']] = [
                'team_code'=>$t['team_code'],
                'team_name'=>$t['team_name']
            ];
        }

        return $this->respond([
            'bracket'=>$bracket,
            'teams'=>$teamNames
        ]);
    }

    public function announcements()
    {
        $model = new AnnouncementModel();

        return $this->respond(
            $model
            ->orderBy('created_at','DESC')
            ->findAll(20)
        );
    }

    public function checkin($token)
    {
        $teamModel = new TeamModel();
        $settingModel = new SettingModel();

        // FIX getSetting
        if ((string)$settingModel->getSetting('checkin_open','0') !== '1')
        {
            return $this->respond([
                'status'=>'error',
                'message'=>'Check-in belum dibuka.'
            ],400);
        }

        $team = $teamModel
            ->where('access_token',$token)
            ->first();

        if(!$team)
        {
            return $this->respond([
                'status'=>'error',
                'message'=>'Token tidak valid.'
            ],404);
        }

        if($team['status'] !== 'verified')
        {
            return $this->respond([
                'status'=>'error',
                'message'=>'Tim belum terverifikasi.'
            ],400);
        }

        $teamModel->update($team['id'],[
            'status'=>'checked_in',
            'checked_in'=>1
        ]);

        return $this->respond([
            'status'=>'success',
            'message'=>'Check-in berhasil!'
        ]);
    }
}