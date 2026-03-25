<?php 
require_once __DIR__ . '/components/header.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<div class='alert alert-danger'>Customer ID is missing.</div>";
    require_once __DIR__ . '/components/footer.php';
    exit;
}

// Handle updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE customers SET first_name=?, last_name=?, email=?, phone=?, company=?, status=? WHERE id=?");
    $stmt->execute([
        $_POST['first_name'], $_POST['last_name'], $_POST['email'], 
        $_POST['phone'], $_POST['company'], $_POST['status'], $id
    ]);
    header("Location: customer_details.php?id=$id&msg=updated");
    exit;
}

// Fetch customer
$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    echo "<div class='alert alert-danger'>Customer not found.</div>";
    require_once __DIR__ . '/components/footer.php';
    exit;
}

// Fetch interactions
$interactions_stmt = $pdo->prepare("
    SELECT i.*, u.username as agent 
    FROM interactions i 
    JOIN users u ON i.user_id = u.id 
    WHERE i.customer_id = ? 
    ORDER BY i.interaction_date DESC
");
$interactions_stmt->execute([$id]);
$interactions = $interactions_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h2>Customer Profile</h2>
    <a href="customers.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
    <div class="alert alert-success">Customer profile successfully updated.</div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
    <!-- Profile Edit Form -->
    <div class="card">
        <h3 style="margin-bottom: 24px;"><i class="fa-regular fa-id-badge"></i> Edit Details</h3>
        <form method="POST">
            <div style="display: flex; gap: 16px;">
                <div class="form-group" style="flex: 1;">
                    <label>First Name</label>
                    <input type="text" name="first_name" required value="<?= htmlspecialchars($customer['first_name']) ?>">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Last Name</label>
                    <input type="text" name="last_name" required value="<?= htmlspecialchars($customer['last_name']) ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?= htmlspecialchars($customer['email']) ?>">
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($customer['phone']) ?>">
            </div>

            <div class="form-group">
                <label>Company</label>
                <input type="text" name="company" value="<?= htmlspecialchars($customer['company']) ?>">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="Lead" <?= $customer['status'] == 'Lead' ? 'selected' : '' ?>>Lead</option>
                    <option value="Active" <?= $customer['status'] == 'Active' ? 'selected' : '' ?>>Active</option>
                    <option value="Inactive" <?= $customer['status'] == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <button type="submit" class="btn" style="width: 100%; margin-top: 16px;">Update Details</button>
        </form>
    </div>

    <!-- Interactions Timeline -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h3><i class="fa-solid fa-clock-rotate-left"></i> Interaction History</h3>
            <a href="interactions.php?customer_id=<?= $customer['id'] ?>" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem;"><i class="fa-solid fa-plus"></i> New Log</a>
        </div>
        
        <?php if (empty($interactions)): ?>
            <p class="text-muted" style="text-align: center; padding: 32px;">No interactions recorded yet.</p>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 16px; margin-top: 16px;">
                <?php foreach($interactions as $log): ?>
                <div style="border-left: 2px solid var(--primary); padding-left: 16px; position: relative;">
                    <div style="position: absolute; left: -6px; top: 4px; width: 10px; height: 10px; border-radius: 50%; background: var(--primary);"></div>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                        <span class="badge badge-primary"><?= htmlspecialchars($log['type']) ?></span>
                        <span style="font-size: 0.8rem; color: var(--text-muted);"><?= date('M j, Y g:i A', strtotime($log['interaction_date'])) ?></span>
                    </div>
                    
                    <p style="font-size: 0.95rem; margin-bottom: 4px;"><?= htmlspecialchars($log['notes']) ?></p>
                    <small style="color: var(--text-muted);">Logged by: <?= htmlspecialchars($log['agent']) ?></small>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>
