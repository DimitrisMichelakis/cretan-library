<?php require __DIR__ . '/includes/header.php'; ?>

    <main class="container flex-grow-1 py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <h1 class="title h2 mb-4">Επικοινωνία</h1>

                <form>
                    <div class="mb-3">
                        <label for="fullname" class="form-label">Ονοματεπώνυμο</label>

                        <input type="text"
                               class="form-control"
                               id="fullname"
                               name="fullname">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>

                        <input type="email"
                               class="form-control"
                               id="email"
                               name="email">
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Σύντομη περιγραφή</label>

                        <textarea class="form-control"
                                  id="message"
                                  name="message"
                                  rows="5"></textarea>
                    </div>

                    <button type="button" class="btn btn-primary" disabled>
                        Υποβολή
                    </button>
                </form>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
