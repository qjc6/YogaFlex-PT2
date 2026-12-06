<?php
$order = $order ?? [];
$details = $details ?? [];
$products = $products ?? [];
$adetail = $adetail ?? null;
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$orderNum = (string)($order['fld_order_num'] ?? '');
$grandTotal = 0.0;
foreach ($details as $line) {
    $grandTotal += (float)$line['fld_product_price'] * (int)$line['fld_order_detail_quantity'];
}
ob_start();
?>
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Order Details</h2>
        <p class="text-muted mb-0">Order #<?= $e($orderNum) ?></p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><strong>Order Date</strong><br><?= $e($order['fld_order_date'] ?? '') ?></div>
            <div class="col-md-4"><strong>Staff</strong><br><?= $e($order['fld_staff_name'] ?? '') ?></div>
            <div class="col-md-4"><strong>Customer</strong><br><?= $e($order['fld_customer_name'] ?? '') ?></div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="mb-3"><i class="bi bi-cart-plus text-primary me-2"></i><?= $adetail ? 'Edit Order Product' : 'Add Product' ?></h5>
        <hr>
        <form action="<?= BASE_URL ?>orderdetailcontroller/<?= $adetail ? 'update' : 'save' ?>" method="post">
            <input type="hidden" name="order_num" value="<?= $e($orderNum) ?>">
            <?php if ($adetail): ?>
                <input type="hidden" name="detail_num" value="<?= $e($adetail['fld_order_detail_num']) ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="product_num" class="form-label">Product *</label>
                    <select name="product_num" id="product_num" class="form-select" required>
                        <option value="">Select Product</option>
                        <?php foreach ($products as $product): ?>
                            <option value="<?= $e($product['fld_product_num']) ?>"
                                <?= ($adetail['fld_product_num'] ?? '') == $product['fld_product_num'] ? 'selected' : '' ?>>
                                <?= $e($product['fld_product_name']) ?> — RM <?= number_format((float)$product['fld_product_price'],2) ?>
                                (Stock: <?= $e($product['fld_product_quantity']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="quantity" class="form-label">Quantity *</label>
                    <input name="quantity" id="quantity" type="number" class="form-control"
                           min="1" value="<?= $e($adetail['fld_order_detail_quantity'] ?? 1) ?>" required>
                </div>
            </div>
            <hr class="mt-4 mb-3">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i><?= $adetail ? 'Update Product' : 'Add Product' ?>
            </button>
            <?php if ($adetail): ?>
                <a href="<?= BASE_URL ?>orderdetailcontroller/index/<?= rawurlencode($orderNum) ?>" class="btn btn-secondary">Cancel</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>ordercontroller/index" class="btn btn-secondary">Back to Orders</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="mb-0"><i class="bi bi-table text-primary me-2"></i>Products in Order</h5>
            <a href="<?= BASE_URL ?>ordercontroller/invoice/<?= rawurlencode($orderNum) ?>" class="btn btn-success">
                <i class="bi bi-receipt me-1"></i>View Invoice
            </a>
        </div>
        <hr>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr><th>Product</th><th>Unit Price</th><th>Quantity</th><th>Total</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php if ($details): foreach ($details as $line):
                    $lineTotal = (float)$line['fld_product_price'] * (int)$line['fld_order_detail_quantity'];
                ?>
                    <tr>
                        <td><?= $e($line['fld_product_name'] ?? $line['fld_product_num']) ?></td>
                        <td>RM <?= number_format((float)$line['fld_product_price'],2) ?></td>
                        <td><?= $e($line['fld_order_detail_quantity']) ?></td>
                        <td>RM <?= number_format($lineTotal,2) ?></td>
                        <td class="text-nowrap">
                            <a href="<?= BASE_URL ?>orderdetailcontroller/edit/<?= rawurlencode((string)$line['fld_order_detail_num']) ?>"
                               class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                            <form action="<?= BASE_URL ?>orderdetailcontroller/delete/<?= rawurlencode((string)$line['fld_order_detail_num']) ?>"
                                  method="post" class="d-inline"
                                  onsubmit="return confirm('Remove this product from the order?');">
                                <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5" class="text-center text-muted">No products have been added to this order.</td></tr>
                <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr><th colspan="3" class="text-end">Grand Total</th><th>RM <?= number_format($grandTotal,2) ?></th><th></th></tr>
                </tfoot>
            </table>
        </div>
        <a href="<?= BASE_URL ?>ordercontroller/index" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Orders
        </a>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
