
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1>Add Salary</h1>

<form class="form-card" action="<?= base_url('salaries/store') ?>" method="post">

    <label>Employee</label>

    <select name="user_id" required>

        <?php foreach ($users as $user): ?>

            <?php
            $hasSalary = false;

            foreach ($salaries as $salary) {

                if ($salary['user_id'] == $user['id']) {
                    $hasSalary = true;
                    break;
                }

            }
            ?>

            <?php if (!$hasSalary): ?>

                <option value="<?= $user['id'] ?>">
                    <?= $user['first_name'] . ' ' . $user['last_name'] ?>
                </option>

            <?php endif; ?>

        <?php endforeach; ?>

    </select>

    <label>Salary</label>

    <input
        type="number"
        name="salary"
        step="0.01"
        min="0"
        required
    >

    <button type="submit" class="btn btn-success">
        Create Salary
    </button>

    <a class="btn btn-danger" href="<?= base_url('salaries') ?>">
        Cancel
    </a>

</form>

<?= $this->endSection() ?>

