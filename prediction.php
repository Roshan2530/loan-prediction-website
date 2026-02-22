<?php
session_start();

$data = $_SESSION["prediction_result"] ?? null;

if (!$data) {
    header("Location: sections/apply_loan.php");
    exit;
}

$percent = round($data["probability"] * 100);
?>

<!DOCTYPE html>
<html>
<head>
<title>Loan Prediction Result</title>
<style>
body{
  font-family: Arial;
  background: #f3f4f6;
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}

.result-card{
  background:white;
  padding:40px;
  border-radius:20px;
  box-shadow:0 20px 60px rgba(0,0,0,0.1);
  text-align:center;
  width:400px;
}

.result-card h1{
  font-size:28px;
}

.approved{ color: green; }
.rejected{ color: red; }

.prob{
  margin-top:10px;
  font-size:20px;
  font-weight:bold;
}

.btn{
  margin-top:20px;
  padding:10px 20px;
  border:none;
  border-radius:10px;
  background:#4f46e5;
  color:white;
  cursor:pointer;
}
</style>
</head>
<body>

<div class="result-card">
  <h1 class="<?= strtolower($data['label']) ?>">
    <?= $data["label"] === "Approved" ? "✅ Approved" : "❌ Rejected" ?>
  </h1>

  <div class="prob">
    Approval Probability: <?= $percent ?>%
  </div>

  <p>Application ID: <?= $data["application_id"] ?></p>

  <button class="btn" onclick="window.location.href='home.php#apply_loan'">
    Apply Again
  </button>
</div>

</body>
</html>