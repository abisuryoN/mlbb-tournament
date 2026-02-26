<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;
use App\Models\SettingModel;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();

        // Create default admin
        $userModel->insert([
            'username' => 'admin',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'name'     => 'Administrator',
            'role'     => 'admin',
        ]);

        // Create default settings
        $settingModel = new SettingModel();
        $settingModel->set('checkin_open', '0');
        $settingModel->set('registration_open', '1');
        $settingModel->set('tournament_name', 'MLBB Tournament Championship 2026');
        $settingModel->set('tournament_date', '2026-03-15');
        $settingModel->set('prize_pool', 'Rp 10.000.000');
    }
}
