<?php
$showMap = true;
require __DIR__ . '/includes/header.php';
?>

    <main class="flex-grow-1">
        
        <section aria-label="Δημοτική Βιβλιοθήκη">
            <img src="assets/images/library.webp"                                 
                 class="cover-photo w-100"
                 alt="Το κτίριο της Δημοτικής Βιβλιοθήκης">
        </section>

        
        <section class="container text-center py-4 py-md-5">
            <h1 class="title h2 mb-3">
                Καλωσήρθατε στην Δημοτική Βιβλιοθήκη
            </h1>

            <p class="welcome-text mx-auto mb-0">
                Ένας χώρος γνώσης και πολιτισμού, ανοιχτός σε όλους.
                Ανακαλύψτε τη συλλογή μας, γνωρίστε τις υπηρεσίες μας
                και απολαύστε το διάβασμα.
            </p>
        </section>

       
        <section class="container text-center pb-5">
            <h2 class="title h4 mb-3">Οι χώροι μας</h2>

            <div class="row row-cols-2 row-cols-md-4 g-2">
                <div class="col">
                    <img src="assets/images/library_ph1.webp"
                         class="d-block w-100 gallery-photo"
                         alt="Εξωτερικός χώρος ανάγνωσης">
                </div>

                <div class="col">
                    <img src="assets/images/library_ph2.webp"
                         class="d-block w-100 gallery-photo"
                         alt="Ήσυχο αναγνωστήριο">
                </div>

                <div class="col">
                    <img src="assets/images/library_ph3.webp"
                         class="d-block w-100 gallery-photo"
                         alt="Κεντρική αίθουσα μελέτης">
                </div>

                <div class="col">
                    <img src="assets/images/library_ph4.webp"
                         class="d-block w-100 gallery-photo"
                         alt="Συλλογή βιβλίων">
                </div>
            </div>
        </section>

        
        <section class="container pb-5">
            <h2 class="title h4 text-center mb-4">Οι υπηρεσίες μας</h2>

            <div class="row row-cols-1 row-cols-md-3 g-3">
                <div class="col">
                    <div class="card h-100 rounded-0 p-3">
                        <h3 class="title h5 mb-0">Κατάλογος βιβλίων</h3>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 rounded-0 p-3">
                        <h3 class="title h5 mb-0">Κρατήσεις</h3>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 rounded-0 p-3">
                        <h3 class="title h5 mb-0">Δανεισμοί</h3>
                    </div>
                </div>
            </div>
        </section>

      
        <section class="py-4">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-5">
                        <h2 class="title h4 mb-3">Ωράριο λειτουργίας</h2>

                        <table class="table border align-middle">
                            <tbody>
                                <tr>
                                    <th scope="row" class="fw-normal">Δευτέρα - Παρασκευή</th>
                                    <td class="text-end text-nowrap">09:00 - 19:00</td>
                                </tr>

                                <tr>
                                    <th scope="row" class="fw-normal">Σάββατο</th>
                                    <td class="text-end text-nowrap">09:00 - 14:00</td>
                                </tr>

                                <tr>
                                    <th scope="row" class="fw-normal">Κυριακή</th>
                                    <td class="text-end">Κλειστά</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-md-7">
                        <h2 class="title h4 mb-3">Τοποθεσία</h2>

                        <div id="map" class="border" aria-label="Χάρτης τοποθεσίας"></div>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; 
  ?>
