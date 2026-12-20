<!DOCTYPE html>
<html lang="el">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Δημοτική Βιβλιοθήκη</title>

    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <script src="assets/js/bootstrap.bundle.min.js" defer></script>

    <?php if (!empty($showMap)): ?>
        <link rel="stylesheet" href="assets/vendor/leaflet/leaflet.css">
        <script src="assets/vendor/leaflet/leaflet.min.js" defer></script>
        <script src="assets/js/map.js" defer></script>
    <?php endif; ?>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-dark blue-bar" aria-label="Κύρια πλοήγηση">
        <div class="container-fluid flex-nowrap px-3 px-md-4 py-2">
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <button type="button"
                        class="navbar-toggler border-0 px-1 shadow-none"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#sidebar"
                        aria-controls="sidebar"
                        aria-label="Άνοιγμα μενού">

                    <span class="navbar-toggler-icon"></span>

                </button>

                <a href="index.php" class="navbar-brand fw-bold m-0">
                    Δημοτική Βιβλιοθήκη
                </a>
            </div>

            <div class="navbar-nav flex-row gap-2 gap-md-3 flex-shrink-0">
                <a href="login.php" class="nav-link text-white fw-semibold">Σύνδεση</a>
                <a href="register.php" class="nav-link text-white fw-semibold">Εγγραφή</a>
            </div>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start side-menu"
         tabindex="-1"
         id="sidebar"
         aria-labelledby="sidebar-title">
        <div class="offcanvas-header blue-bar text-white">
            <h2 class="offcanvas-title h5" id="sidebar-title">Μενού</h2>

            <button type="button"
                    class="btn-close btn-close-white shadow-none"
                    data-bs-dismiss="offcanvas"
                    aria-label="Κλείσιμο μενού"></button>
        </div>

        <div class="offcanvas-body p-0">
            <nav class="list-group list-group-flush" aria-label="Ενότητες ιστοσελίδας">
                <a href="index.php" class="list-group-item list-group-item-action py-3">Αρχική</a>

                <a href="books.php" class="list-group-item list-group-item-action py-3">Βιβλία</a>

                <a href="contact.php" class="list-group-item list-group-item-action py-3">Επικοινωνία</a>

                <a href="about.php" class="list-group-item list-group-item-action py-3">About</a>
            </nav>
        </div>
    </div>
