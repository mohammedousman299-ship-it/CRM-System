<?php 
require_once __DIR__ . '/components/header.php';

// Fetch quick stats
$stats = [
    'total_customers' => $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn(),
    'new_leads' => $pdo->query("SELECT COUNT(*) FROM customers WHERE status = 'Lead'")->fetchColumn(),
    'interactions_today' => $pdo->query("SELECT COUNT(*) FROM interactions WHERE date(interaction_date) = date('now')")->fetchColumn(),
];

// Fetch recent interactions
$recent_interact = $pdo->query("
    SELECT i.*, c.first_name, c.last_name, u.username as agent_name 
    FROM interactions i
    JOIN customers c ON i.customer_id = c.id
    JOIN users u ON i.user_id = u.id
    ORDER BY i.interaction_date DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

?>

<div>
    <h2 style="margin-bottom: 24px;">Dashboard Overview</h2>
    
    <div class="stats-grid">
        <div class="card stat-card">
            <div class="stat-title">Total Customers</div>
            <div class="stat-value" style="color: var(--primary)"><?= $stats['total_customers'] ?></div>
        </div>
        <div class="card stat-card">
            <div class="stat-title">New Leads</div>
            <div class="stat-value" style="color: var(--warning)"><?= $stats['new_leads'] ?></div>
        </div>
        <div class="card stat-card">
            <div class="stat-title">Interactions Today</div>
            <div class="stat-value" style="color: var(--success)"><?= $stats['interactions_today'] ?></div>
        </div>
    </div>

    <div style="margin-top: 32px; display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        <div class="card">
            <h3>Recent Interactions</h3>
            <p class="text-muted" style="margin-bottom: 16px; font-size: 0.9rem;">The latest activity across all users.</p>
            
            <?php if (empty($recent_interact)): ?>
                <div style="text-align: center; padding: 32px; color: var(--text-muted);">
                    <i class="fa-solid fa-inbox fa-3x" style="margin-bottom: 16px; opacity: 0.5;"></i>
                    <p>No interactions found.</p>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <?php foreach ($recent_interact as $inter): ?>
                        <div style="border-bottom: 1px solid var(--border); padding-bottom: 16px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                <strong><?= htmlspecialchars($inter['first_name'] . ' ' . $inter['last_name']) ?></strong>
                                <span class="badge badge-primary"><?= htmlspecialchars($inter['type']) ?></span>
                            </div>
                            <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 8px;"><?= htmlspecialchars($inter['notes']) ?></p>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">
                                <i class="fa-regular fa-clock"></i> <?= date('M j, Y g:i A', strtotime($inter['interaction_date'])) ?> 
                                • <i class="fa-regular fa-user"></i> By <?= htmlspecialchars($inter['agent_name']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>Quick Actions</h3>
            <p class="text-muted" style="margin-bottom: 16px; font-size: 0.9rem;">Fast access to common tasks.</p>
            
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <a href="add_customer.php" class="btn"><i class="fa-solid fa-plus"></i> Add New Customer</a>
                <a href="interactions.php" class="btn btn-secondary"><i class="fa-solid fa-comment-medical"></i> Log Interaction</a>
                <a href="reports.php" class="btn btn-secondary"><i class="fa-solid fa-chart-pie"></i> View Reports</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>
