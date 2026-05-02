<?php
namespace App\Models;
use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table      = 'students';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'student_number',
        'first_name',
        'last_name',
        'email',
        'course',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';  // fix: was empty string

    protected $validationRules = [
        'student_number' => 'required|min_length[3]|max_length[20]',
        'first_name'     => 'required|min_length[2]|max_length[100]',
        'last_name'      => 'required|min_length[2]|max_length[100]',
        'email'          => 'required|valid_email|max_length[150]',
        'course'         => 'permit_empty|max_length[100]',
    ];

    protected $validationMessages = [
        'student_number' => [
            'required'   => 'Student number is required.',
            'min_length' => 'Student number must be at least 3 characters.',
        ],
        'first_name' => [
            'required'   => 'First name is required.',
            'min_length' => 'First name must be at least 2 characters.',
        ],
        'last_name' => [
            'required'   => 'Last name is required.',
        ],
        'email' => [
            'required'    => 'Email address is required.',
            'valid_email' => 'Please enter a valid email address.',
        ],
    ];

    protected $skipValidation = false;
}