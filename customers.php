<?php 
require_once __DIR__ . '/components/header.php';

// Search and Filter handling
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';

$query = "SELECT * FROM customers WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (first_name LIKE ? OR last_name LIKE ? OR company LIKE ? OR email LIKE ?)";
    $term = "%$search%";
    $params = array_fill(0, 4, $term);
}

if ($status_filter) {
    $query .= " AND status = ?";
    $params[] = $status_filter;
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h2>Customers Directory</h2>
    <a href="add_customer.php" class="btn"><i class="fa-solid fa-plus"></i> Add Customer</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] === 'success'): ?>
        <div class="alert alert-success">Operation completed successfully.</div>
    <?php elseif ($_GET['msg'] === 'added'): ?>
        <div class="alert alert-success">Customer added successfully.</div>
    <?php endif; ?>
<?php endif; ?>

<div class="card" style="margin-bottom: 24px;">
    <form method="GET" style="display: flex; gap: 16px; align-items: flex-end;">
        <div class="form-group" style="flex: 2; margin-bottom: 0;">
            <label>Search</label>
            <input type="text" name="search" placeholder="Name, Email, Company..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="form-group" style="flex: 1; margin-bottom: 0;">
            <label>Status</label>
            <select name="status">
                <option value="">All Statuses</option>
                <option value="Lead" <?= $status_filter == 'Lead' ? 'selected' : '' ?>>Lead</option>
                <option value="Active" <?= $status_filter == 'Active' ? 'selected' : '' ?>>Active</option>
                <option value="Inactive" <?= $status_filter == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        <button type="submit" class="btn btn-secondary" style="height: 40px;">Filter</button>
        <?php if($search || $status_filter): ?>
            <a href="customers.php" class="btn btn-secondary" style="height: 40px; line-height: 20px;">Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Customer</th>
                <th>Contact</th>
                <th>Company</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($customers)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 32px;">No customers found.</td>
                </tr>
            <?php else: ?>
                <?php foreach($customers as $c): ?>
                <tr>
                    <td>
                        <div style="font-weight: 600;"><?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?></div>
                    </td>
                    <td>
                        <div style="font-size: 0.9rem; color: var(--text-muted);"><?= htmlspecialchars($c['email'] ?? 'N/A') ?></div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);"><?= htmlspecialchars($c['phone'] ?? 'N/A') ?></div>
                    </td>
                    <td><?= htmlspecialchars($c['company'] ?? 'N/A') ?></td>
                    <td>
                        <?php 
                            $badgeClass = 'badge-primary';
                            if ($c['status'] == 'Active') $badgeClass = 'badge-success';
                            if ($c['status'] == 'Inactive') $badgeClass = 'badge-warning';
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($c['status']) ?></span>
                    </td>
                    <td>
                        <a href="customer_details.php?id=<?= $c['id'] ?>" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem;">Details</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>
