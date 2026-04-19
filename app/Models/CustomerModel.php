<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table = 'customers';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'mobile', 'email', 'city'];

    // Timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'name'   => 'required|min_length[3]|max_length[255]',
        'mobile' => 'required|is_unique[customers.mobile,id,{id}]|min_length[10]|max_length[15]',
        'email'  => 'required|valid_email|max_length[255]',
        'city'   => 'required|min_length[2]|max_length[100]',
    ];

    protected $validationMessages = [
        'mobile' => [
            'is_unique' => 'This mobile number is already registered.',
        ],
    ];
}
