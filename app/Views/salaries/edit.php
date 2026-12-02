
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1>Edit Salary</h1>

<form class="form-card" action="<?= base_url('salaries/update/' . $salary['id']) ?>" method="post">

    <label>Salary</label>

    <input
        type="number"
        name="salary"
        value="<?= $salary['salary'] ?>"
        step="0.01"
        min="0"
        required
    >

    <button type="submit" class="btn btn-warning">
        Update Salary
    </button>

    <a class="btn btn-danger" href="<?= base_url('salaries') ?>">
        Cancel
    </a>

</form>

<?= $this->endSection() ?>

