<?php
$order = $order ?? [];
$details = $details ?? [];
$grandTotal = (float)($grandTotal ?? 0);
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
ob_start();
?>
<div class="card shadow border-0 border-start border-5 border-primary mb-4 print-hide">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="mb-1">Invoice</h2>
                <p class="text-muted mb-0">Order #<?= $e($order['fld_order_num'] ?? '') ?></p>
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-primary" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>Print
                </button>
            </div>
        </div>
    </div>
</div>
<div class="card shadow-sm">
    <div class="card-body p-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <h4>FlexFit Yoga</h4>
                <p class="text-muted mb-0">Sales Invoice</p>
            </div>
            <div class="col-md-6 text-md-end">
                <strong>Invoice No.: </strong><?= $e($order['fld_order_num'] ?? '') ?><br>
                <strong>Date: </strong><?= $e($order['fld_order_date'] ?? '') ?>
            </div>
        </div>
        <hr>
        <div class="row mb-4">
            <div class="col-md-6">
                <strong>Customer</strong><br>
                <?= $e($order['fld_customer_name'] ?? '') ?><br>
                <?= $e($order['fld_customer_phone'] ?? '') ?>
            </div>
            <div class="col-md-6 text-md-end">
                <strong>Staff</strong><br>
                <?= $e($order['fld_staff_name'] ?? '') ?><br>
                <?= $e($order['fld_staff_email'] ?? '') ?>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr><th>#</th><th>Product</th><th>Unit Price</th><th>Quantity</th><th class="text-end">Amount</th></tr>
                </thead>
                <tbody>
                <?php if ($details): foreach ($details as $i => $line):
                    $amount = (float)$line['fld_product_price'] * (int)$line['fld_order_detail_quantity'];
                ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= $e($line['fld_product_name'] ?? $line['fld_product_num']) ?></td>
                        <td>RM <?= number_format((float)$line['fld_product_price'],2) ?></td>
                        <td><?= $e($line['fld_order_detail_quantity']) ?></td>
                        <td class="text-end">RM <?= number_format($amount,2) ?></td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5" class="text-center text-muted">No products in this order.</td></tr>
                <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr><th colspan="4" class="text-end">Grand Total</th><th class="text-end">RM <?= number_format($grandTotal,2) ?></th></tr>
                </tfoot>
            </table>
        </div>
        <a href="<?= BASE_URL ?>orderdetailcontroller/index/<?= rawurlencode((string)$order['fld_order_num']) ?>"
           class="btn btn-secondary print-hide"><i class="bi bi-arrow-left me-1"></i>Back to Details</a>
    </div>
</div>
<style>
@media print {
    #mySidebar, #myBurger, .print-hide, button { display:none !important; }
    .card { box-shadow:none !important; border:none !important; }
    body, .bg-light { background:white !important; }
    main { padding:0 !important; }
}
</style>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
