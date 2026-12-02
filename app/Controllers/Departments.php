<?php

namespace App\Controllers;

use App\Models\DepartmentModel;
use App\Models\UserModel;

class Departments extends BaseController
{
    public function index()
    {
        $departmentModel = new DepartmentModel();

        $departments = $departmentModel->findAll();

        return view('departments/index', [
            'departments' => $departments
        ]);
    }

    public function create()
    {
        return view('departments/create');
    }

    public function store()
    {
        $departmentModel = new DepartmentModel();

        $data = [
            'name' => $this->request->getPost('name')
        ];

        $departmentModel->insert($data);

        return redirect()->to(base_url('departments'));
    }

    public function delete($id)
    {
    $departmentModel = new DepartmentModel();
    $userModel = new UserModel();

    $users = $userModel
        ->where('department_id', $id)
        ->findAll();

    if (count($users) > 0) {
        return redirect()->to(base_url('departments'))
            ->with('error', 'Cannot delete department because it has employees.');
    }

    $departmentModel->delete($id);

    return redirect()->to(base_url('departments'))
        ->with('success', 'Department deleted successfully.');
    }
}