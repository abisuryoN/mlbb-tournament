<?php

namespace App\Models;

use CodeIgniter\Model;

class TeamModel extends Model
{
    protected $table = 'teams';
    protected $primaryKey = 'id';

    protected $allowedFields = [

        'team_code',
        'team_name',
        'team_logo',

        'captain_name',
        'whatsapp',
        'email',
        'city',

        'status',

        'payment_method',
        'sender_name',
        'payment_proof',

        'access_token',

        'agreed_rules',
        'checked_in'

    ];

    protected $useTimestamps = true;


    public function getNextTeamCode()
    {

        $last = $this->orderBy('id','DESC')->first();

        if(!$last)
        return 'TEAM-001';


        $num = (int) str_replace('TEAM-','',$last['team_code']);

        return 'TEAM-'.str_pad($num+1,3,'0',STR_PAD_LEFT);

    }



   public function isRegistrationOpen()
{
    $count = $this->where('status !=','rejected')
        ->countAllResults();

    return $count < 100;
}



   public function getStats()
{
    $active = $this
        ->where('status !=', 'rejected')
        ->countAllResults();

    $verified = $this->where('status','verified')->countAllResults();
    $pending = $this->where('status','pending')->countAllResults();
    $waiting = $this->where('status','waiting_payment')->countAllResults();
    $rejected = $this->where('status','rejected')->countAllResults();
    $checkedIn = $this->where('status','checked_in')->countAllResults();

    $remaining = 100 - $active;

    return [
        'total'=>$active,
        'verified'=>$verified,
        'pending'=>$pending,
        'waiting_payment'=>$waiting,
        'rejected'=>$rejected,
        'checked_in'=>$checkedIn,
        'active'=>$active,
        'remaining'=>max(0,$remaining)
    ];
}


    public function getWithPlayers($id)
    {

        $team = $this->find($id);

        if($team)
        {

            $playerModel = new PlayerModel();

            $team['players'] =
            $playerModel->where('team_id',$id)
            ->findAll();

        }

        return $team;

    }

}