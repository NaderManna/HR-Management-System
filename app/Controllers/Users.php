<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\DepartmentModel;

class Users extends BaseController
{
    public function index()
    {
    $userModel = new UserModel();
    $departmentModel = new DepartmentModel();

    if (session()->get('role') === 'hr_manager') {
        $users = $userModel->findAll();
    } else {
        $users = [
            $userModel->find(session()->get('user_id'))
        ];
    }

    $departments = $departmentModel->findAll();

    return view('users/index', [
        'users' => $users,
        'departments' => $departments
    ]);
    }

    public function create()
    {
    $departmentModel = new DepartmentModel();

    $departments = $departmentModel->findAll();

    return view('users/create', [
        'departments' => $departments
    ]);
    }

    public function edit($id)
    {
    $userModel = new UserModel();
    $departmentModel = new DepartmentModel();

    $user = $userModel->find($id);
    $departments = $departmentModel->findAll();

    return view('users/edit', [
        'user' => $user,
        'departments' => $departments
    ]);
    }

    public function update($id)
    {
    $userModel = new UserModel();

    if (!$this->validate([
        'first_name' => [
            'label' => 'First Name',
            'rules' => 'required|min_length[2]'
        ],

        'last_name' => [
            'label' => 'Last Name',
            'rules' => 'required|min_length[2]'
        ],

        'email' => [
            'label' => 'Email',
            'rules' => 'required|valid_email|is_unique[users.email,id,{$id}]'
        ],

        'username' => [
            'label' => 'Username',
            'rules' => 'required|min_length[3]|is_unique[users.username,id,{$id}]'
        ],

        'role' => [
            'label' => 'Role',
            'rules' => 'required|in_list[employee,hr_manager]'
        ],

        'position' => [
            'label' => 'Position',
            'rules' => 'required|min_length[2]'
        ],

        'department_id' => [
            'label' => 'Department',
            'rules' => 'required|is_natural_no_zero'
        ]
    ])) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $data = [
        'first_name'    => $this->request->getPost('first_name'),
        'last_name'     => $this->request->getPost('last_name'),
        'email'         => $this->request->getPost('email'),
        'username'      => $this->request->getPost('username'),
        'role'          => $this->request->getPost('role'),
        'position'      => $this->request->getPost('position'),
        'department_id' => $this->request->getPost('department_id')
    ];

    $image = $this->request->getFile('profile_image');

    if ($image && $image->isValid() && !$image->hasMoved()) {

        $newName = $image->getRandomName();

        $image->move(FCPATH . 'uploads/profiles', $newName);

        $data['profile_image'] = $newName;
    }

    $userModel->update($id, $data);

    return redirect()->to(base_url('users'));
    }

    public function delete($id)
    {
    $userModel = new UserModel();

    $userModel->delete($id);

    return redirect()->to(base_url('users'));
    }

    public function store()
    {
    $userModel = new UserModel();

    if (!$this->validate([
        'first_name' => [
            'label' => 'First Name',
            'rules' => 'required|min_length[2]'
        ],

        'last_name' => [
            'label' => 'Last Name',
            'rules' => 'required|min_length[2]'
        ],

        'email' => [
            'label' => 'Email',
            'rules' => 'required|valid_email|is_unique[users.email]'
        ],

        'username' => [
            'label' => 'Username',
            'rules' => 'required|min_length[3]|is_unique[users.username]'
        ],

        'password' => [
            'label' => 'Password',
            'rules' => 'required|min_length[6]'
        ],

        'role' => [
            'label' => 'Role',
            'rules' => 'required|in_list[employee,hr_manager]'
        ],

        'position' => [
            'label' => 'Position',
            'rules' => 'required|min_length[2]'
        ],

        'department_id' => [
            'label' => 'Department',
            'rules' => 'required|is_natural_no_zero'
        ]
    ])) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $data = [
        'first_name'    => $this->request->getPost('first_name'),
        'last_name'     => $this->request->getPost('last_name'),
        'email'         => $this->request->getPost('email'),
        'username'      => $this->request->getPost('username'),
        'password'      => password_hash(
            $this->request->getPost('password'),
            PASSWORD_DEFAULT
        ),
        'role'          => $this->request->getPost('role'),
        'position'      => $this->request->getPost('position'),
        'department_id' => $this->request->getPost('department_id')
    ];

    $image = $this->request->getFile('profile_image');

    if ($image && $image->isValid() && !$image->hasMoved()) {

        $newName = $image->getRandomName();

        $image->move(FCPATH . 'uploads/profiles', $newName);

        $data['profile_image'] = $newName;
    }

    $userModel->insert($data);

    return redirect()->to(base_url('users'));
    }

    public function profile()
    {
    $userModel = new UserModel();
    $departmentModel = new DepartmentModel();

    $user = $userModel->find(session()->get('user_id'));
    $department = $departmentModel->find($user['department_id']);

    return view('users/profile', [
        'user' => $user,
        'department' => $department
    ]);
    }
    
}