
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1>Edit User</h1>

<?php if (session()->getFlashdata('errors')): ?>

    <div class="alert-error">

        <?php foreach (session()->getFlashdata('errors') as $error): ?>

            <div><?= $error ?></div>

        <?php endforeach; ?>

    </div>

<?php endif; ?>

<form class="form-card" action="<?= base_url('users/update/' . $user['id']) ?>" method="post" enctype="multipart/form-data">

    <label>First Name</label>
    <input type="text" name="first_name" value="<?= $user['first_name'] ?>" required>

    <label>Last Name</label>
    <input type="text" name="last_name" value="<?= $user['last_name'] ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= $user['email'] ?>" required>

    <label>Username</label>
    <input type="text" name="username" value="<?= $user['username'] ?>" required>

    <label>Position</label>
    <input type="text" name="position" value="<?= $user['position'] ?>" required>

    <label>Department</label>
    <select name="department_id" required>

        <?php foreach ($departments as $department): ?>

            <option value="<?= $department['id'] ?>"
                <?= $user['department_id'] == $department['id'] ? 'selected' : '' ?>>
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

    <label>Role</label>
    <select name="role" required>

        <option value="employee"
            <?= $user['role'] == 'employee' ? 'selected' : '' ?>>
            Employee
        </option>

        <option value="hr_manager"
            <?= $user['role'] == 'hr_manager' ? 'selected' : '' ?>>
            HR Manager
        </option>

    </select>

    <button type="submit" class="btn btn-warning">
        Update User
    </button>

    <a class="btn btn-danger" href="<?= base_url('users') ?>">
        Cancel
    </a>

</form>

<?= $this->endSection() ?>

