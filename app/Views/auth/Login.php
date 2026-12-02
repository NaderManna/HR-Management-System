
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="login-container">

    <h1>HR System</h1>

    <form action="<?= base_url('login') ?>" method="post">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>

        <input type="password" id="password" name="password" required>
        
        <button type="button" class="btn btn-primary" onclick="togglePassword()"> Show / Hide Password </button>

        <button type="submit" class="btn btn-primary">
            Login
        </button>

    </form>

</div>

<?= $this->endSection() ?>

