<section class="emi-wrap" id="emi">
  <div class="emi-card">

    <!-- LEFT: Preview / Guidance -->
    <aside class="emi-aside">
      <span class="emi-badge">Smart EMI Preview</span>
      <h2>EMI Calculator + Breakdown</h2>
      <p>
        Enter amount, rate, and tenure to instantly calculate your EMI.
        See how much interest you’ll pay over time.
      </p>

      <div class="emi-box">
        <div class="emi-row">
          <span>Monthly EMI</span>
          <b>₹ <span id="emiText">--</span></b>
        </div>

        <div class="emi-row">
          <span>Total Interest</span>
          <b>₹ <span id="interestText">--</span></b>
        </div>

        <div class="emi-row">
          <span>Total Payment</span>
          <b>₹ <span id="totalText">--</span></b>
        </div>

        <div class="emi-bar">
          <div class="emi-fill" id="interestFill" style="width:0%"></div>
        </div>

        <div class="emi-label">
          <span>Interest Share</span>
          <b id="interestShare">--%</b>
        </div>

        <p class="emi-hint">
          Tip: Keep EMI under <b>35% of your monthly income</b> for safer approval.
        </p>

        <ul class="emi-tips">
          <li>✅ Longer tenure reduces EMI but increases interest</li>
          <li>✅ Higher down-payment reduces EMI</li>
          <li>✅ Lower interest rate saves total cost</li>
          <li>⚠️ Too high EMI impacts loan approval chances</li>
        </ul>
      </div>
    </aside>

    <!-- RIGHT: Inputs -->
    <div class="emi-form">
      <h3>Calculate Your EMI</h3>

      <form class="form-grid" onsubmit="event.preventDefault(); calcEMI();">
        <div class="field">
          <label>Loan Amount (₹)</label>
          <input type="number" id="loanAmount" min="0" placeholder="e.g., 500000" required>
        </div>

        <div class="field">
          <label>Interest Rate (% per year)</label>
          <input type="number" id="interestRate" min="0" step="0.1" placeholder="e.g., 8.5" required>
        </div>

        <div class="field">
          <label>Loan Term (months)</label>
          <input type="number" id="loanTenure" min="1" placeholder="e.g., 60" required>
        </div>

        <div class="form-actions">
          <button class="btn btn--primary" type="submit">Calculate</button>
          <button class="btn btn--soft" type="reset" onclick="resetEmi()">Clear</button>
        </div>

        <p class="form-hint">
          EMI is an estimate. Final EMI depends on bank processing & exact rate.
        </p>
      </form>
    </div>

  </div>
</section>
