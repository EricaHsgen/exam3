<?php session_start(); ?>

<h2>Register</h2>

<?php if (!empty($register_error)): ?>
    <div class="alert alert-danger"></div>
<?php endif; ?>

<?php
    if($_POST){
        $username = trim(filter_input(INPUT_POST, 'username'));
        $password = trim(filter_input(INPUT_POST, 'password'));
        $fullName = trim(filter_input(INPUT_POST, 'full_name'));

        $hash = password_hash($password, PASSWORD_DEFAULT);

        user_create($username, $fullName, $hash);

        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $view = 'list';
    }
?>


<form method="POST">
    <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm_password" class="form-control">
    </div>

    <input type="hidden" name="action" value="register">
    <button class="btn btn-primary">Create Account</button>
</form>