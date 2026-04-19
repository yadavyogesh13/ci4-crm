<div class="table-responsive">
    <table class="table table-hover" id="ordersTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Order Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= $order['id'] ?></td>
                    <td><?= esc($order['customer_name']) ?></td>
                    <td><?= date('d M Y', strtotime($order['order_date'])) ?></td>
                    <td>$<?= number_format($order['amount'], 2) ?></td>
                    <td>
                        <span class="badge bg-<?= $order['status'] == 'Completed' ? 'success' : 'warning' ?>">
                            <?= $order['status'] ?>
                        </span>
                    </td>
                    <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
