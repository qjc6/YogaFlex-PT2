<?php
require __DIR__ . '/header.php';
require __DIR__ . '/sidebar.php';
?>
<div class="col bg-light" style="min-width:0;">
    <div id="myBurger" class="p-3 d-lg-none text-white bg-dark">
        <a href="#" class="text-white text-decoration-none"
           data-bs-toggle="offcanvas" data-bs-target="#mySidebar" aria-controls="mySidebar">
            <i class="bi bi-list fs-4"></i>
            <h5 class="ms-2 d-inline">FlexFit Yoga</h5>
        </a>
    </div>
    <main class="p-4">
        <?= $content ?? '' ?>
    </main>
</div>
<?php require __DIR__ . '/footer.php'; ?>
