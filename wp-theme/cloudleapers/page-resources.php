<?php
/**
 * Template Name: Resources
 */
get_header(); ?>

<!-- HEAD -->
<section class="page-head page-head--split">
  <div class="container">
    <div class="page-head__inner">
      <div>
        <div class="page-head__crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span>/</span> <span>Resource Planning</span></div>
        <span class="eyebrow">Resource Planning</span>
        <h1>Senior, certified engineers. Embedded in your team for the long term.</h1>
        <p class="lede">Sometimes you don't need a vendor — you need engineers. Our Resource Planning practice deploys our trained, Snowflake-certified data and AI engineers into client teams for the long term.</p>
      </div>
      <div class="page-head__visual" aria-hidden="true">
        <svg viewBox="0 0 460 380" xmlns="http://www.w3.org/2000/svg">
          <defs><linearGradient id="rp-grad" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#15B5A8"/><stop offset="100%" stop-color="#0E6E73"/></linearGradient></defs>
          <circle cx="230" cy="190" r="160" fill="none" stroke="#0E6E73" stroke-opacity="0.08" stroke-dasharray="2 7"/>
          <rect x="60" y="80" width="340" height="220" rx="14" fill="none" stroke="#0E6E73" stroke-width="1.5" stroke-dasharray="5 5" opacity="0.4"/>
          <text x="80" y="110" font-family="JetBrains Mono, monospace" font-size="10" letter-spacing="2" fill="#6B7B82">YOUR TEAM</text>
          <g><circle cx="240" cy="160" r="24" fill="url(#rp-grad)"/><circle cx="240" cy="155" r="7.5" fill="#fff"/></g>
          <g><circle cx="300" cy="160" r="24" fill="url(#rp-grad)"/><circle cx="300" cy="155" r="7.5" fill="#fff"/></g>
          <g><circle cx="360" cy="160" r="24" fill="url(#rp-grad)"/><circle cx="360" cy="155" r="7.5" fill="#fff"/></g>
          <text x="230" y="335" text-anchor="middle" font-family="JetBrains Mono, monospace" font-size="9" letter-spacing="2" fill="#6B7B82">EMBEDDED · LONG-TERM · SENIOR</text>
        </svg>
      </div>
    </div>

    <?php cloudleapers_stats_strip(); ?>
  </div>
</section>

<!-- WHO IT'S FOR -->
<section>
  <div class="container">
    <div class="split">
      <div class="reveal">
        <span class="eyebrow">Who this is for</span>
        <h2>Three signals you need embedded engineers, not a project.</h2>
        <ul class="bullet-list">
          <li><strong>You own the migration. You need horsepower.</strong> The technical strategy is yours. You need senior engineers who can execute against your roadmap from week one.</li>
          <li><strong>You're hiring slower than the work is arriving.</strong> Embed our engineers, scale up cleanly, transition to permanent hires later.</li>
          <li><strong>You need a multi-year capability, not a 12-week project.</strong> Our engineers stay as long as you need them.</li>
        </ul>
      </div>
      <div class="reveal">
        <h3>Who you'll get</h3>
        <p>Snowflake-certified, ETL-native, AI-fluent. We don't subcontract. The person you interview is the person who shows up.</p>
        <div class="stats" style="margin-top: 30px; grid-template-columns: 1fr 1fr;">
          <div class="stat"><span class="num">15+</span><span class="lbl">Yrs datawarehouse experience</span></div>
          <div class="stat"><span class="num">100%</span><span class="lbl">Snowflake certified</span></div>
          <div class="stat"><span class="num">Multi-yr</span><span class="lbl">Typical engagement length</span></div>
          <div class="stat"><span class="num">2 wks</span><span class="lbl">Standard time to onboard</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ROLES -->
