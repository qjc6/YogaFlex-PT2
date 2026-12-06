<div id="mySidebar" class="col-auto bg-dark text-white offcanvas-lg offcanvas-start"
     style="width:260px; min-height:100vh; flex-shrink:0;">
    <div class="p-4">
        <a href="<?= BASE_URL ?>" class="navbar-brand text-white text-decoration-none">
            <h5 class="mb-0">FlexFit Yoga</h5>
        </a>
        <hr class="my-4">
        <ul class="mynav nav nav-pills flex-column">
            <li class="nav-item mb-3 mt-2">
                <a href="<?= BASE_URL ?>" class="text-decoration-none text-white">
                    <i class="bi bi-house-fill me-2"></i> Home
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>productcontroller/index" class="text-decoration-none text-white">
                    <i class="bi bi-bag-fill me-2"></i> Products
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>customercontroller/index" class="text-decoration-none text-white">
                    <i class="bi bi-people-fill me-2"></i> Customers
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>staffcontroller/index" class="text-decoration-none text-white">
                    <i class="bi bi-person-badge-fill me-2"></i> Staffs
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>ordercontroller/index" class="text-decoration-none text-white">
                    <i class="bi bi-cart-fill me-2"></i> Orders
                </a>
            </li>
        </ul>
        <hr class="my-4">
        <div class="d-flex align-items-center">
            <div class="rounded-circle bg-secondary text-center me-2"
                 style="width:50px;height:50px;line-height:50px;flex-shrink:0;">
                <i class="bi bi-person-fill text-white fs-4"></i>
            </div>
            <div>
                <h6 class="mb-0 text-white">Admin</h6>
                <small class="text-white-50">admin@flexfit.com</small>
            </div>
        </div>
    </div>
</div>
