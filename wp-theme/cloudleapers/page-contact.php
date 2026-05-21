<?php
/**
 * Template Name: Contact
 */
get_header(); ?>

<!-- HEAD -->
<section class="page-head page-head--split">
  <div class="container">
    <div class="page-head__inner">
      <div>
        <div class="page-head__crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span>/</span> <span>Contact</span></div>
        <span class="eyebrow">Get in touch</span>
        <h1 id="demo">Talk to us, or book a 30-minute demo.</h1>
        <p class="lede">Everything you share stays confidential. You'll hear back from a partner (not a sales rep) inside one business day.</p>
      </div>
      <div class="page-head__visual" aria-hidden="true">
        <svg viewBox="0 0 560 440" xmlns="http://www.w3.org/2000/svg">
          <defs><linearGradient id="ct-grad" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#15B5A8"/><stop offset="100%" stop-color="#0E6E73"/></linearGradient></defs>
          <circle cx="280" cy="220" r="180" fill="none" stroke="#0E6E73" stroke-opacity="0.08" stroke-dasharray="2 8"/>
          <g><rect x="60" y="120" width="200" height="80" rx="14" fill="#1B3340"/><text x="80" y="148" font-family="JetBrains Mono, monospace" font-size="9" letter-spacing="2" fill="#15B5A8">YOU</text><rect x="80" y="160" width="160" height="4" rx="2" fill="#fff" opacity="0.7"/><rect x="80" y="172" width="120" height="4" rx="2" fill="#fff" opacity="0.5"/></g>
          <g><rect x="300" y="240" width="200" height="80" rx="14" fill="url(#ct-grad)"/><text x="320" y="268" font-family="JetBrains Mono, monospace" font-size="9" letter-spacing="2" fill="#fff" opacity="0.75">PARTNER · 1 BIZ DAY</text><rect x="320" y="280" width="140" height="4" rx="2" fill="#fff" opacity="0.85"/><rect x="320" y="292" width="160" height="4" rx="2" fill="#fff" opacity="0.7"/></g>
          <text x="280" y="400" text-anchor="middle" font-family="JetBrains Mono, monospace" font-size="10" letter-spacing="2" fill="#6B7B82">NO SDRS · NO CRM INTERCEPT · DIRECT</text>
        </svg>
      </div>
    </div>

    <?php cloudleapers_stats_strip(); ?>
  </div>
</section>

