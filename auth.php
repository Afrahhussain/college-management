<?php
session_start();
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: login.php"); exit;
}

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
  $_SESSION['error']="Email and password required."; header("Location: login.php"); exit;
}

$sql = "SELECT id,name,password,role,status FROM users WHERE email=?";
$st = $conn->prepare($sql); $st->bind_param('s',$email); $st->execute();
$rs = $st->get_result();
if ($rs && $u = $rs->fetch_assoc()) {
  if ($u['status'] !== 'approved') {
    $_SESSION['error']="Account not approved.";
    header("Location: login.php"); exit;
  }
  if (password_verify($password, $u['password'])) {
    $_SESSION['user'] = ['id'=>(int)$u['id'],'name'=>$u['name'],'role'=>$u['role']];
    $_SESSION['LAST_ACTIVITY']=time();
    if ($u['role']==='admin') { header("Location: dashboard/admin/index.php"); }
    elseif (in_array($u['role'],['faculty','hod','incharge'])) { header("Location: dashboard/faculty/index.php"); }
    else { header("Location: dashboard/admin/index.php"); } // placeholder
    exit;
  }
}
$_SESSION['error']="Invalid credentials."; header("Location: login.php"); exit;
