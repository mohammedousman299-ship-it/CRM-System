<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../database.php';

// Check HTTP Method
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    // Attempt to decode JSON input
    $data = json_decode(file_get_contents("php://input"));

    // Ensure we have required data
    if (!empty($data->customer_id) && !empty($data->amount) && !empty($data->method)) {
        
        $customer_id = intval($data->customer_id);
        // By default, system API calls can assign user_id 1 (System Admin) unless one is provided/authenticated ideally
        $user_id = !empty($data->user_id) ? intval($data->user_id) : 1; 
        $amount = floatval($data->amount);
        $method_type = htmlspecialchars(strip_tags($data->method));
        $status = !empty($data->status) ? htmlspecialchars(strip_tags($data->status)) : 'Completed';

        // Allowed methods validation based on user's earlier requirement
        $allowed = ['Credit/Debit Card', 'Orange Money', 'Mobile Money (MTN)', 'PayPal'];
        $method_matched = false;
        foreach ($allowed as $a) {
            if (stripos($method_type, $a) !== false || stripos($a, $method_type) !== false) {
                $method_type = $a; // Normalize
                $method_matched = true;
                break;
            }
        }

        if (!$method_matched && !in_array($method_type, ['Cash', 'Bank Transfer'])) {
             http_response_code(400);
             echo json_encode(["success" => false, "message" => "Unsupported payment method. Supported: Card, Orange Money, Mobile Money, PayPal."]);
             exit;
        }

        try {
            // Check if customer exists
            $stmt = $pdo->prepare("SELECT id FROM customers WHERE id = ?");
            $stmt->execute([$customer_id]);
            if (!$stmt->fetch()) {
                http_response_code(404);
                echo json_encode(["success" => false, "message" => "Customer ID not found."]);
                exit;
            }

            // Insert Payment
            $stmt = $pdo->prepare("INSERT INTO payments (customer_id, user_id, amount, method, status) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$customer_id, $user_id, $amount, $method_type, $status])) {
                http_response_code(201); // Created
                $payment_id = $pdo->lastInsertId();
                echo json_encode([
                    "success" => true, 
                    "message" => "Payment successfully recorded.", 
                    "data" => [
                        "payment_id" => $payment_id,
                        "customer_id" => $customer_id,
                        "amount" => $amount,
                        "method" => $method_type,
                        "status" => $status
                    ]
                ]);
            } else {
                http_response_code(503); // Service Unavailable
                echo json_encode(["success" => false, "message" => "Unable to record payment."]);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Database error.", "error" => $e->getMessage()]);
        }
    } else {
        http_response_code(400); // Bad Request
        echo json_encode(["success" => false, "message" => "Incomplete data. Required fields: customer_id, amount, method."]);
    }

} elseif ($method === 'GET') {
    // Allow fetching payments via API
    $customer_id = $_GET['customer_id'] ?? null;
    
    try {
        if ($customer_id) {
            $stmt = $pdo->prepare("SELECT * FROM payments WHERE customer_id = ? ORDER BY payment_date DESC");
            $stmt->execute([$customer_id]);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM payments ORDER BY payment_date DESC LIMIT 50");
            $stmt->execute();
        }
        
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        echo json_encode(["success" => true, "count" => count($records), "data" => $records]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Database error.", "error" => $e->getMessage()]);
    }

} else {
    // Method Not Allowed
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed. Use POST or GET."]);
}
?>
