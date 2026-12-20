<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$menus = [
    'member' => [
        'catalog' => 'Κατάλογος βιβλίων',
        'my-reservations' => 'Οι κρατήσεις μου',
        'my-loans' => 'Οι δανεισμοί μου'
    ],
    'librarian' => [
        'manage-books' => 'Διαχείριση βιβλίων',
        'manage-reservations' => 'Διαχείριση κρατήσεων',
        'manage-loans' => 'Διαχείριση δανεισμών'
    ]
];

// Διαβάζουμε τον ρόλο του συνδεδεμένου χρήστη από τη βάση.
try {
    $database = connectDatabase();
    $statement = $database->prepare(
        'SELECT roles.name
         FROM users
         JOIN roles ON roles.id = users.role_id
         WHERE users.id = ?'
    );
    $statement->execute([$_SESSION['user_id']]);
    $role = $statement->fetchColumn();
} catch (PDOException $exception) {
    http_response_code(503);
    exit('Ο λογαριασμός δεν είναι διαθέσιμος αυτή τη στιγμή.');
}

if (!isset($menus[$role])) {
    http_response_code(403);
    exit('Forbidden Action');
}

$menu = $menus[$role];
$page = $_GET['page'] ?? null;

// Ελέγχουμε τον ρόλο ακόμη κι όταν η διεύθυνση ανοίγει απευθείας.
if ($page !== null && (!is_string($page) || !isset($menu[$page]))) {
    http_response_code(403);
    exit('Forbidden Action');
}

$title = $page === null ? 'Ο λογαριασμός μου' : $menu[$page];
require __DIR__ . '/includes/header.php';
?>

    <main class="container flex-grow-1 py-5">
        <h1 class="title h2"><?= escapeHtml($title) ?></h1>

        <?php if ($page === null): ?>
            <p>Καλωσήρθες, <?= escapeHtml($_SESSION['username']) ?>.</p>

            <nav class="list-group mb-4" aria-label="Μενού λογαριασμού">
                <?php foreach ($menu as $key => $label): ?>
                    <a class="list-group-item list-group-item-action" href="dashboard.php?page=<?= escapeHtml($key) ?>">
                        <?= escapeHtml($label) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <form method="post" action="logout.php">
                <input type="hidden" name="form_token" value="<?= formToken() ?>">
                <button type="submit" class="btn btn-primary">Αποσύνδεση</button>
            </form>
        <?php endif; ?>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
