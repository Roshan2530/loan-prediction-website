<?php
session_start();
if (!isset($_SESSION["user_id"])) {
  header("Location: index.php");
  exit();
}

?>
<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = $_POST['full_name'] ?? '';
    $email     = $_POST['email'] ?? '';
    $phone     = $_POST['phone'] ?? '';
    $application_id = $_POST['application_id'] ?? '';
    $reason    = $_POST['reason'] ?? '';
    $message   = $_POST['message'] ?? '';

    if ($full_name == "" || $email == "" || $phone == "" || $reason == "" || $message == "") {
        echo "All fields required";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO contact_messages
        (full_name, email, phone, application_id, reason, message)
        VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssss",
        $full_name,
        $email,
        $phone,
        $application_id,
        $reason,
        $message
    );

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo $stmt->error;
    }

    exit;   // IMPORTANT
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>

<script src="https://unpkg.com/lucide@latest"></script>
<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/home.css">
<link rel="stylesheet" href="css/apply_loan.css">
<link rel="stylesheet" href="css/emi.css">
<link rel="stylesheet" href="css/my_app.css">
<link rel="stylesheet" href="css/contact.css">
<link rel="stylesheet" href="css/footer.css">

</head>

<body>

<?php include_once "navbar.php"; ?>

<main class="page">

  <!-- HERO -->
<section class="hero hero--slider" id="home">
  <div class="hero-slider" id="heroSlider">

    <div class="slides">
      <div class="slide active">
  <img src="assets/slide1.jpg" alt="Slide 1">

      </div>

      <div class="slide">
  <img src="assets/slide2.jpg" alt="Slide 2">

      </div>

      <div class="slide">
        <img src="assets/slide3.jpg" alt="Slide 3">
      </div>
    </div>

    <!-- Dots -->
    <div class="dots" id="heroDots"></div>

  </div>
</section>


  <!-- CARDS -->
  <section class="grid">
    <div class="card">
      <span class="tag">Smart Borrowing</span>
      <h3>Apply Loans in Minutes</h3>

      <ul class="list">
        <li>Quick eligibility check</li>
        <li>Secure document upload</li>
        <li>Transparent interest rates</li>
        <li>Instant status updates</li>
      </ul>

      <div class="foot">
        Welcome back, <b><?= htmlspecialchars($_SESSION["user_name"]) ?></b>
      </div>
    </div>

    <div class="card">
      <span class="tag">Financial Tools</span>
      <h3>Plan Before You Borrow</h3>

      <ul class="list">
        <li>EMI & interest calculator</li>
        <li>Flexible tenure options</li>
        <li>Compare loan types</li>
        <li>Track repayment schedule</li>
      </ul>

      <div class="foot">Manage your finances wisely 💼</div>
    </div>
  </section>

  <!-- SECTIONS -->
  <section class="section" id="apply-loan">
    <?php include_once "sections/apply_loan.php"; ?>
  </section>

  <section class="section" id="emi">
    <?php include_once "sections/emi_calculator.php"; ?>
  </section>

  <section class="section" id="my-apps">
    <?php include_once "sections/my_applications.php"; ?>
  </section>

  <!-- ✅ FIX: Contact section id must be "contact" -->
  <section class="section" id="contact">
    <?php include_once "sections/contact.php"; ?>
  </section>

</main>

<footer class="footer-modern">
  <p>
    © <?= date("Y"); ?> Loanify · Designed & Developed by
    <span class="highlight">Roshan Modi</span>
  </p>
</footer>


<script src="js/navbar.js?v=2" defer></script>
<script src="js/emi.js?v=2" defer></script>
<script src="js/my_app.js?v=2" defer></script>
<script src="js/contact.js?v=2" defer></script>
<script src="js/home.js?v=2" defer></script>
<script src="js/apply_loan.js?v=2" defer></script>

<script>
  // lucide icons init (only if you used <i data-lucide="">)
  if (window.lucide) lucide.createIcons();
</script>

</body>
</html>
