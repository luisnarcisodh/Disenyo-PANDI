<?php
/**
 * ==========================================
 * config.php (Database Connection - Improved)
 * ==========================================
 * Gumamit tayo ng PDO (PHP Data Objects) dahil ito ang mas 
 * professional at mas secure na way para maiwasan ang SQL Injection.
 */
$host = 'localhost';
$db   = 'disenyodb';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Return JSON error imbes na mag-crash ang page
    die(json_encode(['status' => 'error', 'message' => 'Database connection failed']));
}

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mas safe kumuha ng data kapag Fetch API ang ginamit mula sa JS
    $data = json_decode(file_get_contents("php://input"), true);
    
    // Fallback if standard form POST
    $email = $data['email'] ?? $_POST['email'] ?? '';
    $password = $data['password'] ?? $_POST['password'] ?? '';

    if(empty($email) || empty($password)){
        echo json_encode(['status' => 'error', 'message' => 'Email and Password are required.']);
        exit;
    }

    // Secure Hashing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $stmt->execute([$email, $hashed_password]);
        
        echo json_encode(['status' => 'success', 'message' => 'Signup successful!']);
    } catch(PDOException $e) {
        // Checking for duplicate email error (code 23000)
        if($e->getCode() == 23000) {
            echo json_encode(['status' => 'error', 'message' => 'Email already exists.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Registration failed.']);
        }
    }
}