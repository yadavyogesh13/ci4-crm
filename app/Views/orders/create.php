<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Add New Order</h5>
                <a href="<?= base_url('/orders') ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
            <div class="card-body">
                <form action="<?= base_url('/orders/store') ?>" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="customer_id" class="form-label">Customer</label>
                        <select name="customer_id" id="customer_id" class="form-select <?= (isset(session('error')['customer_id'])) ? 'is-invalid' : '' ?>" required>
                            <option value="">Select Customer</option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?= $customer['id'] ?>" <?= (old('customer_id') == $customer['id'] || $customer_id == $customer['id']) ? 'selected' : '' ?>>
                                    <?= esc($customer['name']) ?> (<?= esc($customer['mobile']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset(session('error')['customer_id'])): ?>
                            <div class="invalid-feedback"><?= session('error')['customer_id'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="order_date" class="form-label">Order Date</label>
                        <input type="date" class="form-control <?= (isset(session('error')['order_date'])) ? 'is-invalid' : '' ?>" id="order_date" name="order_date" value="<?= old('order_date', date('Y-m-d')) ?>" required>
                        <?php if (isset(session('error')['order_date'])): ?>
                            <div class="invalid-feedback"><?= session('error')['order_date'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount ($)</label>
                        <input type="number" step="0.01" class="form-control <?= (isset(session('error')['amount'])) ? 'is-invalid' : '' ?>" id="amount" name="amount" value="<?= old('amount') ?>" required>
                        <?php if (isset(session('error')['amount'])): ?>
                            <div class="invalid-feedback"><?= session('error')['amount'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select <?= (isset(session('error')['status'])) ? 'is-invalid' : '' ?>" required>
                            <option value="Pending" <?= old('status') == 'Pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="Completed" <?= old('status') == 'Completed' ? 'selected' : '' ?>>Completed</option>
                        </select>
                        <?php if (isset(session('error')['status'])): ?>
                            <div class="invalid-feedback"><?= session('error')['status'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Create Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