<!-- CONTACT GRID -->
<section style="padding-top: 30px;">
  <div class="container">
    <div class="contact-grid">

      <!-- FORM -->
      <div class="reveal">
        <span class="eyebrow">Send a brief</span>
        <h2 style="font-size: 32px; margin-top: 14px;">A few details. One business day. Real reply.</h2>
        <p style="margin-top: 14px; color: var(--ink-soft);">Everything you share stays with the four partners. We don't pass briefs to a CRM, an SDR pool, or a partner network.</p>

        <div class="form" style="margin-top: 32px;">
          <div class="form__row">
            <div>
              <label for="cf-name">Your name</label>
              <input type="text" id="cf-name" name="name" placeholder="Full name" />
            </div>
            <div>
              <label for="cf-email">Work email</label>
              <input type="email" id="cf-email" name="email" placeholder="you@company.com" />
            </div>
          </div>

          <div class="form__row">
            <div>
              <label for="cf-company">Company</label>
              <input type="text" id="cf-company" name="company" placeholder="Company name" />
            </div>
            <div>
              <label for="cf-role">Your role</label>
              <input type="text" id="cf-role" name="role" placeholder="e.g. Head of Data, CTO, Programme Lead" />
            </div>
          </div>

          <div>
            <label for="cf-interest">What can we help with?</label>
            <select id="cf-interest" name="interest">
              <option value="sales">Talk to us about a migration</option>
              <option value="demo">Book a live demo of the Leap Suite</option>
              <option value="resources">Resource planning — augment my team</option>
              <option value="discovery">Scope a 2-week paid discovery</option>
              <option value="general">General enquiry</option>
            </select>
          </div>

          <!-- Conditional fields -->
          <div id="cf-migration-fields" class="form__conditional" style="display:none;">
            <div>
              <label for="cf-scope">Approximate scope</label>
              <select id="cf-scope" name="scope">
                <option value="">Select</option>
                <option value="small">Small (&lt; 50 jobs / pipelines)</option>
                <option value="medium">Medium (50–200 jobs)</option>
                <option value="large">Large (200+ jobs)</option>
                <option value="unsure">Not sure yet</option>
              </select>
            </div>
          </div>

          <div id="cf-demo-fields" class="form__conditional" style="display:none;">
            <div>
              <label for="cf-demo-date">Preferred demo date</label>
              <input type="text" id="cf-demo-date" name="demo_date" placeholder="e.g. Next Tuesday, any morning this week" />
            </div>
          </div>

          <div id="cf-resources-fields" class="form__conditional" style="display:none;">
            <div>
              <label for="cf-team-size">How many engineers do you need?</label>
              <select id="cf-team-size" name="team_size">
                <option value="">Select</option>
                <option value="1-2">1–2</option>
                <option value="3-5">3–5</option>
                <option value="6+">6+</option>
                <option value="unsure">Let's discuss</option>
              </select>
            </div>
          </div>

          <div id="cf-discovery-fields" class="form__conditional" style="display:none;">
            <div>
              <label for="cf-timeline">When do you want to start?</label>
              <input type="text" id="cf-timeline" name="timeline" placeholder="e.g. ASAP, next month, Q3" />
            </div>
          </div>

          <div>
            <label for="cf-msg">Tell us a bit about your migration</label>
            <textarea id="cf-msg" name="message" placeholder="Rough scope, timelines, what's blocking you, anything you've already tried…"></textarea>
          </div>

          <div class="form__submit">
            <button type="button" class="btn btn--primary" onclick="cfSubmit()">Send brief <span class="arr">→</span></button>
            <span style="font-family: var(--mono); font-size: 11.5px; letter-spacing: 0.12em; text-transform: uppercase; color: var(--muted);">Reply inside 1 business day</span>
          </div>
          <p id="cf-confirm" style="display:none; margin-top:14px; padding:14px 18px; background: rgba(14, 110, 115, 0.08); border-left: 3px solid var(--teal); border-radius: var(--r-sm); font-size: 14.5px; color: var(--ink);">
            <strong>Got it.</strong> Your brief is queued — Chandrasekhar (Head of Client Strategy) will reply inside one business day.
          </p>
        </div>
      </div>

      <!-- CONTACT CARD -->
      <div class="reveal">
        <div class="contact-card">
          <span class="eyebrow" style="color: var(--teal-bright);">Direct lines</span>
          <h3>Skip the form. Reach a partner.</h3>
          <p>Every address below routes to one of the four partners — no SDR layer, no auto-responder, no CRM intercept.</p>
          <ul class="cc-list">
            <li><span class="cc-lbl">Sales</span><span class="cc-val"><a href="mailto:sales@cloudleapers.com" style="color:#fff; border-bottom: 1px dashed rgba(255,255,255,0.4);">sales@cloudleapers.com</a></span></li>
            <li><span class="cc-lbl">Demos</span><span class="cc-val"><a href="mailto:demo@cloudleapers.com" style="color:#fff; border-bottom: 1px dashed rgba(255,255,255,0.4);">demo@cloudleapers.com</a></span></li>
            <li><span class="cc-lbl">Tech</span><span class="cc-val"><a href="mailto:tech@cloudleapers.com" style="color:#fff; border-bottom: 1px dashed rgba(255,255,255,0.4);">tech@cloudleapers.com</a></span></li>
            <li><span class="cc-lbl">Hiring</span><span class="cc-val"><a href="mailto:careers@cloudleapers.com" style="color:#fff; border-bottom: 1px dashed rgba(255,255,255,0.4);">careers@cloudleapers.com</a></span></li>
          </ul>
        </div>

        <div style="margin-top: 24px; padding: 26px 28px; background: var(--surface); border: 1px solid var(--line); border-radius: var(--r-lg);">
          <span class="eyebrow">What happens next</span>
          <ol style="margin: 14px 0 0; padding-left: 20px; color: var(--ink-soft); font-size: 14.5px; line-height: 1.7;">
            <li><strong style="color: var(--ink);">Inside 1 business day</strong> — a partner replies.</li>
            <li><strong style="color: var(--ink);">15-min orientation call</strong> — we sanity-check fit.</li>
            <li><strong style="color: var(--ink);">Live demo or paid discovery</strong> — your call.</li>
          </ol>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- TRUST STRIP -->
