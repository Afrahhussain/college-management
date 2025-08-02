<?php
session_start();
require_once __DIR__ . '/config/db.php';

// POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: register.php");
  exit;
}

$name  = trim($_POST['name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$role  = trim($_POST['role'] ?? '');
$branch = trim($_POST['branch'] ?? '');
$designation = trim($_POST['designation'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['password_confirm'] ?? '';

$allowed = ['faculty','hod','incharge','admin'];

if ($name === '' || $email === '' || $role === '' || $password === '' || $confirm === '') {
  $_SESSION['error'] = "Please fill all required fields.";
  header("Location: register.php"); exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $_SESSION['error'] = "Invalid email."; header("Location: register.php"); exit;
}
if (!in_array($role, $allowed, true)) {
  $_SESSION['error'] = "Role not allowed for self-registration."; header("Location: register.php"); exit;
}
if ($password !== $confirm) {
  $_SESSION['error'] = "Passwords do not match."; header("Location: register.php"); exit;
}

// Dup email
$sql = "SELECT id FROM users WHERE email=?";
$st = $conn->prepare($sql); $st->bind_param('s',$email); $st->execute();
$rs = $st->get_result();
if ($rs && $rs->num_rows>0) {
  $_SESSION['error']="Email already exists."; header("Location: register.php"); exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$status = 'pending';
$ins = $conn->prepare("INSERT INTO users (name,email,password,role,branch,designation,status) VALUES (?,?,?,?,?,?,?)");
$ins->bind_param('sssssss', $name,$email,$hash,$role,$branch,$designation,$status);
if ($ins->execute()) {
  $_SESSION['flash_success']="Registration submitted. Wait for admin approval.";
  header("Location: login.php"); exit;
}
$_SESSION['error']="Registration failed."; header("Location: register.php"); exit;
