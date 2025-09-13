<?php
session_start(); 

include 'includes/db_connection.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Both username and password are required.";
        header("Location: index.php");
        exit;
    }


    $sql = "SELECT user_id, username, password_hash FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        $_SESSION['error'] = "Database error: " . $conn->error;
        header("Location: index.php");
        exit;
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // Verify the password
        if (password_verify($password, $user['password_hash'])) {
            
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];


             header("Location: Dash.php"); 
            exit;
        } else {
            
            $_SESSION['error'] = "Incorrect username or password.";
            header("Location: index.php");
            exit;
        }
    } else {
        
        $_SESSION['error'] = "Incorrect username or password.";
        header("Location: index.php");
        exit;
    }

    $stmt->close();
    $conn->close();

} else {
    
    header("Location: index.php");
    exit;
}
?>
