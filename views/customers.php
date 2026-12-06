<?php
$customer = $acustomer ?? [];
$customers = $customers ?? [];

function customerValue($customer, $field)
{
    return htmlspecialchars($customer[$field] ?? '', ENT_QUOTES, 'UTF-8');
}

ob_start();
?>

<div class="container-fluid">

    <h2 class="mb-4">Customer Management</h2>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <?= isset($acustomer) ? 'Update Customer' : 'Add New Customer' ?>
            </h5>
        </div>

        <div class="card-body">

            <form method="post"
                  action="<?= BASE_URL ?>customercontroller/<?= isset($acustomer) ? 'update' : 'save' ?>">

                <?php if (isset($acustomer)): ?>
                    <input type="hidden"
                           name="original_customer_num"
                           value="<?= customerValue($customer, 'fld_customer_num') ?>">
                <?php endif; ?>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Customer ID</label>
                        <input type="text"
                               name="customer_num"
                               class="form-control"
                               value="<?= customerValue($customer, 'fld_customer_num') ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Customer Name</label>
                        <input type="text"
                               name="customer_name"
                               class="form-control"
                               value="<?= customerValue($customer, 'fld_customer_name') ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select name="customer_gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="Male"
                                <?= customerValue($customer, 'fld_customer_gender') === 'Male' ? 'selected' : '' ?>>
                                Male
                            </option>
                            <option value="Female"
                                <?= customerValue($customer, 'fld_customer_gender') === 'Female' ? 'selected' : '' ?>>
                                Female
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text"
                               name="customer_phone"
                               class="form-control"
                               value="<?= customerValue($customer, 'fld_customer_phone') ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Register Date</label>
                        <input type="date"
                               name="customer_register_date"
                               class="form-control"
                               value="<?= customerValue($customer, 'fld_customer_register_date') ?>"
                               required>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">
                    <?= isset($acustomer) ? 'Update Customer' : 'Add Customer' ?>
                </button>

                <?php if (isset($acustomer)): ?>
                    <a href="<?= BASE_URL ?>customercontroller"
                       class="btn btn-secondary">
                        Cancel
                    </a>
                <?php endif; ?>

            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Customer List</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Customer ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Register Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($customers)): ?>

                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($customer['fld_customer_num']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($customer['fld_customer_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($customer['fld_customer_gender']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($customer['fld_customer_phone']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($customer['fld_customer_register_date']) ?>
                                </td>

                                <td>
                                    <a href="<?= BASE_URL ?>customercontroller/edit/<?= urlencode($customer['fld_customer_num']) ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="<?= BASE_URL ?>customercontroller/delete/<?= rawurlencode($customer['fld_customer_num']) ?>"
                                          method="post" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this customer?')">
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                No customer records found.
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
require_once __DIR__ . '/layout.php';
?>