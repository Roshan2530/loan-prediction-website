<?php
include 'db.php';
session_start();

if (!isset($_SESSION["user_id"])) {
  header("Location: index.php");
  exit();
}

$user_id = (int)$_SESSION["user_id"];

// ✅ Always define defaults first (prevents "Undefined variable")
$fullName = "";
$email    = "";
$phone    = "";
$success  = "";
$error    = "";

// ✅ UPDATE (if submitted)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $fullName = trim($_POST["fullName"] ?? "");
  $email    = trim($_POST["email"] ?? "");
  $phone    = trim($_POST["phone"] ?? "");

  if ($fullName === "" || $email === "" || $phone === "") {
    $error = "All fields are required!";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Invalid email format!";
  } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
    $error = "Phone must be exactly 10 digits!";
  } else {
    // ✅ (optional) check duplicate email/phone for other users
    $check = $conn->prepare("SELECT id FROM users WHERE (email=? OR phone=?) AND id!=?");
    $check->bind_param("ssi", $email, $phone, $user_id);
    $check->execute();
    $dup = $check->get_result();

    if ($dup && $dup->num_rows > 0) {
      $error = "Email or phone already used by another account!";
    } else {
      $update = $conn->prepare("UPDATE users SET name=?, email=?, phone=? WHERE id=?");
      $update->bind_param("sssi", $fullName, $email, $phone, $user_id);

      if ($update->execute()) {
        $success = "Profile updated successfully!";
      } else {
        $error = "Update failed!";
      }
    }
    $check->close();
  }
}

// ✅ FETCH latest data
$stmt = $conn->prepare("SELECT name, email, phone FROM users WHERE id=? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res ? $res->fetch_assoc() : null;
$stmt->close();

if ($user) {
  $fullName = $user["name"] ?? $fullName;
  $email    = $user["email"] ?? $email;
  $phone    = $user["phone"] ?? $phone;
} else {
  // If session user_id doesn't exist in DB
  $error = $error ?: "User record not found. Please login again.";
  // Optional: force logout
  // header("Location: logout.php"); exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Profile - Loanify</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="css/navbar.css">
  <link rel="stylesheet" href="css/profile.css">

</head>

<body class="profile-page">
<header class="nav-wrap">
  <nav class="nav">

    <!-- Back Arrow -->
<a href="home.php">
  <ion-icon name="arrow-back-outline" class="back_logo"></ion-icon>
</a>

    <!-- Logo -->
 

    <button class="burger" id="menuToggle" aria-label="Open menu">
      <span></span><span></span><span></span>
    </button>

    <div class="links" id="navLinks">
      <a href="home.php#home" class="nav-item">Home</a>
      <a href="home.php#apply-loan" class="nav-item">Apply Loan</a>
      <a href="home.php#emi" class="nav-item">EMI Calculator</a>
      <a href="home.php#my-apps" class="nav-item">My Applications</a>
      <a href="home.php#contact" class="nav-item">Contact Us</a>

      <a class="" href="home.php#apply-loan">Apply Now</a>
      <a href="logout.php" id="logoutBtn" class="logout" title="Logout">➜]</a>
    </div>

  </nav>
</header>


<section class="profile-wrap">
  <div class="profile-card">

    <div class="profile-header">
      <div class="profile-avatar">
        <?= strtoupper(substr($fullName, 0, 1)); ?>
      </div>
      <h2><?= htmlspecialchars($fullName); ?></h2>
      <p>Manage your account details</p>
    </div>

    <form id="profileForm" method="POST"  autocomplete="on">

      <div class="form-group">
                <label>Full Name</label>
       <input type="text" name="fullName" value="<?= htmlspecialchars($fullName); ?>" required>


      </div>

      <div class="form-group">
        <label>Email</label>
      <input type="email" name="email" value="<?= htmlspecialchars($email); ?>" required>
      </div>

      <div class="form-group">
        <label>Phone</label>
<input type="text" name="phone"
       pattern="[0-9]{10}"
       maxlength="10"
       value="<?= htmlspecialchars($phone); ?>"
       required>   </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary">Save Changes</button>
      </div>

    <?php if(isset($success)) : ?>
  <p class="success-msg">✅ <?= $success ?></p>
<?php endif; ?>
<?php if(isset($error)) : ?>
  <p style="color:red;"><?= $error ?></p>
<?php endif; ?>
    </form>

  </div>
</section>

<script src="js/navbar.js?v=2" defer></script>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
