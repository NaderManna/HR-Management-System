<?= $this->extend('layouts/main') ?> 
<?= $this->section('content') ?> 
<h1>My Profile</h1> 


<?php
$profileImage = !empty($user['profile_image'])
    ? base_url('uploads/profiles/' . $user['profile_image'])
    : base_url('images/default-profile.jpg');
?>

<img class="profile-image" src="<?= $profileImage ?>" alt="Profile Image">

<div class="profile-card"> 
    <div class="profile-row"> 
        <strong>First Name</strong> <span>
            <?= $user['first_name'] ?></span> 
        </div> 
        <div class="profile-row"> 
            <strong>Last Name</strong> 
            <span><?= $user['last_name'] ?></span> 
        </div> 
        <div class="profile-row"> 
            <strong>Email</strong> 
            <span><?= $user['email'] ?></span> 
        </div> 
        <div class="profile-row"> 
            <strong>Username</strong> 
            <span><?= $user['username'] ?></span> 
        </div> <div class="profile-row"> 
            <strong>Position</strong> 
            <span><?= $user['position'] ?></span> 
        </div> 
        <div class="profile-row"> 
            <strong>Department</strong> 
            <span><?= $department['name'] ?>
        </span> 
    </div> 
</div> 
<?= $this->endSection() ?>