<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

    <h1>Users</h1>

    <?php if (session()->get('role') === 'hr_manager'): ?>

        <a class="btn btn-primary" href="<?= base_url('users/create') ?>">
        Add User
        </a>

        <br><br>

    <?php endif; ?>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Username</th>
            <th>Position</th>
            <th>Department</th>

            <?php if (session()->get('role') === 'hr_manager'): ?>
                <th>Actions</th>
            <?php endif; ?>

        </tr>

        <?php foreach ($users as $user): ?>

            <tr>

                <td><?= $user['id'] ?></td>

                <td><?= $user['first_name'] ?></td>

                <td><?= $user['last_name'] ?></td>

                <td><?= $user['email'] ?></td>

                <td><?= $user['username'] ?></td>

                <td><?= $user['position'] ?></td>

                <td>

                    <?php foreach ($departments as $department): ?>

                        <?php if ($user['department_id'] == $department['id']): ?>

                            <?= $department['name'] ?>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </td>

                <?php if (session()->get('role') === 'hr_manager'): ?>

                    <td>

                       
                        <a class="btn btn-warning" href="<?= base_url('users/edit/' . $user['id']) ?>">
                        Edit
                        </a>

                        <a class="btn btn-danger" href="<?= base_url('users/delete/' . $user['id']) ?>" onclick="return confirmDelete()">
                        Delete
                        </a>
                    
                    </td>

                <?php endif; ?>

            </tr>

        <?php endforeach; ?>

    </table>

    <?= $this->endSection() ?>

