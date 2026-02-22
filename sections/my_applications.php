<?php
// sections/my_applications.php
// session_start() must be in home.php

if (!isset($_SESSION["user_id"])) {
  echo '<div style="padding:20px; font-weight:800; color:#ef4444;">Please login to view your applications.</div>';
  return;
}

// Include DB FIRST
include "db.php";


// 1️⃣ Get email from users table using user_id
$user_id = $_SESSION["user_id"];

$stmtUser = $conn->prepare("SELECT email FROM users WHERE id = ?");
$stmtUser->bind_param("i", $user_id);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();

if ($resultUser->num_rows === 0) {
  echo "<div style='padding:20px;'>User not found.</div>";
  return;
}

$userData = $resultUser->fetch_assoc();
$userEmail = $userData["email"];

$stmtUser->close();


// 2️⃣ Fetch this user's loan applications
$stmt = $conn->prepare("SELECT * FROM loan_applications WHERE email = ? ORDER BY id DESC");
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$result = $stmt->get_result();

// Stats + rows
$rows = [];
$total = 0;
$approved = 0;
$rejected = 0;
$pending = 0;

while ($row = $result->fetch_assoc()) {
  $rows[] = $row;
  $total++;

  $status = $row["label"] ?? "Pending";
  if ($status === "Approved") $approved++;
  elseif ($status === "Rejected") $rejected++;
  else $pending++;
}

$stmt->close();
$conn->close();

$approvalRate = $total > 0 ? round(($approved / $total) * 100) : 0;
?>
<style>
/* Badge colors (section only) */
.badge{
  padding:6px 10px;
  border-radius:999px;
  font-weight:900;
  font-size:12px;
  display:inline-block;
  border: 1px solid transparent;
}
.badge.approved{
  background: rgba(34,197,94,.15);
  color:#16a34a;
  border-color: rgba(34,197,94,.30);
}
.badge.rejected{
  background: rgba(239,68,68,.15);
  color:#dc2626;
  border-color: rgba(239,68,68,.30);
}
.badge.pending{
  background: rgba(250,204,21,.15);
  color:#a16207;
  border-color: rgba(250,204,21,.30);
}
.table-wrap{ overflow:auto; }
</style>

<section id="my-apps" class="section">
  <div class="apps-wrap">
    <div class="apps-card">

      <!-- LEFT: Summary / Guidance -->
      <aside class="apps-aside">
        <span class="apps-badge">My Loan Applications</span>
        <h2>Track Status + History</h2>
        <p>
          View all your submitted applications in one place. Keep an eye on
          status updates and expected timelines.
        </p>

        <div class="apps-box">
          <div class="apps-row">
            <span>Total Applications</span>
            <b><span id="totalApps"><?= $total ?></span></b>
          </div>

          <div class="apps-row">
            <span>Pending</span>
            <b><span id="pendingApps"><?= $pending ?></span></b>
          </div>

          <div class="apps-row">
            <span>Approved</span>
            <b><span id="approvedApps"><?= $approved ?></span></b>
          </div>

          <div class="apps-row">
            <span>Rejected</span>
            <b><span id="rejectedApps"><?= $rejected ?></span></b>
          </div>

          <div class="apps-bar">
            <div class="apps-fill" id="approvedFill" style="width:<?= $approvalRate ?>%"></div>
          </div>

          <div class="apps-label">
            <span>Approval Rate</span>
            <b id="approvedShare"><?= $approvalRate ?>%</b>
          </div>

          <p class="apps-hint">
            Tip: Improve approval chances by keeping <b>CIBIL high</b> and <b>EMI under control</b>.
          </p>

          <ul class="apps-tips">
            <li>✅ Pending: review/verification in progress</li>
            <li>✅ Approved: offer generated or disbursed soon</li>
            <li>⚠️ Rejected: check eligibility and apply again</li>
          </ul>
        </div>
      </aside>

      <!-- RIGHT: Table -->
      <div class="apps-table">
        <h3>My Applications</h3>
        <p class="apps-subtitle">Track all your submitted loan applications here.</p>

        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th>Application ID</th>
                <th>Amount</th>
                <th>Tenure</th>
                <th>Status</th>
                <th>Probability</th>
    
              </tr>
            </thead>

            <tbody id="appsBody">
              <?php if (count($rows) === 0): ?>
                <tr>
                  <td colspan="6" style="text-align:center; padding:18px; font-weight:900; color:#64748b;">
                    No applications found for <?= htmlspecialchars($userEmail) ?>.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($rows as $r):
                  $status = $r["label"] ?? "Pending";
                  $badgeClass = strtolower($status);

                  // approval_probability stored as 0.2147 => 21%
                  $probPercent = isset($r["approval_probability"])
                    ? round(((float)$r["approval_probability"]) * 100)
                    : null;
                ?>
                  <tr>
                    <td>#<?= (int)$r["id"] ?></td>
                    <td>₹<?= number_format((float)$r["loan_amount"]) ?></td>
                    <td><?= (int)$r["loan_term"] ?> months</td>
                    <td>
                      <span class="badge <?= $badgeClass ?>">
                        <?= htmlspecialchars($status) ?>
                      </span>
                    </td>
                    <td><?= $probPercent !== null ? $probPercent . "%" : "--" ?></td>
                 
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <p class="form-hint">
          Status updates may take 24–48 hours depending on verification.
        </p>
      </div>

    </div>
  </div>
</section>

<script>
function viewApp(id){
  // ✅ create this page later if you want full details
  // website/sections/application_view.php?id=123
  window.location.href = "sections/application_view.php?id=" + id;
}
</script>