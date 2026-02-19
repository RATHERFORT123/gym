<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gymnasium Legend 1986 - Setup Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

<div class="card shadow p-4" style="max-width: 400px; width: 100%;">
    <h3 class="text-center mb-4">Setup Password</h3>

    <?php if (isset($data['error'])): ?>
        <div class="alert alert-danger"><?= $data['error'] ?></div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/auth/completeRegistration" method="POST">
        <?php if (!empty($data['email'])): ?>
            <input type="hidden" name="email" value="<?= htmlspecialchars($data['email']) ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label for="password" class="form-label">New Password</label>
            <input type="password" name="password" id="password" placeholder="Enter Password" class="form-control" required minlength="6">
        </div>
        <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirm Password</label>
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" class="form-control" required minlength="6">
        </div>
        <button type="submit" class="btn btn-primary w-100">Complete Registration</button>
    </form>
</div>

</body>
</html>