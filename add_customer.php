<?php 
require_once __DIR__ . '/components/header.php';

$message = '';

// Handle add customer form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_customer') {
    $stmt = $pdo->prepare("INSERT INTO customers (first_name, last_name, email, phone, company, status) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([
        $_POST['first_name'], 
        $_POST['last_name'], 
        $_POST['email'], 
        $_POST['phone'], 
        $_POST['company'], 
        $_POST['status']
    ])) {
        // Redirect back to list
        header("Location: customers.php?msg=added");
        exit;
    }
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h2>Add New Customer</h2>
    <a href="customers.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
</div>

<div class="card">
    <h3 style="margin-bottom: 24px;">New Customer Profile</h3>
    <form method="POST" style="max-width: 600px;">
        <input type="hidden" name="action" value="add_customer">
        
        <div style="display: flex; gap: 16px;">
            <div class="form-group" style="flex: 1;">
                <label>First Name</label>
                <input type="text" name="first_name" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Last Name</label>
                <input type="text" name="last_name" required>
            </div>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email">
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone">
        </div>

        <div class="form-group">
            <label>Company</label>
            <input type="text" name="company">
        </div>

        <div class="form-group">
            <label>Initial Status</label>
            <select name="status">
                <option value="Lead">Lead</option>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn" style="margin-top: 16px;">Save Customer</button>
    </form>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>
