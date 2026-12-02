<?php

namespace App\Controllers;

use App\Models\AttendanceModel;
use App\Models\UserModel;

class Attendance extends BaseController
{
    public function index()
    {
    $attendanceModel = new AttendanceModel();
    $userModel = new UserModel();

    $users = $userModel->findAll();

    if (session()->get('role') === 'hr_manager') {

        $attendance = $attendanceModel
            ->where('date', date('Y-m-d'))
            ->findAll();

    } else {

        $attendance = $attendanceModel
            ->where('user_id', session()->get('user_id'))
            ->findAll();
    }

    return view('attendance/index', [
        'attendance' => $attendance,
        'users' => $users
    ]);
    }

    public function markPresent()
    {
        $attendanceModel = new AttendanceModel();

        $userId = session()->get('user_id');
        $today = date('Y-m-d');

        $existingAttendance = $attendanceModel
            ->where('user_id', $userId)
            ->where('date', $today)
            ->first();

        if (!$existingAttendance) {
            $attendanceModel->insert([
                'user_id' => $userId,
                'date' => $today,
                'status' => 'Present'
            ]);
        }

        return redirect()->to(base_url('attendance'));
    }
}