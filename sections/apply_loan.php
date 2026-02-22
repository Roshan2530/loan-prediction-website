

<section id="apply-loan" class="section">
  <div class="apply-wrap">
    <div class="apply-card">

      <!-- LEFT: Prediction / Guidance -->
      <aside class="apply-aside">
        <span class="apply-badge">AI Eligibility Preview</span>
        <h2>Apply Loan + Instant Prediction</h2>
        <p>
          Fill the form and get a quick preview of approval probability.
          Final approval depends on verification and documents.
        </p>

        <div class="pred-box">
          <div class="pred-row">
            <span>Approval Probability</span>
            <b id="probText">--%</b>
          </div>

          <div class="pred-bar">
            <div class="pred-fill" id="probFill" style="width:0%"></div>
          </div>

          <div class="pred-label">
            <span>Status</span>
            <b id="labelText">--</b>
          </div>

          <p class="pred-hint">
            Idea: Use your ML model (Logistic Regression / RandomForest) to generate
            <b>approval_probability</b> and set <b>label</b> as Approved/Rejected.
          </p>

          <ul class="apply-tips">
            <li>✅ Higher CIBIL score increases chances</li>
            <li>✅ Lower loan_amount vs income_annum is safer</li>
            <li>✅ Assets improve approval probability</li>
            <li>⚠️ Very long loan_term may reduce chances</li>
          </ul>
        </div>
      </aside>

      <!-- RIGHT: Form -->
      <div class="apply-form">
        <h3>Applicant Details</h3>
<form class="form-grid" id="loanForm" method="post" action="api/api.php">

          <div class="field">
            <label>Full Name</label>
            <input type="text" name="full_name" placeholder="Enter your full name" required>
          </div>

          <div class="field">
            <label>Email</label>
            <input type="email" name="email" placeholder="name@example.com" required>
          </div>

          <div class="field">
            <label>No. of Dependents</label>
            <input type="number" name="no_of_dependents" min="0" placeholder="e.g., 2" required>
          </div>

          <div class="field">
            <label>Education</label>
            <select name="education" required>
              <option value="">Select</option>
              <option value="1">Graduate</option>
              <option value="0">Not Graduate</option>
            </select>
          </div>

          <div class="field">
            <label>Self Employed</label>
            <select name="self_employed" required>
              <option value="">Select</option>
              <option value="1">Yes</option>
              <option value="0">No</option>
            </select>
          </div>

          <div class="field">
            <label>Income (per annum) ₹</label>
            <input type="number" name="income_annum" min="0" placeholder="e.g., 9600000" required>
          </div>

          <div class="field">
            <label>Loan Amount ₹</label>
            <input type="number" name="loan_amount" min="0" placeholder="e.g., 29900000" required>
          </div>

          <div class="field">
            <label>Loan Term (months)</label>
            <input type="number" name="loan_term" min="1" placeholder="e.g., 12" required>
          </div>

          <div class="field">
            <label>CIBIL Score</label>
            <input type="number" name="cibil_score" min="300" max="900" placeholder="300 - 900" required>
          </div>

          <div class="field">
            <label>Assets ₹</label>
            <input type="number" name="assets" min="0" placeholder="e.g., 50700000" required>
          </div>

          <!-- Hidden fields -->
          <input type="hidden" name="prediction" value="">
          <input type="hidden" name="label" value="">
          <input type="hidden" name="approval_probability" value="">

          <div class="form-actions">
            <button class="btn btn--primary" type="submit">Submit + Predict</button>
            <button class="btn btn--soft" type="reset">Clear</button>
          </div>
<!-- Pretty Result Box -->
<div class="pred-result" id="predResult" style="display:none;">
  <div class="pred-pill" id="predPill">--</div>

  <div class="pred-meta">
    <div><span>Application ID</span><b id="appIdText">--</b></div>
    <div><span>Probability</span><b id="probPretty">--%</b></div>
  </div>

  <small class="pred-note" id="predNote"></small>
</div>
          <p class="form-hint">
            We’ll store your application with prediction + probability in database.
          </p>
        </form>
      </div>

    </div>
  </div>
</section>
