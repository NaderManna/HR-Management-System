<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\DepartmentModel;
use App\Models\AttendanceModel;
use App\Models\SalaryModel;

class Dashboard extends BaseController
{
    public function index()
    {
    if (session()->get('role') !== 'hr_manager') {
        return view('dashboard/employee');
    }

    $userModel = new UserModel();
    $departmentModel = new DepartmentModel();
    $attendanceModel = new AttendanceModel();
    $salaryModel = new SalaryModel();

    $totalUsers = $userModel->countAll();
    $totalDepartments = $departmentModel->countAll();
    $totalAttendance = $attendanceModel->countAll();
    $totalSalaries = $salaryModel->countAll();

    return view('dashboard/index', [
        'totalUsers' => $totalUsers,
        'totalDepartments' => $totalDepartments,
        'totalAttendance' => $totalAttendance,
        'totalSalaries' => $totalSalaries
    ]);
    }
}