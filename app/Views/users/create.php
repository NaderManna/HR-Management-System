
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1>Add User</h1>

<?php if (session()->getFlashdata('errors')): ?>

    <div class="alert-error">

        <?php foreach (session()->getFlashdata('errors') as $error): ?>

            <div><?= $error ?></div>

        <?php endforeach; ?>

    </div>

<?php endif; ?>

<form class="form-card" action="<?= base_url('users/store') ?>" method="post" enctype="multipart/form-data">

    <label>First Name</label>
    <input type="text" name="first_name" required>

    <label>Last Name</label>
    <input type="text" name="last_name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Role</label>
    <select name="role" required>
        <option value="employee">Employee</option>
        <option value="hr_manager">HR Manager</option>
    </select>

    <label>Position</label>
    <input type="text" name="position" required>

    <label>Department</label>
    <select name="department_id" required>

        <?php foreach ($departments as $department): ?>

            <option value="<?= $department['id'] ?>">
                <?= $department['name'] ?>
            </option>

        <?php endforeach; ?>

    </select>

    <label>Profile Image</label>

    <input
    type="file"
    name="profile_image"
    accept="image/png, image/jpeg, image/jpg"
    >

    <button type="submit" class="btn btn-success">
        Create User
    </button>

    <a class="btn btn-danger" href="<?= base_url('users') ?>">
        Cancel
    </a>

</form>

<?= $this->endSection() ?>



