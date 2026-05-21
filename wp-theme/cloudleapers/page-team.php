<?php
/**
 * Template Name: Team
 */
get_header(); ?>

<!-- HEAD -->
<section class="page-head page-head--split">
  <div class="container">
    <div class="page-head__inner">
      <div>
        <div class="page-head__crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span>/</span> <span>Team</span></div>
        <span class="eyebrow">The Team</span>
        <h1>Fifteen engineers. All certified. All senior. No bench-warmers.</h1>
        <p class="lede">Our entire engineering team is Snowflake-certified, with deep ETL backgrounds and live experience modernising legacy estates onto the cloud.</p>
      </div>
      <div class="page-head__visual" aria-hidden="true">
        <svg viewBox="0 0 560 440" xmlns="http://www.w3.org/2000/svg">
          <defs><linearGradient id="tm-grad" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#15B5A8"/><stop offset="100%" stop-color="#0E6E73"/></linearGradient></defs>
          <circle cx="280" cy="220" r="190" fill="none" stroke="#0E6E73" stroke-opacity="0.06" stroke-dasharray="2 8"/>
          <circle cx="280" cy="220" r="32" fill="#F26B1F"/>
          <text x="280" y="218" text-anchor="middle" font-family="Bricolage Grotesque, serif" font-size="16" font-weight="600" fill="#fff">15</text>
          <text x="280" y="232" text-anchor="middle" font-family="JetBrains Mono, monospace" font-size="6" letter-spacing="1.2" fill="#fff">CERTIFIED</text>
          <text x="280" y="400" text-anchor="middle" font-family="JetBrains Mono, monospace" font-size="10" letter-spacing="2" fill="#6B7B82">SNOWFLAKE · ETL · AI · DEVOPS</text>
        </svg>
      </div>
    </div>

    <?php cloudleapers_stats_strip(); ?>
  </div>
</section>

<!-- COMPOSITION -->
<section>
  <div class="container">
    <div class="split">
      <div class="reveal">
        <span class="eyebrow">Composition</span>
        <h2>How the team is shaped.</h2>
        <p>The right migration team isn't a swarm of generalists — it's a tight squad of specialists.</p>
        <ul class="bullet-list">
          <li><strong>5 × Senior Data Engineers</strong> ETL modernisation leads. Average 12+ years across BODS, Informatica, DataStage, Talend, SSIS.</li>
          <li><strong>4 × Snowflake Specialists</strong> Snowflake-native architecture, performance optimisation, Snowpark/Snowpipe.</li>
          <li><strong>3 × AI/ML Engineers</strong> Build and operate the Leap Suite. Production LLM pipelines.</li>
          <li><strong>2 × Test & Validation Engineers</strong> Own UAT design, parity engineering, and audit evidence packs.</li>
          <li><strong>1 × DevOps Lead</strong> CI/CD, observability, IAM, cloud account hardening.</li>
        </ul>
      </div>
      <div class="reveal">
        <div class="stats" style="margin-top: 0; grid-template-columns: 1fr 1fr;">
          <div class="stat"><span class="num">15</span><span class="lbl">Engineers, Snowflake certified</span></div>
          <div class="stat"><span class="num">10+</span><span class="lbl">Avg years experience</span></div>
          <div class="stat"><span class="num">UK·US·APAC</span><span class="lbl">Markets delivered into</span></div>
          <div class="stat"><span class="num">100%</span><span class="lbl">Senior-led engagements</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CERTS -->
<section style="background: var(--bg-warm); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line);">
  <div class="container">
    <div style="max-width: 720px;" class="reveal">
      <span class="eyebrow">Certifications & expertise</span>
      <h2>The technical surface area we cover.</h2>
    </div>
    <div class="cap-grid" style="margin-top: 50px;">
      <div class="cap reveal" style="background: var(--surface);"><h4>Cloud Data Platforms</h4><p>Snowflake · BigQuery · Databricks · Redshift · Synapse</p></div>
      <div class="cap reveal" style="background: var(--surface);"><h4>Legacy ETL</h4><p>SAP BODS · Informatica · DataStage · Talend · SSIS · PySpark</p></div>
      <div class="cap reveal" style="background: var(--surface);"><h4>Modern Stack</h4><p>Matillion · dbt · Airflow · Snowpark · Fivetran</p></div>
      <div class="cap reveal" style="background: var(--surface);"><h4>AI & Automation</h4><p>LLMs · Agentic Pipelines · LangChain · OpenAI · Anthropic</p></div>
      <div class="cap reveal" style="background: var(--surface);"><h4>DevOps & Cloud</h4><p>AWS · Azure · GCP · Terraform · GitHub Actions</p></div>
      <div class="cap reveal" style="background: var(--surface);"><h4>BI & Reporting</h4><p>Power BI · Tableau · Looker · DAX · Cube</p></div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-band">
  <div class="container cta-band__inner">
    <div>
      <span class="eyebrow" style="color: var(--teal-bright);">Hire the team, not a vendor</span>
      <h2>Need senior, certified engineers on a long-term contract?</h2>
      <p class="lede" style="color: rgba(250, 247, 240, 0.78);">Resource Planning is one of our core engagement models. We deploy the same engineers into client teams for long-term work.</p>
    </div>
    <div class="cta-band__actions">
      <a href="<?php echo esc_url(home_url('/resources/')); ?>" class="btn btn--primary">Resource Planning <span class="arr">→</span></a>
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--ghost">Talk to us</a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
