
<?php
ob_start();

$aproduct = $aproduct ?? null;
$products = $products ?? [];

$isEdit = is_array($aproduct);
$formAction = BASE_URL . 'productcontroller/' . ($isEdit ? 'update' : 'save');

function productEscape($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">Manage and track all your yoga leggings</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Product Form
                </h5>
                <small class="text-muted">Fill in the details of a yoga leggings product</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= productEscape($formAction) ?>" method="post" class="needs-validation" novalidate>

            <?php if ($isEdit): ?>
                <input type="hidden" name="original_product_num"
                       value="<?= productEscape($aproduct['fld_product_num']) ?>">
            <?php endif; ?>

            <div class="row g-3">

                <div class="col-md-3">
                    <label for="pid" class="form-label">Product ID <span class="text-danger">*</span></label>
                    <input name="product_num" id="pid" type="text"
                           class="form-control" placeholder="Enter Product ID"
                           value="<?= productEscape($aproduct['fld_product_num'] ?? '') ?>"
                           required>
                </div>

                <div class="col-md-3">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input name="product_name" id="name" type="text"
                           class="form-control" placeholder="Enter Product Name"
                           value="<?= productEscape($aproduct['fld_product_name'] ?? '') ?>"
                           required>
                </div>

                <div class="col-md-3">
                    <label for="price" class="form-label">Price (RM) <span class="text-danger">*</span></label>
                    <input name="product_price" id="price" type="number"
                           class="form-control" placeholder="Enter Price"
                           value="<?= productEscape($aproduct['fld_product_price'] ?? '') ?>"
                           required min="0" step="0.01">
                </div>

                <div class="col-md-3">
                    <label for="brand" class="form-label">Brand <span class="text-danger">*</span></label>
                    <select name="product_brand" id="brand" class="form-select" required>
                        <option value="">Select Brand</option>
                        <option value="YogaFlex" <?= ($aproduct['fld_product_brand'] ?? '') === 'YogaFlex' ? 'selected' : '' ?>>
                            YogaFlex
                        </option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="size" class="form-label">Size <span class="text-danger">*</span></label>
                    <select name="product_size" id="size" class="form-select" required>
                        <option value="">Select Size</option>
                        <?php foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $size): ?>
                            <option value="<?= $size ?>"
                                <?= ($aproduct['fld_product_size'] ?? '') === $size ? 'selected' : '' ?>>
                                <?= $size ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="color" class="form-label">Color <span class="text-danger">*</span></label>
                    <select name="product_color" id="color" class="form-select" required>
                        <option value="">Select Color</option>
                        <?php foreach (['Black', 'Grey', 'Green', 'Pink', 'Blue', 'Purple'] as $color): ?>
                            <option value="<?= $color ?>"
                                <?= ($aproduct['fld_product_color'] ?? '') === $color ? 'selected' : '' ?>>
                                <?= $color ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                    <input name="product_quantity" id="quantity" type="number"
                           class="form-control" placeholder="Enter Quantity"
                           value="<?= productEscape($aproduct['fld_product_quantity'] ?? '') ?>"
                           required min="0">
                </div>

                <div class="col-md-3">
                    <label for="product_image" class="form-label">Image</label>
                    <input name="product_image" id="product_image" type="text"
                           class="form-control" placeholder="Enter image filename"
                           value="<?= productEscape($aproduct['fld_product_image'] ?? '') ?>">
                </div>

            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= $isEdit ? 'Update' : 'Create' ?>
                </button>

                <?php if ($isEdit): ?>
                    <a href="<?= productEscape(BASE_URL . 'productcontroller') ?>" class="btn btn-secondary">
                        Cancel
                    </a>
                <?php else: ?>
                    <button type="reset" class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                    </button>
                <?php endif; ?>
            </div>

        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Product List
                </h5>
                <small class="text-muted">View and manage all yoga leggings products</small>
            </div>

            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($products) ?> items</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Brand</th>
                        <th>Size</th>
                        <th>Color</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($products)): ?>

                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= productEscape($product['fld_product_num']) ?></td>
                                <td><?= productEscape($product['fld_product_name']) ?></td>
                                <td>RM <?= number_format((float)$product['fld_product_price'], 2) ?></td>
                                <td><?= productEscape($product['fld_product_brand']) ?></td>
                                <td><?= productEscape($product['fld_product_size']) ?></td>
                                <td><?= productEscape($product['fld_product_color']) ?></td>

                                <td>
                                    <a href="<?= productEscape(BASE_URL . 'productcontroller/edit/' . rawurlencode($product['fld_product_num'])) ?>"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <?php if (!empty($product['fld_product_image'])): ?>
                                        <a href="<?= productEscape(BASE_URL . 'images/' . rawurlencode(basename($product['fld_product_image']))) ?>"
                                           target="_blank"
                                           class="btn btn-sm btn-info text-white"
                                           title="View Image">
                                            <i class="bi bi-image"></i>
                                        </a>
                                    <?php endif; ?>

                                    <form action="<?= productEscape(BASE_URL . 'productcontroller/delete/' . rawurlencode($product['fld_product_num'])) ?>"
                                          method="post" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                No products found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
