<?php

namespace App\Controllers;

use App\Models\AnnouncementModel;

class Announcements extends BaseController
{
    public function index()
    {
        $model = new AnnouncementModel();

        $data = [
            'title' => 'Announcements',
            'css' => 'announcements.css',
            'active' => 'announcements',
            'announcements' => $model->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/announcements', $data);
    }

    public function store()
    {
        $model = new AnnouncementModel();

        $model->insert([
            'title' => $this->request->getPost('title'),
            'content' => $this->request->getPost('content'),
            'type' => $this->request->getPost('type'),
        ]);

        return redirect()->to('/admin/announcements')->with('success', 'Pengumuman berhasil dibuat!');
    }

    public function delete($id)
    {
        $model = new AnnouncementModel();
        $model->delete($id);
        return redirect()->to('/admin/announcements')->with('success', 'Pengumuman dihapus.');
    }
}
