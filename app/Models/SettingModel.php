<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'key',
        'value'
    ];

    protected $useTimestamps = false;


    // GET SETTING (AMAN CI4.7)
   public function getSetting($key, $default = null)
{
    $setting = $this
        ->where('key', $key)
        ->first();

    if (!$setting) {
        return $default;
    }

    // Force string safe
    return (string) $setting['value'];
}


    // SET SETTING (AMAN CI4.7)
    public function setSetting($key, $value)
    {
        $builder = $this->db->table($this->table);

        $existing = $builder
            ->where('key', $key)
            ->get()
            ->getRowArray();

        if ($existing) {

            return $builder
                ->where('id', $existing['id'])
                ->update([
                    'value' => $value
                ]);

        }

        return $builder->insert([
            'key' => $key,
            'value' => $value
        ]);
    }
}