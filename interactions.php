<?php 
require_once __DIR__ . '/components/header.php';

// Handle adding new log
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_log') {
    $stmt = $pdo->prepare("INSERT INTO interactions (customer_id, user_id, type, notes) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([
        $_POST['customer_id'],
        $_SESSION['user_id'],
        $_POST['type'],
        $_POST['notes']
    ])) {
        // Redirect back gracefully
        if (!empty($_POST['return_to_customer'])) {
            header("Location: customer_details.php?id=" . $_POST['customer_id']);
        } else {
            header("Location: interactions.php?msg=success");
        }
        exit;
    }
}

// Fetch customers for the dropdown
$customers = $pdo->query("SELECT id, first_name, last_name FROM customers ORDER BY first_name")->fetchAll(PDO::FETCH_ASSOC);

// Fetch all interaction logs
$logs = $pdo->query("
    SELECT i.*, c.first_name, c.last_name, u.username as agent 
    FROM interactions i
    JOIN customers c ON i.customer_id = c.id
    JOIN users u ON i.user_id = u.id
    ORDER BY i.interaction_date DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Optional customer_id prepopulation
$selected_customer = $_GET['customer_id'] ?? '';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h2>Interaction Logs</h2>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'success'): ?>
    <div class="alert alert-success">Interaction successfully logged.</div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px;">
    
    <!-- Add Log Form -->
    <div class="card" style="align-self: start;">
        <h3 style="margin-bottom: 24px;"><i class="fa-solid fa-pen-nib"></i> Log New Interaction</h3>
        <form method="POST">
            <input type="hidden" name="action" value="add_log">
            <?php if ($selected_customer): ?>
                <input type="hidden" name="return_to_customer" value="1">
            <?php endif; ?>

            <div class="form-group">
                <label>Customer</label>
                <select name="customer_id" required>
                    <option value="">-- Select Customer --</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $selected_customer == $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Interaction Type</label>
                <select name="type" required>
                    <option value="Email">Email</option>
                    <option value="Phone Call">Phone Call</option>
                    <option value="Meeting">Meeting</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="4" required placeholder="Summarize the interaction..."></textarea>
            </div>

            <button type="submit" class="btn" style="width: 100%; margin-top: 16px;">Save Log Entry</button>
        </form>
    </div>

    <!-- Global Log List -->
    <div class="card">
        <h3 style="margin-bottom: 24px;"><i class="fa-solid fa-list-ul"></i> All Interactions</h3>
        
        <?php if (empty($logs)): ?>
            <p class="text-muted" style="text-align: center; padding: 32px;">No interactions found across all customers.</p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Type</th>
                            <th>Notes</th>
                            <th>Agent</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($logs as $log): ?>
                        <tr>
                            <td style="white-space: nowrap; font-size: 0.9rem;">
                                <?= date('M j, Y', strtotime($log['interaction_date'])) ?><br>
                                <small class="text-muted"><?= date('g:i A', strtotime($log['interaction_date'])) ?></small>
                            </td>
                            <td>
                                <a href="customer_details.php?id=<?= $log['customer_id'] ?>" style="font-weight: 500;">
                                    <?= htmlspecialchars($log['first_name'] . ' ' . $log['last_name']) ?>
                                </a>
                            </td>
                            <td><span class="badge badge-primary"><?= htmlspecialchars($log['type']) ?></span></td>
                            <td style="font-size: 0.9rem; max-width: 250px;">
                                <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($log['notes']) ?>">
                                    <?= htmlspecialchars($log['notes']) ?>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($log['agent']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>
