<?php

namespace App\Controllers;

use App\Models\TeamModel;
use App\Models\SettingModel;

class Checkin extends BaseController
{

  public function index()
{
    $teamModel = new TeamModel();
    $settingModel = new SettingModel();

    $teams = $teamModel
        ->where('status', 'verified')
        ->orWhere('status', 'checked_in')
        ->orderBy('team_code', 'ASC')
        ->findAll(1000);

    $data = [
        'title' => 'Check-In System',
        'css' => 'checkin.css',
        'active' => 'checkin',

        'checkinOpen' => (string)$settingModel->getSetting('checkin_open', '0'),

        'teams' => $teams
    ];

    return view('admin/checkin', $data);
}

    public function toggle()
    {

        $settingModel = new SettingModel();


        $current = $settingModel->getSetting('checkin_open', '0');


        $settingModel->setSetting(

            'checkin_open',

            $current === '1' ? '0' : '1'

        );


        return redirect()->to('/admin/checkin')
            ->with('success', 'Status Checkin berhasil diubah');

    }



    public function confirm($id)
    {

        $teamModel = new TeamModel();


        $teamModel->update((int)$id, [

            'status' => 'checked_in',

            'checked_in' => 1

        ]);


        return redirect()->to('/admin/checkin')
            ->with('success', 'Tim berhasil check-in!');

    }

}