<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filters</h5>
    </div>
    <div class="card-body">
        <form id="filterForm" class="row g-3">
            <div class="col-md-3">
                <label for="customer_id" class="form-label">Customer</label>
                <select name="customer_id" id="customer_id" class="form-select">
                    <option value="">All Customers</option>
                    <?php foreach ($customers as $customer): ?>
                        <option value="<?= $customer['id'] ?>" <?= (request()->getGet('customer_id') == $customer['id']) ? 'selected' : '' ?>>
                            <?= esc($customer['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="Pending">Pending</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" name="start_date" id="start_date" class="form-control">
            </div>
            <div class="col-md-2">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" name="end_date" id="end_date" class="form-control">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <div class="d-grid w-100">
                    <button type="button" id="resetBtn" class="btn btn-secondary">Reset</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Order List</h5>
        <a href="<?= base_url('/orders/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add Order
        </a>
    </div>
    <div class="card-body">
        <div id="orderTableContainer">
            <?= $this->include('orders/_table') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('extra_js') ?>
<script>
    $(document).ready(function() {
        function fetchOrders() {
            const formData = $('#filterForm').serialize();
            $.ajax({
                url: '<?= base_url('/orders') ?>',
                type: 'GET',
                data: formData,
                success: function(response) {
                    $('#orderTableContainer').html(response);
                    initDataTable();
                }
            });
        }

        function initDataTable() {
            if ($.fn.DataTable.isDataTable('#ordersTable')) {
                $('#ordersTable').DataTable().destroy();
            }
            $('#ordersTable').DataTable({
                "order": [[ 2, "desc" ]],
                "pageLength": 10
            });
        }

        $('#customer_id, #status, #start_date, #end_date').on('change', function() {
            fetchOrders();
        });

        $('#resetBtn').on('click', function() {
            $('#filterForm')[0].reset();
            fetchOrders();
        });

        initDataTable();
    });
</script>
<?= $this->endSection() ?>
