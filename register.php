<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$username = '';
$email = '';
$role = '';
$error = '';
$roleCodes = ['member' => 'MEMB2026', 'librarian' => 'LIBR2026'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(formValue('username'));
    $email = strtolower(trim(formValue('email')));
    $password = formValue('password');
    $role = formValue('role');
    $code = trim(formValue('code'));
    $correctCode = $roleCodes[$role] ?? '';

    $validUsername = $username !== '' && mb_check_encoding($username, 'UTF-8') && mb_strlen($username) <= 60;
    $validEmail = strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL);
    $validPassword = mb_check_encoding($password, 'UTF-8')
        && mb_strlen($password) >= 8
        && strlen($password) <= 72
        && !str_contains($password, "\0");

    if (!validFormToken()) {
        $error = 'Η φόρμα έληξε. Δοκίμασε ξανά.';
    } elseif (!$validUsername) {
        $error = 'Συμπλήρωσε όνομα χρήστη έως 60 χαρακτήρες.';
    } elseif (!$validEmail) {
        $error = 'Συμπλήρωσε έγκυρο email.';
    } elseif (!$validPassword) {
        $error = 'Χρησιμοποίησε κωδικό τουλάχιστον 8 χαρακτήρων ';
    } elseif ($correctCode === '' || !hash_equals($correctCode, $code)) {
        $error = 'Ο ειδικός κωδικός εγγραφής δεν αντιστοιχεί στον ρόλο που επέλεξες.';
    } else {
        try {
            $database = connectDatabase();
            $statement = $database->prepare(
                'INSERT INTO users (username, email, password_hash, role_id)
                 SELECT ?, ?, ?, id FROM roles WHERE name = ?'
            );
            // Στη βάση αποθηκεύεται μόνο το hash του κωδικού.
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $statement->execute([$username, $email, $passwordHash, $role]);

            if ($statement->rowCount() === 1) {
                $_SESSION['registration_complete'] = true;
                header('Location: login.php', true, 303);
                exit;
            }

            $error = 'Η εγγραφή δεν είναι διαθέσιμη αυτή τη στιγμή.';
        } catch (PDOException $exception) {
            $error = ($exception->errorInfo[1] ?? null) === 1062
                ? 'Υπάρχει ήδη λογαριασμός με αυτό το email.'
                : 'Η εγγραφή δεν είναι διαθέσιμη αυτή τη στιγμή.';
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

    <main class="container flex-grow-1 py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <h1 class="title h2 mb-4">Εγγραφή</h1>

                <?php if ($error !== ''): ?>
                    <p class="alert alert-danger" role="alert"><?= escapeHtml($error) ?></p>
                <?php endif; ?>

                <form method="post" id="register-form">
                    <input type="hidden" name="form_token" value="<?= formToken() ?>">

                    <div class="mb-3">
                        <label for="username" class="form-label">Όνομα χρήστη</label>
                        <input type="text" name="username" id="username" class="form-control"
                               autocomplete="username" maxlength="60" value="<?= escapeHtml($username) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                               autocomplete="email" maxlength="254" value="<?= escapeHtml($email) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Κωδικός πρόσβασης</label>
                        <input type="password" name="password" id="password" class="form-control"
                               autocomplete="new-password" minlength="8" maxlength="72" required>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Ρόλος</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="">Επίλεξε ρόλο</option>
                            <option value="member" <?= $role === 'member' ? 'selected' : '' ?>>Μέλος</option>
                            <option value="librarian" <?= $role === 'librarian' ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="code" class="form-label">Ειδικός κωδικός εγγραφής</label>
                        <input type="text" name="code" id="code" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Εγγραφή</button>
                </form>
            </div>
        </div>
    </main>

    <script src="assets/js/register.js" defer></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
