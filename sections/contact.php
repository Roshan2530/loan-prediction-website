<section id="contact" class="section">
  <div class="contact-wrap">
    <div class="contact-card">

      <!-- LEFT: Info -->
      <aside class="contact-aside">
        <span class="contact-badge">Contact Us</span>
        <h2>Need help?</h2>
        <p>
          Share your query and we’ll respond as soon as possible.
          You can also include your Application ID for faster support.
        </p>

        <div class="contact-box">
          <div class="contact-row">
            <span>Support Timing</span>
            <b>Mon–Sat, 10AM–7PM</b>
          </div>
          <div class="contact-row">
            <span>Typical Response</span>
            <b>Within 24–48 hrs</b>
          </div>
          <div class="contact-row">
            <span>Priority</span>
            <b>Application-related issues</b>
          </div>

          <div class="contact-bar">
            <div class="contact-fill" id="formFill" style="width:0%"></div>
          </div>

          <div class="contact-label">
            <span>Form Completion</span>
            <b id="formPct">0%</b>
          </div>

          <ul class="contact-tips">
            <li>✅ Add correct email & phone</li>
            <li>✅ Mention Application ID (if any)</li>
            <li>⚠️ Don’t share passwords/OTP</li>
          </ul>
        </div>
      </aside>

      <!-- RIGHT: Form -->
<div class="contact-form">
  <h3>Send a Message</h3>
  <p class="contact-subtitle">We’ll email you back with an update.</p>

  <form id="contactForm"
        class="contact-grid"
        method="POST"
       action="home.php#contact"
        novalidate>

    <div class="field">
      <label>Full Name</label>
      <input type="text"
             name="full_name"
             id="cName"
             placeholder="e.g., Roshan Modi"
             required>
      <small class="err" id="errName"></small>
    </div>

    <div class="field">
      <label>Email</label>
      <input type="email"
             name="email"
             id="cEmail"
             placeholder="e.g., roshan@gmail.com"
             required>
      <small class="err" id="errEmail"></small>
    </div>

    <div class="field">
      <label>Phone</label>
      <input type="tel"
             name="phone"
             id="cPhone"
             placeholder="10-digit mobile number"
             required>
      <small class="err" id="errPhone"></small>
    </div>

    <div class="field">
      <label>Application ID (optional)</label>
      <input type="text"
             name="application_id"
             id="cAppId"
             placeholder="e.g., #101">
    </div>

    <div class="field">
      <label>Reason</label>
      <select name="reason" id="cReason" required>
        <option value="">Select</option>
        <option value="Application Status">Application Status</option>
        <option value="EMI / Interest">EMI / Interest</option>
        <option value="Profile / Account">Profile / Account</option>
        <option value="Document Upload">Document Upload</option>
        <option value="Other">Other</option>
      </select>
      <small class="err" id="errReason"></small>
    </div>

    <div class="field full">
      <label>Message</label>
      <textarea name="message"
                id="cMsg"
                rows="5"
                placeholder="Write your message..."
                required></textarea>
      <small class="err" id="errMsg"></small>
    </div>

<div class="form-actions full">
  <button class="btn btn--primary" id="sendBtn" name="sendBtn" type="submit">Send Message</button>
  <button class="btn btn--soft" id="clearBtn" type="reset">Clear</button>
</div>

<div id="toast" class="toast">Message sent!</div>

    <p class="form-hint full">
      By submitting, you agree that we can contact you via email/phone for support.
    </p>

  </form>
</div>

    </div>
  </div>
</section>
