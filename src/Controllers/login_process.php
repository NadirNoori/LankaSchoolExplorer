
<?php

session_start();

require_once __DIR__ . '/../../Config/DBConnection.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /LankaSchoolExplorer/src/Views/admin-ui.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header("Location: /LankaSchoolExplorer/src/Views/admin-ui.php?error=empty");
    exit;
}

$stmt = $conn->prepare(
    "SELECT id, email, password FROM admins WHERE email = ?"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if ($admin && password_verify($password, $admin['password'])) {

    session_regenerate_id(true);

    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_email'] = $admin['email'];

    header("Location: /LankaSchoolExplorer/src/Views/admin-dashboard.php");
    exit;

} else {

    header("Location: /LankaSchoolExplorer/src/Views/admin-ui.php?error=invalid");
    exit;
}

?>
