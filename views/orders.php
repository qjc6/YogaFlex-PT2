<?php
$orders = $orders ?? [];
$customers = $customers ?? [];
$staffs = $staffs ?? [];
$aorder = $aorder ?? null;
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
ob_start();
?>
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Orders</h2>
        <p class="text-muted mb-0">Manage and track customer orders</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0"><i class="bi bi-pencil-square text-primary me-2"></i>Order Form</h5>
                <small class="text-muted">Fill in the details of an order</small>
            </div>
            <div class="col-auto"><span class="badge bg-primary">* Required fields</span></div>
        </div>
        <hr>
        <form action="<?= BASE_URL ?>ordercontroller/<?= $aorder ? 'update' : 'save' ?>" method="post">
            <?php if ($aorder): ?>
                <input type="hidden" name="order_num" value="<?= $e($aorder['fld_order_num']) ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="order_date" class="form-label">Order Date *</label>
                    <input name="order_date" id="order_date" type="date" class="form-control"
                           value="<?= $e($aorder['fld_order_date'] ?? date('Y-m-d')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="staff_num" class="form-label">Staff *</label>
                    <select name="staff_num" id="staff_num" class="form-select" required>
                        <option value="">Select Staff</option>
                        <?php foreach ($staffs as $staff): ?>
                            <option value="<?= $e($staff['fld_staff_num']) ?>"
                                <?= ($aorder['fld_staff_num'] ?? '') == $staff['fld_staff_num'] ? 'selected' : '' ?>>
                                <?= $e($staff['fld_staff_name']) ?> (<?= $e($staff['fld_staff_num']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="customer_num" class="form-label">Customer *</label>
                    <select name="customer_num" id="customer_num" class="form-select" required>
                        <option value="">Select Customer</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= $e($customer['fld_customer_num']) ?>"
                                <?= ($aorder['fld_customer_num'] ?? '') == $customer['fld_customer_num'] ? 'selected' : '' ?>>
                                <?= $e($customer['fld_customer_name']) ?> (<?= $e($customer['fld_customer_num']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <hr class="mt-4 mb-3">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i><?= $aorder ? 'Update' : 'Create' ?>
            </button>
            <?php if ($aorder): ?>
                <a href="<?= BASE_URL ?>ordercontroller/index" class="btn btn-secondary">Cancel</a>
            <?php else: ?>
                <button type="reset" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise me-1"></i>Clear</button>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0"><i class="bi bi-table text-primary me-2"></i>Order List</h5>
                <small class="text-muted">View and manage all orders</small>
            </div>
            <div class="col-auto"><span class="badge bg-success">Total: <?= count($orders) ?> items</span></div>
        </div>
        <hr>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr><th>Order ID</th><th>Order Date</th><th>Staff</th><th>Customer</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php if ($orders): foreach ($orders as $item): ?>
                    <tr>
                        <td><?= $e($item['fld_order_num']) ?></td>
                        <td><?= $e($item['fld_order_date']) ?></td>
                        <td><?= $e($item['fld_staff_name'] ?? '') ?></td>
                        <td><?= $e($item['fld_customer_name'] ?? '') ?></td>
                        <td class="text-nowrap">
                            <a href="<?= BASE_URL ?>orderdetailcontroller/index/<?= rawurlencode((string)$item['fld_order_num']) ?>"
                               class="btn btn-sm btn-info text-white" title="Order details"><i class="bi bi-list"></i></a>
                            <a href="<?= BASE_URL ?>ordercontroller/invoice/<?= rawurlencode((string)$item['fld_order_num']) ?>"
                               class="btn btn-sm btn-success" title="View invoice"><i class="bi bi-receipt"></i></a>
                            <a href="<?= BASE_URL ?>ordercontroller/edit/<?= rawurlencode((string)$item['fld_order_num']) ?>"
                               class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="<?= BASE_URL ?>ordercontroller/delete/<?= rawurlencode((string)$item['fld_order_num']) ?>"
                                  method="post" class="d-inline"
                                  onsubmit="return confirm('Delete this order and its details?');">
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5" class="text-center text-muted">No orders found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
