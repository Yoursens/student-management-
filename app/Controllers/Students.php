<?php

namespace App\Controllers;

use App\Models\StudentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Students extends BaseController
{
    protected $studentModel;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
    }

    // READ - List all students
    public function index()
    {
        $data = [
            'title'    => 'Student List',
            'hideNav'  => true,
            'students' => $this->studentModel->orderBy('id', 'DESC')->findAll(),
        ];

        return view('students/index', $data);
    }

    // SHOW - Create form
    public function create()
    {
        $data = [
            'title'      => 'Add Student',
            'hideNav'    => true,
            'validation' => null,
        ];

        return view('students/create', $data);
    }

    // CREATE - Store new student
    public function store()
    {
        $rules = [
            'student_number' => 'required|min_length[3]|max_length[20]',
            'first_name'     => 'required|min_length[2]|max_length[100]',
            'last_name'      => 'required|min_length[2]|max_length[100]',
            'email'          => 'required|valid_email|max_length[150]',
            'course'         => 'permit_empty|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            $data = [
                'title'      => 'Add Student',
                'hideNav'    => true,
                'validation' => $this->validator,
            ];
            return view('students/create', $data);
        }

        $this->studentModel->insert([
            'student_number' => esc($this->request->getPost('student_number')),
            'first_name'     => esc($this->request->getPost('first_name')),
            'last_name'      => esc($this->request->getPost('last_name')),
            'email'          => esc($this->request->getPost('email')),
            'course'         => esc($this->request->getPost('course')),
        ]);

        session()->setFlashdata('success', 'Student added successfully!');

        return redirect()->to('/students');
    }

    // SHOW - Edit form
    public function edit($id = null)
    {
        $student = $this->studentModel->find($id);

        if (! $student) {
            session()->setFlashdata('error', 'Student not found.');
            return redirect()->to('/students');  // fix: no more 404
        }

        $data = [
            'title'      => 'Edit Student',
            'hideNav'    => true,
            'student'    => $student,
            'validation' => null,
        ];

        return view('students/edit', $data);
    }

    // UPDATE - Save changes
    public function update($id = null)
    {
        $student = $this->studentModel->find($id);

        if (! $student) {
            session()->setFlashdata('error', 'Student not found.');
            return redirect()->to('/students');  // fix: no more 404
        }

        $rules = [
            'student_number' => 'required|min_length[3]|max_length[20]',
            'first_name'     => 'required|min_length[2]|max_length[100]',
            'last_name'      => 'required|min_length[2]|max_length[100]',
            'email'          => 'required|valid_email|max_length[150]',
            'course'         => 'permit_empty|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            $data = [
                'title'      => 'Edit Student',
                'hideNav'    => true,
                'student'    => $student,
                'validation' => $this->validator,
            ];
            return view('students/edit', $data);
        }

        $this->studentModel->update($id, [
            'student_number' => esc($this->request->getPost('student_number')),
            'first_name'     => esc($this->request->getPost('first_name')),
            'last_name'      => esc($this->request->getPost('last_name')),
            'email'          => esc($this->request->getPost('email')),
            'course'         => esc($this->request->getPost('course')),
        ]);

        session()->setFlashdata('success', 'Student updated successfully!');

        return redirect()->to('/students');
    }

    // DELETE - Remove student
    public function delete($id = null)
    {
        $student = $this->studentModel->find($id);

        if (! $student) {
            session()->setFlashdata('error', 'Student not found.');
            return redirect()->to('/students');  // fix: no more 404
        }

        $this->studentModel->delete($id);

        session()->setFlashdata('success', 'Student deleted successfully!');

        return redirect()->to('/students');
    }
}