<section style="background: var(--bg-warm); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line);">
  <div class="container">
    <div style="max-width: 720px;" class="reveal">
      <span class="eyebrow">Roles we supply</span>
      <h2>The seven roles we deploy most often.</h2>
    </div>
    <div class="industries__row" style="margin-top: 50px; grid-template-columns: repeat(3, 1fr);">
      <article class="industry reveal"><span class="industry__num">Role · 01</span><h3 style="font-size: 22px;">Senior Data Engineer</h3><p>End-to-end pipeline development on Snowflake, BigQuery, Databricks.</p></article>
      <article class="industry reveal"><span class="industry__num">Role · 02</span><h3 style="font-size: 22px;">Snowflake Architect</h3><p>Schema design, performance optimisation, governance models.</p></article>
      <article class="industry reveal"><span class="industry__num">Role · 03</span><h3 style="font-size: 22px;">Migration Lead</h3><p>Owns the migration motion end-to-end.</p></article>
      <article class="industry reveal"><span class="industry__num">Role · 04</span><h3 style="font-size: 22px;">AI / ML Engineer</h3><p>Production LLM workflows, evaluation frameworks, agentic pipelines.</p></article>
      <article class="industry reveal"><span class="industry__num">Role · 05</span><h3 style="font-size: 22px;">BI & Analytics Engineer</h3><p>Power BI, Tableau, Looker. DAX, semantic layer, last-mile analytics.</p></article>
      <article class="industry reveal"><span class="industry__num">Role · 06</span><h3 style="font-size: 22px;">DevOps / Platform</h3><p>CI/CD, IAM, cloud account hardening, observability.</p></article>
    </div>
  </div>
</section>

<!-- ENGAGEMENT MODEL -->
<section>
  <div class="container">
    <div style="max-width: 720px;" class="reveal">
      <span class="eyebrow">How the engagement works</span>
      <h2>Four steps from first call to embedded engineer.</h2>
    </div>
    <div class="process__steps" style="margin-top: 60px;">
      <article class="step reveal"><div class="step__num">1</div><h3>Scope</h3><p>30-minute call with our Head of Client Strategy. Roles needed, technical context, contract length.</p></article>
      <article class="step reveal"><div class="step__num">2</div><h3>Match</h3><p>We propose 1–2 engineers per role. Bios, portfolios, certifications. You interview before any commitment.</p></article>
      <article class="step reveal"><div class="step__num">3</div><h3>Onboard</h3><p>Standard 2-week onboarding. Engineer joins your stand-ups in week 3.</p></article>
    </div>
  </div>
</section>

<!-- COMMITMENTS -->
<section class="capabilities">
  <div class="container">
    <div class="capabilities__head reveal">
      <div><span class="eyebrow">Our commitments</span><h2>Five guarantees we put in writing.</h2></div>
      <p class="lede">The ones clients have had bad experiences with at other firms.</p>
    </div>
    <div class="cap-grid">
      <div class="cap reveal"><h4>No bait-and-switch</h4><p>The engineer you interview is the engineer who joins.</p></div>
      <div class="cap reveal"><h4>Senior or nothing</h4><p>Every engineer has 8+ years of relevant experience.</p></div>
      <div class="cap reveal"><h4>30-day exit clause</h4><p>End the engagement with 30 days notice, no penalties.</p></div>
      <div class="cap reveal"><h4>Transparent rate cards</h4><p>Single rate per role. No hidden margin layer.</p></div>
      <div class="cap reveal"><h4>Continuity insurance</h4><p>If an engineer leaves, we cover the handover gap at our cost.</p></div>
      <div class="cap reveal"><h4>Direct access</h4><p>Direct access to a CloudLeapers partner — not an account exec.</p></div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-band">
  <div class="container cta-band__inner">
    <div>
      <span class="eyebrow" style="color: var(--teal-bright);">Start scoping</span>
      <h2>Tell us what you're building. We'll tell you who we'd send.</h2>
      <p class="lede" style="color: rgba(250, 247, 240, 0.78);">A 30-minute scoping call usually surfaces the right team shape and starting role.</p>
    </div>
    <div class="cta-band__actions">
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">Talk to us <span class="arr">→</span></a>
      <a href="<?php echo esc_url(home_url('/contact/#demo')); ?>" class="btn btn--ghost">Book a Demo</a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
