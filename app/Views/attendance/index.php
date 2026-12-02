<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

    <?php if (session()->get('role') === 'hr_manager'): ?>
    <h1>Attendance</h1>
    <?php else: ?>
    <h1>My Attendance</h1>
    <?php endif; ?>

    <form class="attendance-action" action="<?= base_url('attendance/mark-present') ?>" method="post">
    <button type="submit" class="btn btn-success">
        Mark Present Today
    </button>
    </form>

    <br>

    <table border="1" cellpadding="10">
    <tr>
        <?php if (session()->get('role') === 'hr_manager'): ?>
        <th>ID</th>
        <?php endif; ?>
        <th>Employee</th>
        <th>Date</th>
        <th>Status</th>
    </tr>

    <?php if (session()->get('role') === 'hr_manager'): ?>

        <?php foreach ($users as $user): ?>

            <?php
            $userAttendance = null;

            foreach ($attendance as $record) {
                if ($record['user_id'] == $user['id']) {
                    $userAttendance = $record;
                    break;
                }
            }
            ?>

            <tr>
                <td><?= $user['id'] ?></td>

                <td>
                    <?= $user['first_name'] . ' ' . $user['last_name'] ?>
                </td>

                <td>
                    <?= date('Y-m-d') ?>
                </td>

                <td>
                    <?php if ($userAttendance): ?>
                        <?= $userAttendance['status'] ?>
                    <?php else: ?>
                        Not Marked
                    <?php endif; ?>
                </td>
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <?php foreach ($attendance as $record): ?>

            <tr>

            <td>
            <?php foreach ($users as $user): ?>
            <?php if ($record['user_id'] == $user['id']): ?>
                <?= $user['first_name'] . ' ' . $user['last_name'] ?>
            <?php endif; ?>
            <?php endforeach; ?>
            </td>

            <td><?= $record['date'] ?></td>

            <td><?= $record['status'] ?></td>

            </tr>

        <?php endforeach; ?>

    <?php endif; ?>

</table>

<?= $this->endSection() ?>