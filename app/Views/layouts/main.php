<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">

    <title><?= $title ?? 'HR System' ?></title>

    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">

    <script src="<?= base_url('js/script.js') ?>"></script>

</head>

<body>

    <?php if (session()->get('is_logged_in')): ?>

    <nav>

        <div class="nav-container">

            <div class="nav-brand">
                HR System
            </div>

            <div class="nav-links">

                <a href="<?= base_url('dashboard') ?>">
                    Dashboard
                </a>

                <?php if (session()->get('role') === 'hr_manager'): ?>

                    <a href="<?= base_url('users') ?>">
                        Users
                    </a>

                    <a href="<?= base_url('departments') ?>">
                        Departments
                    </a>

                <?php endif; ?>

                <a href="<?= base_url('attendance') ?>">
                    <?php if (session()->get('role') === 'hr_manager'): ?>
                        Attendance
                    <?php else: ?>
                        My Attendance
                    <?php endif; ?>
                </a>

                <a href="<?= base_url('salaries') ?>">
                    <?php if (session()->get('role') === 'hr_manager'): ?>
                        Salaries
                    <?php else: ?>
                        My Salary
                    <?php endif; ?>
                </a>

                <a href="<?= base_url('profile') ?>">
                    My Profile
                </a>

                <a href="<?= base_url('logout') ?>">
                    Logout
                </a>

            </div>

        </div>

    </nav>

<?php endif; ?>
    
    <div class="container">

        <?= $this->renderSection('content') ?>

    </div>

    <footer>

    <div class="footer-container">

        <div>
            <strong>HR System</strong>
            <span>© 2026</span>
        </div>

        <div>
            Built with CodeIgniter 4 & MySQL
        </div>

        <div>
            Version 1.0
        </div>

    </div>

</footer>

</body>

</html>