<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>


    <?php if (session()->get('role') === 'hr_manager'): ?>
    <h1>Salaries</h1>
    <?php else: ?>
    <h1>My Salary</h1>
    <?php endif; ?>

    <?php if (session()->get('role') === 'hr_manager'): ?>

    <div class="page-actions">

        <a class="btn btn-primary" href="<?= base_url('salaries/create') ?>">
         Add Salary
        </a>

    </div>

    <?php endif; ?>

    <table border="1" cellpadding="10">

        <tr>
            <?php if (session()->get('role') === 'hr_manager'): ?>
            <th>ID</th>
            <?php endif; ?>
            <th>Employee</th>
            <th>Salary</th>
            <?php if (session()->get('role') === 'hr_manager'): ?>
            <th>Actions</th>
            <?php endif; ?>
        </tr>

        <?php foreach ($salaries as $salary): ?>

            <tr>

                <?php if (session()->get('role') === 'hr_manager'): ?>
                <td><?= $salary['id'] ?></td>
                <?php endif; ?>

                <td>
                    <?php foreach ($users as $user): ?>
                        <?php if ($salary['user_id'] == $user['id']): ?>
                            <?= $user['first_name'] . ' ' . $user['last_name'] ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </td>

                <td>
                    <?= $salary['salary'] ?>
                </td>
                
                <?php if (session()->get('role') === 'hr_manager'): ?>
                <td>
                <a class="btn btn-warning" href="<?= base_url('salaries/edit/' . $salary['id']) ?>">
                Edit
                </a>
                </td>
                <?php endif; ?>
            </tr>

        <?php endforeach; ?>

    </table>

<?= $this->endSection() ?>