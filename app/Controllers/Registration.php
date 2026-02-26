<?php

namespace App\Controllers;

use App\Models\TeamModel;
use App\Models\PlayerModel;
use App\Models\SettingModel;

class Registration extends BaseController
{

    public function index()
    {
        $teamModel = new TeamModel();
        $settingModel = new SettingModel();

        // Cek pendaftaran
        if (
            !$teamModel->isRegistrationOpen() ||
            $settingModel->getSetting('registration_open','1') !== '1'
        ) {
            return view('registration_closed',[
                'title'=>'Registration Closed',
                'css'=>'registration.css'
            ]);
        }

        return view('registration',[
            'title'=>'Team Registration',
            'css'=>'registration.css',
            'remaining'=>$teamModel->getStats()['remaining']
        ]);
    }


    public function store()
    {

        $teamModel = new TeamModel();
        $playerModel = new PlayerModel();


        /*
        =====================
        SLOT CHECK
        =====================
        */

        if(!$teamModel->isRegistrationOpen())
        {
            return redirect()->to('/registration')
            ->with('error','Slot sudah penuh');
        }


        /*
        =====================
        TEAM NAME CHECK
        =====================
        */

        $teamName = trim($this->request->getPost('team_name'));

        if($teamModel->where('team_name',$teamName)->first())
        {
            return redirect()->back()
            ->withInput()
            ->with('error','Nama tim sudah dipakai');
        }



        /*
        =====================
        PLAYER COUNT FIX
        =====================
        */

        $playerCount = (int)$this->request->getPost('player_count');

        if($playerCount < 5) $playerCount = 5;
        if($playerCount > 7) $playerCount = 7;



        /*
        =====================
        DUPLICATE PLAYER CHECK
        =====================
        */

        for($i=1;$i<=$playerCount;$i++)
        {

            $mlId = $this->request->getPost("player_ml_id_$i");
            $serverId = $this->request->getPost("player_server_id_$i");

            if($mlId && $serverId)
            {
                if($playerModel->isDuplicatePlayer($mlId,$serverId))
                {
                    return redirect()->back()
                    ->withInput()
                    ->with('error',"ML ID $mlId ($serverId) sudah dipakai");
                }
            }

        }



        /*
        =====================
        UPLOAD LOGO
        =====================
        */

       $logoPath = null;

$logo = $this->request->getFile('team_logo');

if($logo && $logo->isValid() && !$logo->hasMoved())
{

    if(!is_dir(FCPATH.'uploads/logos'))
    mkdir(FCPATH.'uploads/logos',0777,true);

    $logoName = $logo->getRandomName();

    $logo->move(
        FCPATH.'uploads/logos',
        $logoName
    );

    $logoPath = 'uploads/logos/'.$logoName;

}



        /*
        =====================
        UPLOAD PAYMENT
        =====================
        */

        $paymentPath = null;

        $payment = $this->request->getFile('payment_proof');

        if($payment && $payment->isValid() && !$payment->hasMoved())
        {

            // buat folder kalau belum ada
            if(!is_dir(FCPATH.'uploads/payments'))
            mkdir(FCPATH.'uploads/payments',0777,true);


            $paymentName = $payment->getRandomName();

            $payment->move(
                FCPATH.'uploads/payments',
                $paymentName
            );

            $paymentPath = 'uploads/payments/'.$paymentName;

        }



        /*
        =====================
        TEAM CODE
        =====================
        */

        $teamCode = $teamModel->getNextTeamCode();



        /*
        =====================
        TOKEN
        =====================
        */

        $accessToken = bin2hex(random_bytes(32));



        /*
        =====================
        STATUS
        =====================
        */

        $status = $paymentPath
            ? 'waiting_payment'
            : 'pending';



        /*
        =====================
        INSERT TEAM
        =====================
        */

        $teamId = $teamModel->insert([

            'team_code'=>$teamCode,
            'team_name'=>$teamName,
            'team_logo'=>$logoPath,

            'captain_name'=>$this->request->getPost('captain_name'),
            'whatsapp'=>$this->request->getPost('whatsapp'),
            'email'=>$this->request->getPost('email'),
            'city'=>$this->request->getPost('city'),

            'status'=>$status,

            'payment_method'=>$this->request->getPost('payment_method'),
            'sender_name'=>$this->request->getPost('sender_name'),
            'payment_proof'=>$paymentPath,

            'access_token'=>$accessToken,

            'agreed_rules'=>$this->request->getPost('agree_rules') ? 1 : 0

        ]);



        /*
        =====================
        INSERT PLAYER
        =====================
        */

        for($i=1;$i<=$playerCount;$i++)
        {

            $name = trim(
                $this->request->getPost("player_name_$i")
            );

            if(!$name) continue;


            $playerModel->insert([

                'team_id'=>$teamId,

                'player_name'=>$name,
                'nickname'=>$this->request->getPost("player_nickname_$i"),

                'ml_id'=>$this->request->getPost("player_ml_id_$i"),
                'server_id'=>$this->request->getPost("player_server_id_$i"),

                'role'=>$this->request->getPost("player_role_$i"),

                'current_rank'=>$this->request->getPost("player_current_rank_$i"),
                'highest_rank'=>$this->request->getPost("player_highest_rank_$i"),

                'is_substitute'=>($i>5)?1:0

            ]);

        }



        /*
        =====================
        SUCCESS
        =====================
        */

        return redirect()->to('/registration')
        ->with('success','Pendaftaran berhasil!')
        ->with('team_code',$teamCode)
        ->with('access_token',$accessToken);


    }

}