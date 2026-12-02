<?php

namespace App\Controllers;

use App\Models\SalaryModel;
use App\Models\UserModel;

class Salaries extends BaseController
{
    public function index()
    {
        $salaryModel = new SalaryModel();
        $userModel = new UserModel();

        $users = $userModel->findAll();

        if (session()->get('role') === 'hr_manager') {
            $salaries = $salaryModel->findAll();
        } else {
            $salaries = $salaryModel
                ->where('user_id', session()->get('user_id'))
                ->findAll();
        }

        return view('salaries/index', [
            'salaries' => $salaries,
            'users' => $users
        ]);
    }

    public function create()
    {
    $userModel = new UserModel();
    $salaryModel = new SalaryModel();

    $users = $userModel->findAll();
    $salaries = $salaryModel->findAll();

    return view('salaries/create', [
        'users' => $users,
        'salaries' => $salaries
    ]);
    } 
    
    public function store()
    {
    $salaryModel = new SalaryModel();

    $data = [
        'user_id' => $this->request->getPost('user_id'),
        'salary' => $this->request->getPost('salary')
    ];

    $salaryModel->insert($data);

    return redirect()->to(base_url('salaries'));
    }

    public function edit($id)
    {
    $salaryModel = new SalaryModel();
    $userModel = new UserModel();

    $salary = $salaryModel->find($id);
    $users = $userModel->findAll();

    return view('salaries/edit', [
        'salary' => $salary,
        'users' => $users
    ]);
    }

    public function update($id)
    {
    $salaryModel = new SalaryModel();

    $data = [       
        'salary' => $this->request->getPost('salary')
    ];

    $salaryModel->update($id, $data);

    return redirect()->to(base_url('salaries'));
    }
}