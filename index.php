<?php
session_start();
include "db.php";

// ✅ If already logged in, go to home
if (isset($_SESSION["user_id"])) {
    header("Location: home.php");
    exit();
}

$msg = "";
$msgType = "";
$mode = "login"; // default UI view

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    // ================= SIGNUP =================
    if ($action === "signup") {
        $mode = "signup"; // ✅ stay on signup unless success

        $full_name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $password = $_POST["password"] ?? "";
        $confirm_password = $_POST["confirm_password"] ?? "";

        // ✅ validations
        if ($full_name === "" || $email === "" || $phone === "" || $password === "" || $confirm_password === "") {
            $msg = "All fields are required!";
            $msgType = "error";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $msg = "Invalid email format!";
            $msgType = "error";
        } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
            $msg = "Phone must be exactly 10 digits!";
            $msgType = "error";
        } elseif (strlen($password) < 6) {
            $msg = "Password must be at least 6 characters!";
            $msgType = "error";
        } elseif ($password !== $confirm_password) {
            $msg = "Passwords do not match!";
            $msgType = "error";
        } else {

            // ✅ check duplicate email OR phone
            $check = $conn->prepare("SELECT email, phone FROM users WHERE email = ? OR phone = ?");
            $check->bind_param("ss", $email, $phone);
            $check->execute();
            $res = $check->get_result();

            if ($res->num_rows > 0) {
                // find which one matches for better message
                $row = $res->fetch_assoc();
                if ($row["email"] === $email) {
                    $msg = "Email already registered!";
                } else {
                    $msg = "Phone number already registered!";
                }
                $msgType = "error";
                $mode = "signup"; // ✅ stay on signup
            } else {

                // ✅ INSERT (NO HASH)
                $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $full_name, $email, $phone, $password);

                if ($stmt->execute()) {
                    $msg = "Signup Successful! Please login.";
                    $msgType = "success";
                    $mode = "login"; // ✅ go to login view after success
                } else {
                    $msg = "Something went wrong!";
                    $msgType = "error";
                    $mode = "signup"; // ✅ stay on signup
                }
                $stmt->close();
            }
            $check->close();
        }
    }

    // ================= LOGIN =================
    if ($action === "login") {
        $mode = "login"; // ✅ stay on login if error

        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($email === "" || $password === "") {
            $msg = "Email and password are required!";
            $msgType = "error";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $msg = "Invalid email format!";
            $msgType = "error";
        } else {

            $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->bind_result($uid, $uname, $db_password);
            $stmt->fetch();
            $stmt->close();

            // ✅ plain-text comparison (NO HASH)
            if ($uid && $password === $db_password) {
                $_SESSION["user_id"] = $uid;
                $_SESSION["user_name"] = $uname;
                $_SESSION["user_email"] = $email;

                header("Location: home.php");
                exit();
            } else {
                $msg = "Invalid Email or Password!";
                $msgType = "error";
                $mode = "login"; // ✅ stay on login
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login / Signup Vertical Slider</title>
  <link rel="stylesheet" href="css/auth.css" />
</head>
<body>

<div class="container" id="container" data-mode="<?= htmlspecialchars($mode) ?>">

    <!-- LEFT PANEL -->
 <div class="left-panel">
  <h2>Welcome to Loan Prediction Website</h2>
 <button id="showLogin" class="outline-btn">Login</button>

  <button id="showSignup" class="outline-btn">Sign Up</button>


 
</div>


    <!-- RIGHT PANEL (Forms Slide Up/Down here) -->
    <div class="right-panel">
<div class="forms-wrapper">

  <!-- LOGIN FORM (FIRST) -->
  <div class="form-box">
    <h2>Login</h2>
    <form method="POST">
      <input type="hidden" name="action" value="login">

      <input type="email" name="email" placeholder="Enter Email" required />
      <input type="password" name="password" placeholder="Enter Password" required />
      <button type="submit">Login</button>
    </form>
  </div>

  <!-- SIGNUP FORM (SECOND) -->
  <div class="form-box">
    <h2>Sign Up</h2>
    <form method="POST">
      <input type="hidden" name="action" value="signup">

      <input type="text" name="name" placeholder="Full Name" required />
      <input type="email" name="email" placeholder="Email" required />
<input type="tel" name="phone" placeholder="Phone" pattern="[0-9]{10}" maxlength="10" required />

      <input type="password" name="password" placeholder="Create Password" required />
      <input type="password" name="confirm_password" placeholder="Confirm Password" required />
      <button type="submit">Create Account</button>
    </form>
  </div>
  <?php if (!empty($msg)) { ?>
          <div class="msg <?= htmlspecialchars($msgType) ?>">
            <?= htmlspecialchars($msg) ?>
          </div>
        <?php } ?>

</div>


</div>


  </div>

  <script src="js/auth.js"></script>
</body>
</html>
