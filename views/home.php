<?php
ob_start();
?>
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Welcome to FlexFit Yoga</h2>
        <p class="text-muted mb-0">Your Yoga Leggings Store Management System</p>
    </div>
</div>
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center g-4">
            <div class="col-md-7">
                <h3>Move Freely. Feel Confident.</h3>
                <p>Discover comfortable, flexible and stylish yoga leggings designed to support every movement. Manage your products, customers, staff and orders in one place.</p>
                <a href="products.php" class="btn btn-primary"><i class="bi bi-bag me-1"></i>Manage Products</a>
            </div>
            <div class="col-md-5">
                <img src="https://images.unsplash.com/photo-1506629905607-d9a7a7e3d8e4?auto=format&fit=crop&w=900&q=80" class="img-fluid rounded" alt="Activewear yoga leggings">
            </div>
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body"><i class="bi bi-bag fs-2 text-primary"></i>
                <h5 class="mt-2">Products</h5>
                <p class="text-muted mb-2">Yoga leggings collection</p><a href="products.php">View Products</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body"><i class="bi bi-people fs-2 text-primary"></i>
                <h5 class="mt-2">Customers</h5>
                <p class="text-muted mb-2">Customer information</p><a href="customers.php">View Customers</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body"><i class="bi bi-person-badge fs-2 text-primary"></i>
                <h5 class="mt-2">Staffs</h5>
                <p class="text-muted mb-2">Staff information</p><a href="staffs.php">View Staffs</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body"><i class="bi bi-cart fs-2 text-primary"></i>
                <h5 class="mt-2">Orders</h5>
                <p class="text-muted mb-2">Customer purchases</p><a href="orders.php">View Orders</a>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once 'layout.php';
?>