<section style="padding-top: 80px;">
  <div class="container" style="text-align:center;">
    <span class="eyebrow">For the record</span>
    <h2 style="font-size: 30px; margin-top: 14px; max-width: 700px; margin-left:auto; margin-right:auto;">No SDR scripts. No outsourced sales. No surprise rate cards.</h2>
    <p class="lede" style="max-width: 720px; margin: 18px auto 0;">CloudLeapers is partner-led from first email through cut-over.</p>
  </div>
</section>

<script>
  // Form submission — sends mailto to team.
  function cfSubmit() {
    var name = document.getElementById('cf-name').value.trim();
    var email = document.getElementById('cf-email').value.trim();
    var msg = document.getElementById('cf-msg').value.trim();
    if (!name || !email) {
      alert('Please add your name and a work email so we can reply.');
      return;
    }
    var emailPattern = /^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/;
    if (!emailPattern.test(email)) {
      alert('Please enter a valid work email address.');
      return;
    }
    var interest = document.getElementById('cf-interest').value;
    var company = document.getElementById('cf-company').value.trim();
    var role = document.getElementById('cf-role').value.trim();
    var subject = encodeURIComponent('CloudLeapers Contact: ' + interest + ' — ' + name);
    var body = encodeURIComponent(
      'Name: ' + name + '\n' +
      'Email: ' + email + '\n' +
      'Company: ' + company + '\n' +
      'Role: ' + role + '\n' +
      'Interest: ' + interest + '\n' +
      'Message: ' + msg
    );
    var recipients = 'gcs7788@gmail.com,dukestudios.fl@gmail.com,Jithendra512@gmail.com';
    window.location.href = 'mailto:' + recipients + '?subject=' + subject + '&body=' + body;
    var c = document.getElementById('cf-confirm');
    c.style.display = 'block';
    c.scrollIntoView({behavior:'smooth', block:'center'});
    ['cf-name','cf-email','cf-company','cf-role','cf-msg'].forEach(function(id){
      var el = document.getElementById(id); if (el) el.value = '';
    });
  }

  // Hash-based pre-selection
  if (window.location.hash === '#demo') {
    document.addEventListener('DOMContentLoaded', function(){
      var sel = document.getElementById('cf-interest');
      if (sel) { sel.value = 'demo'; toggleConditional(); }
    });
  }

  // Conditional field visibility
  function toggleConditional() {
    var val = document.getElementById('cf-interest').value;
    var sections = {
      'sales': 'cf-migration-fields',
      'demo': 'cf-demo-fields',
      'resources': 'cf-resources-fields',
      'discovery': 'cf-discovery-fields'
    };
    document.querySelectorAll('.form__conditional').forEach(function(el) { el.style.display = 'none'; });
    if (sections[val]) {
      document.getElementById(sections[val]).style.display = 'block';
    }
  }
  document.getElementById('cf-interest').addEventListener('change', toggleConditional);
</script>

<?php get_footer(); ?>
