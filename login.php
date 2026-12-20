<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$registered = $_SESSION['registration_complete'] ?? false;
unset($_SESSION['registration_complete']);
$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim(formValue('email')));
    $password = formValue('password');
    $validEmail = strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL);
    $validPassword = $password !== '' && strlen($password) <= 72 && !str_contains($password, "\0");
    $error = 'Το email ή ο κωδικός πρόσβασης είναι λανθασμένα.';

    if (!validFormToken()) {
        $error = 'Η φόρμα έληξε. Δοκίμασε ξανά.';
    } elseif ($validEmail && $validPassword) {
        try {
            $database = connectDatabase();
            $statement = $database->prepare('SELECT id, username, password_hash, role_id FROM users WHERE email = ?');
            $statement->execute([$email]);
            $user = $statement->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password_hash'])) {
                // Μετά τη σύνδεση δίνουμε νέο αναγνωριστικό στο session.
                session_regenerate_id(true);
                $_SESSION = [
                    'user_id' => (int) $user['id'],
                    'username' => $user['username'],
                    'role_id' => (int) $user['role_id']
                ];
                header('Location: dashboard.php', true, 303);
                exit;
            }

        } catch (PDOException $exception) {
            $error = 'Η σύνδεση δεν είναι διαθέσιμη αυτή τη στιγμή.';
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

    <main class="container flex-grow-1 py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <h1 class="title h2 mb-4">Σύνδεση</h1>

                <?php if ($registered): ?>
                    <p class="alert alert-success" role="status">Η εγγραφή ολοκληρώθηκε. Μπορείς να συνδεθείς.</p>
                <?php endif; ?>

                <?php if ($error !== ''): ?>
                    <p class="alert alert-danger" role="alert"><?= escapeHtml($error) ?></p>
                <?php endif; ?>

                <form method="post">
                    <input type="hidden" name="form_token" value="<?= formToken() ?>">

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                               autocomplete="username" maxlength="254" value="<?= escapeHtml($email) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Κωδικός πρόσβασης</label>
                        <input type="password" name="password" id="password" class="form-control"
                               autocomplete="current-password" maxlength="72" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Σύνδεση</button>
                </form>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
