<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Customer Management</h5>
        <a href="<?= base_url('/customers/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add Customer
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="customersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>City</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><?= $customer['id'] ?></td>
                            <td><?= esc($customer['name']) ?></td>
                            <td><?= esc($customer['mobile']) ?></td>
                            <td><?= esc($customer['email']) ?></td>
                            <td><?= esc($customer['city']) ?></td>
                            <td><?= date('d M Y', strtotime($customer['created_at'])) ?></td>
                            <td>
                                <a href="<?= base_url('/customers/edit/' . $customer['id']) ?>" class="btn btn-info btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('/orders?customer_id=' . $customer['id']) ?>" class="btn btn-warning btn-sm" title="View Orders">
                                    <i class="fas fa-list"></i>
                                </a>
                                <a href="<?= base_url('/orders/create?customer_id=' . $customer['id']) ?>" class="btn btn-success btn-sm" title="Add Order">
                                    <i class="fas fa-cart-plus"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('extra_js') ?>
<script>
    $(document).ready(function() {
        $('#customersTable').DataTable({
            "order": [[ 0, "desc" ]],
            "pageLength": 10,
            "language": {
                "search": "Filter:"
            }
        });
    });
</script>
<?= $this->endSection() ?>
