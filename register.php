<?php
require_once __DIR__ . '/database.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } else {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = "Username or Email already exists. Please choose another or login.";
        } else {
            $profile_pic = null;
            if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = __DIR__ . '/uploads/profile_pics/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                $extension = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
                $filename = uniqid('profile_', true) . '.' . $extension;
                $target_file = $upload_dir . $filename;
                
                if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file)) {
                    $profile_pic = 'uploads/profile_pics/' . $filename;
                }
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, profile_pic) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$username, $email, $hash, $profile_pic])) {
                $success = "Account successfully created! You can now <a href='login.php'>log in</a>.";
            } else {
                $error = "Error creating account. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CRM System</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card fade-in">
            <h2>Create an Account</h2>
            <p>Join the CRM System today.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= $success ?></div>
            <?php endif; ?>

            <form id="registerForm" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="Choose a username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="Enter your email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <div class="form-group" style="position: relative;">
                    <label>Create Password</label>
                    <input type="password" name="password" id="registerPassword" required placeholder="Enter strong password" style="width: 100%; padding-right: 40px;">
                    <i class="fa-solid fa-eye" id="toggleRegisterPassword" style="position: absolute; right: 12px; top: 38px; cursor: pointer; color: var(--text-muted);" onclick="togglePasswordVisibility('registerPassword', 'toggleRegisterPassword')"></i>
                </div>
                <div class="form-group">
                    <label>Profile Picture</label>
                    <div class="file-upload-wrapper" style="border: 2px dashed var(--border); border-radius: 8px; padding: 20px; text-align: center; cursor: pointer; transition: var(--transition);" onclick="document.getElementById('profilePicInput').click()">
                        <i class="fa-solid fa-cloud-arrow-up" style="font-size: 2rem; color: var(--primary); margin-bottom: 8px;"></i>
                        <p id="fileName" style="margin: 0; font-size: 0.85rem; color: var(--text-muted);">Click to upload or drag and drop</p>
                        <input type="file" id="profilePicInput" name="profile_pic" accept="image/*" style="display: none;" onchange="updateFileName(this)">
                    </div>
                </div>
                <button type="submit" class="btn" style="width: 100%; margin-top: 8px;">Create Account</button>
                <div style="text-align: center; margin-top: 24px; font-size: 0.9rem;">
                    Already have an account? <a href="login.php">Back to login</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function updateFileName(input) {
            const fileNameDisplay = document.getElementById('fileName');
            if (input.files && input.files[0]) {
                fileNameDisplay.textContent = input.files[0].name;
                fileNameDisplay.style.color = 'var(--text-main)';
            } else {
                fileNameDisplay.textContent = 'Click to upload or drag and drop';
                fileNameDisplay.style.color = 'var(--text-muted)';
            }
        }

        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
