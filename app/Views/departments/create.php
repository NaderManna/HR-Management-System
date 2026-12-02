
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1>Add Department</h1>

<form class="form-card" action="<?= base_url('departments/store') ?>" method="post">

    <label>Department Name</label>
    <input type="text" name="name" required>

    <button type="submit" class="btn btn-success">
        Create Department
    </button>

    <a class="btn btn-danger" href="<?= base_url('departments') ?>">
        Cancel
    </a>

</form>

<?= $this->endSection() ?>

