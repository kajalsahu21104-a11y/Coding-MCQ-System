<?php
include 'config.php';

$identifier = $_POST['identifier'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email = ? OR phone = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $identifier, $identifier);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        // Increment login_count
        $update_stmt = $conn->prepare("UPDATE users SET login_count = COALESCE(login_count, 0) + 1 WHERE id = ?");
        $update_stmt->bind_param("i", $user['id']);
        $update_stmt->execute();
        $update_stmt->close();

        // Get updated login_count for session
        $count_stmt = $conn->prepare("SELECT login_count FROM users WHERE id = ?");
        $count_stmt->bind_param("i", $user['id']);
        $count_stmt->execute();
        $count_result = $count_stmt->get_result()->fetch_assoc();
        $_SESSION['login_count'] = $count_result['login_count'];
        $count_stmt->close();

        echo json_encode([
            'status' => 'success', 
            'user' => [
                'name' => $user['name'], 
                'email' => $user['email'],
                'login_count' => $_SESSION['login_count']
            ]
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid password']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'User not found']);
}
?>
