<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<body>

    <h1>Departments</h1>

    <?php if (session()->getFlashdata('error')): ?>

    <div class="alert-error">
        <?= session()->getFlashdata('error') ?>
    </div>

    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>

    <div class="alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>

    <?php endif; ?>

    <div class="page-actions">

    <a class="btn btn-primary" href="<?= base_url('departments/create') ?>">
     Add Department
    </a>

    </div>

    <br><br>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($departments as $department): ?>

            <tr>

                <td><?= $department['id'] ?></td>

                <td><?= $department['name'] ?></td>

                <td>
                    <a class="btn btn-danger" href="<?= base_url('departments/delete/' . $department['id']) ?>" onclick="return confirmDelete()">
                    Delete
                    </a>
                </td>

            </tr>

        <?php endforeach; ?>

    </table>

<?= $this->endSection() ?>