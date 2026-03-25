<?php 
require_once __DIR__ . '/components/header.php';

// Prepare data for charts

// 1. Customers by Status
$status_counts = $pdo->query("SELECT status, COUNT(*) as count FROM customers GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$status_labels = json_encode(array_keys($status_counts));
$status_data = json_encode(array_values($status_counts));

// 2. Interactions by Type
$type_counts = $pdo->query("SELECT type, COUNT(*) as count FROM interactions GROUP BY type")->fetchAll(PDO::FETCH_KEY_PAIR);
$type_labels = json_encode(array_keys($type_counts));
$type_data = json_encode(array_values($type_counts));

// 3. Interactions over last 7 days
$interactions_time = $pdo->query("
    SELECT date(interaction_date) as d, COUNT(*) as count 
    FROM interactions 
    WHERE interaction_date >= date('now', '-7 days')
    GROUP BY date(interaction_date)
    ORDER BY d ASC
")->fetchAll(PDO::FETCH_KEY_PAIR);

$dates = [];
$counts = [];
// pad missing days for last 7 days
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $dates[] = date('M j', strtotime($d));
    $counts[] = $interactions_time[$d] ?? 0;
}

$time_labels = json_encode($dates);
$time_data = json_encode($counts);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h2>System Reports & Analytics</h2>
    <button class="btn btn-secondary" onclick="window.print()"><i class="fa-solid fa-print"></i> Print Report</button>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
    <!-- Customers by Status -->
    <div class="card">
        <h3 style="margin-bottom: 24px; text-align: center;">Customers by Status</h3>
        <div style="position: relative; height: 300px; width: 100%; display: flex; justify-content: center;">
            <canvas id="statusChart"></canvas>
        </div>
    </div>

    <!-- Interactions by Type -->
    <div class="card">
        <h3 style="margin-bottom: 24px; text-align: center;">Interactions by Type</h3>
        <div style="position: relative; height: 300px; width: 100%; display: flex; justify-content: center;">
            <canvas id="typeChart"></canvas>
        </div>
    </div>
</div>

<!-- Interactions Over Time -->
<div class="card" style="margin-bottom: 24px;">
    <h3 style="margin-bottom: 24px;">Interaction Volume (Last 7 Days)</h3>
    <div style="position: relative; height: 300px; width: 100%;">
        <canvas id="timeChart"></canvas>
    </div>
</div>

<script>
// Chart.js global defaults for dark mode / premium look
Chart.defaults.color = '#94a3b8';
Chart.defaults.font.family = "'Inter', sans-serif";

// Status Chart
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: <?= $status_labels ?: '[]' ?>,
        datasets: [{
            data: <?= $status_data ?: '[]' ?>,
            backgroundColor: [
                'rgba(16, 185, 129, 0.8)', // Success
                'rgba(245, 158, 11, 0.8)', // Warning
                'rgba(239, 68, 68, 0.8)',  // Danger
                'rgba(79, 70, 229, 0.8)'   // Primary
            ],
            borderWidth: 0,
            hoverOffset: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom' }
        },
        cutout: '70%'
    }
});

// Type Chart
new Chart(document.getElementById('typeChart'), {
    type: 'pie',
    data: {
        labels: <?= $type_labels ?: '[]' ?>,
        datasets: [{
            data: <?= $type_data ?: '[]' ?>,
            backgroundColor: [
                'rgba(79, 70, 229, 0.8)',   // Primary
                'rgba(147, 51, 234, 0.8)',  // Purple
                'rgba(14, 165, 233, 0.8)', // Light Blue
                'rgba(244, 63, 94, 0.8)'   // Rose
            ],
            borderWidth: 0,
            hoverOffset: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});

// Time Chart
new Chart(document.getElementById('timeChart'), {
    type: 'bar',
    data: {
        labels: <?= $time_labels ?: '[]' ?>,
        datasets: [{
            label: 'Interactions',
            data: <?= $time_data ?: '[]' ?>,
            backgroundColor: 'rgba(79, 70, 229, 0.6)',
            borderColor: 'rgba(79, 70, 229, 1)',
            borderWidth: 1,
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 },
                grid: { color: 'rgba(255, 255, 255, 0.05)' }
            },
            x: {
                grid: { display: false }
            }
        },
        plugins: {
            legend: { display: false }
        }
    }
});
</script>

<style>
@media print {
    body { background: white !important; color: black !important; }
    .sidebar, .topbar, .btn { display: none !important; }
    .main-content { margin-left: 0 !important; padding: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #ccc !important; }
}
</style>

<?php require_once __DIR__ . '/components/footer.php'; ?>
