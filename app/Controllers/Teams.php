<?php

namespace App\Controllers;

use App\Models\TeamModel;
use App\Models\PlayerModel;

class Teams extends BaseController
{
    public function index()
    {
        $teamModel = new TeamModel();

        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');

        $builder = $teamModel->orderBy('created_at', 'DESC');

        if ($status && $status !== 'all') {
            $builder->where('status', $status);
        }

        if ($search) {
            $builder->groupStart()
                    ->like('team_name', $search)
                    ->orLike('team_code', $search)
                    ->orLike('captain_name', $search)
                    ->orLike('email', $search)
                    ->orLike('whatsapp', $search)
                    ->groupEnd();
        }

        $data = [
            'title' => 'Team Management',
            'css' => 'teams.css',
            'active' => 'teams',
            'teams' => $builder->findAll(),
            'stats' => $teamModel->getStats(),
            'currentStatus' => $status ?? 'all',
            'currentSearch' => $search ?? '',
        ];

        return view('admin/teams', $data);
    }

    public function view($id)
    {
        $teamModel = new TeamModel();
        $team = $teamModel->getWithPlayers($id);

        if (!$team) {
            return redirect()->to('/admin/teams')->with('error', 'Tim tidak ditemukan.');
        }

        $data = [
            'title' => 'Detail Tim - ' . $team['team_name'],
            'css' => 'teams.css',
            'active' => 'teams',
            'team' => $team,
        ];

        return view('admin/team_detail', $data);
    }

    public function approve($id)
    {
        $teamModel = new TeamModel();
        $teamModel->update($id, ['status' => 'verified']);
        return redirect()->to('/admin/teams')->with('success', 'Tim berhasil diverifikasi!');
    }

    public function reject($id)
    {
        $teamModel = new TeamModel();
        $teamModel->update($id, ['status' => 'rejected']);
        return redirect()->to('/admin/teams')->with('success', 'Tim ditolak.');
    }

    public function verifyPayment($id)
    {
        $teamModel = new TeamModel();
        $teamModel->update($id, ['status' => 'verified']);
        return redirect()->to('/admin/teams')->with('success', 'Pembayaran diverifikasi! Tim telah di-approve.');
    }

    public function edit($id)
    {
        $teamModel = new TeamModel();
        $team = $teamModel->getWithPlayers($id);

        if (!$team) {
            return redirect()->to('/admin/teams')->with('error', 'Tim tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Tim - ' . $team['team_name'],
            'css' => 'teams.css',
            'active' => 'teams',
            'team' => $team,
        ];

        return view('admin/team_edit', $data);
    }

    public function update($id)
    {
        $teamModel = new TeamModel();
        $playerModel = new PlayerModel();

        $teamModel->update($id, [
            'team_name' => $this->request->getPost('team_name'),
            'captain_name' => $this->request->getPost('captain_name'),
            'whatsapp' => $this->request->getPost('whatsapp'),
            'email' => $this->request->getPost('email'),
            'city' => $this->request->getPost('city'),
            'status' => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/teams/view/' . $id)->with('success', 'Data tim berhasil diupdate!');
    }

    public function delete($id)
    {
        $teamModel = new TeamModel();
        $playerModel = new PlayerModel();

        $playerModel->where('team_id', $id)->delete();
        $teamModel->delete($id);

        return redirect()->to('/admin/teams')->with('success', 'Tim berhasil dihapus.');
    }

    public function export()
    {
        $teamModel = new TeamModel();
        $playerModel = new PlayerModel();

        $teams = $teamModel->orderBy('team_code', 'ASC')->findAll();

        $filename = 'teams_export_' . date('Y-m-d_His') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // Header
        fputcsv($output, [
            'Team Code', 'Team Name', 'Captain', 'WhatsApp', 'Email', 'City',
            'Status', 'Payment Method', 'Sender Name', 'Registered At',
            'Player 1', 'Player 2', 'Player 3', 'Player 4', 'Player 5', 'Substitute'
        ]);

        foreach ($teams as $team) {
            $players = $playerModel->where('team_id', $team['id'])->findAll();
            $playerNames = array_column($players, 'nickname');
            while (count($playerNames) < 6) $playerNames[] = '';

            fputcsv($output, [
                $team['team_code'], $team['team_name'], $team['captain_name'],
                $team['whatsapp'], $team['email'], $team['city'],
                $team['status'], $team['payment_method'], $team['sender_name'],
                $team['created_at'],
                $playerNames[0] ?? '', $playerNames[1] ?? '', $playerNames[2] ?? '',
                $playerNames[3] ?? '', $playerNames[4] ?? '', $playerNames[5] ?? '',
            ]);
        }

        fclose($output);
        exit;
    }
}
