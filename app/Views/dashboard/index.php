<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h1>HR Dashboard</h1>

<hr>

<h2>System Statistics</h2>

<div class="dashboard-grid">

    <div class="dashboard-card">
        <h3>Total Employees</h3>
        <p><?= $totalUsers ?></p>
    </div>

    <div class="dashboard-card">
        <h3>Total Departments</h3>
        <p><?= $totalDepartments ?></p>
    </div>

    <div class="dashboard-card">
        <h3>Total Attendance</h3>
        <p><?= $totalAttendance ?></p>
    </div>

    <div class="dashboard-card">
        <h3>Total Salaries</h3>
        <p><?= $totalSalaries ?></p>
    </div>

</div>

<?= $this->endSection() ?>