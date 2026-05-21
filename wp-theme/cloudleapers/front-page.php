<?php
/**
 * Template Name: Home Page
 * Front page template
 */
get_header(); ?>

<!-- ============ HERO ============ -->
<section class="hero">
  <div class="container">
    <div class="hero__grid">
      <div>
        <span class="pill"><span class="dot"></span>AI-Accelerated Cloud Migration</span>
        <h1 style="margin-top: 22px;">
          Your leap to <span class="accent">cloud,</span><br />
          engineered to land <span class="strike">slowly</span> fast.
        </h1>
        <p class="lede">
          We pair AI-powered migration tooling with Snowflake-certified engineers to move your legacy data warehouse — BODS, Informatica, DataStage, Talend, SSIS, PySpark — to DBT, Snowflake, Matillion, Databricks in <strong>weeks, not quarters</strong>.
        </p>
        <div class="hero__cta">
          <a href="<?php echo esc_url(home_url('/contact/#demo')); ?>" class="btn btn--accent">Book a Demo <span class="arr">→</span></a>
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--ghost">Talk to us</a>
        </div>
      </div>

      <!-- Hero visual: animated migration arc -->
      <div class="hero__visual" aria-hidden="true">
        <svg viewBox="0 0 480 440" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet">
          <defs>
            <linearGradient id="arc" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0%" stop-color="#29B5E8"/>
              <stop offset="100%" stop-color="#0EA5E9"/>
            </linearGradient>
            <linearGradient id="cloud" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0%" stop-color="#FFFFFF"/>
              <stop offset="100%" stop-color="#E2E8F0"/>
            </linearGradient>
            <filter id="glow"><feGaussianBlur stdDeviation="3" result="g"/><feMerge><feMergeNode in="g"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
          </defs>

          <!-- Legacy block -->
          <g transform="translate(100, 200)">
            <rect x="0" y="0" width="170" height="100" rx="14" fill="#1E293B" stroke="#334155" stroke-width="1.5"/>
            <text x="85" y="56" text-anchor="middle" fill="#94A3B8" font-family="JetBrains Mono, monospace" font-size="13" letter-spacing="0.08em" font-weight="600">LEGACY DWH</text>
            <text x="85" y="78" text-anchor="middle" fill="#64748B" font-family="JetBrains Mono, monospace" font-size="9.5" letter-spacing="0.07em">BODS · INFA · SSIS</text>
          </g>

          <!-- Cloud target -->
          <g transform="translate(305, 70)">
            <path d="M37 88 Q 0 88 0 62 Q 0 38 31 38 Q 37 6 75 6 Q 113 6 119 38 Q 150 38 150 62 Q 150 88 119 88 Z"
                  fill="url(#cloud)" stroke="#0EA5E9" stroke-width="2.2" filter="url(#glow)"/>
            <circle cx="75" cy="50" r="12" fill="#29B5E8" opacity="0.95"/>
            <text x="75" y="124" text-anchor="middle" fill="#0EA5E9" font-family="JetBrains Mono, monospace" font-size="12" letter-spacing="0.1em" font-weight="700">CLOUD</text>
          </g>

          <!-- Migration arc -->
          <path id="arcPath" d="M 185 240 Q 215 100, 380 130" fill="none" stroke="url(#arc)" stroke-width="3" stroke-linecap="round" stroke-dasharray="6 8" opacity="0.75"/>

          <!-- Animated leaping dots -->
          <circle r="9" fill="#F59E0B" opacity="0.95">
            <animateMotion dur="3.5s" repeatCount="indefinite" rotate="auto"><mpath href="#arcPath"/></animateMotion>
          </circle>
          <circle r="6" fill="#29B5E8" opacity="0.9">
            <animateMotion dur="3.5s" begin="-1.2s" repeatCount="indefinite" rotate="auto"><mpath href="#arcPath"/></animateMotion>
          </circle>
          <circle r="4" fill="#0F172A" opacity="0.85">
            <animateMotion dur="3.5s" begin="-2.4s" repeatCount="indefinite" rotate="auto"><mpath href="#arcPath"/></animateMotion>
          </circle>

          <!-- AI label badge -->
          <g transform="translate(218, 162)">
            <rect x="0" y="0" width="100" height="34" rx="17" fill="#0F172A"/>
            <circle cx="17" cy="17" r="5.5" fill="#29B5E8"/>
            <text x="30" y="21.5" fill="#F8FAFC" font-family="JetBrains Mono, monospace" font-size="11.5" letter-spacing="0.14em" font-weight="600">AI · LEAP</text>
          </g>
        </svg>
      </div>
    </div>

    <!-- Stats strip -->
    <?php cloudleapers_stats_strip(); ?>
  </div>
</section>

<!-- ============ CLIENT STRIP ============ -->
<section class="client-strip">
  <div class="container">
    <p class="client-strip__lbl">Trusted by data teams across retail, healthcare, insurance and logistics</p>
    <div class="client-strip__row">
      <span class="client-logo client-logo--c1"><span class="mark">K</span>Komhar</span>
      <span class="client-logo client-logo--c2"><span class="mark">N</span>NorthBay Logistics</span>
      <span class="client-logo client-logo--c3"><span class="mark">M</span>MedCore Health</span>
      <span class="client-logo client-logo--c4"><span class="mark">V</span>Verity Insurance</span>
      <span class="client-logo client-logo--c5"><span class="mark"><span>P</span></span>Pinnacle Retail</span>
      <span class="client-logo client-logo--c6"><span class="mark">S</span>Streamline Cargo</span>
      <span class="client-logo client-logo--c7"><span class="mark">A</span>Atlas Pharma</span>
      <span class="client-logo client-logo--c8"><span class="mark">D</span>Drayton Foods</span>
    </div>
  </div>
</section>

<!-- ============ 3-STEP PROCESS ============ -->
<section class="process">
  <div class="container">
    <div class="process__head reveal">
      <span class="eyebrow">How it works</span>
      <h2>Automation, <em style="color: var(--teal); font-weight: 400;">end-to-end.</em><br />Plan → Migrate → Cut over.</h2>
      <p class="lede" style="margin: 18px auto 0;">From legacy estate scan to production cut-over, our AI-driven workflow strips the unknowns out of cloud migration. Every step is observable, auditable, and accelerated.</p>
    </div>
    <div class="process__steps">
      <article class="step reveal">
        <div class="step__num">1</div>
        <h3>Assess</h3>
        <p>Before migration begins, LeapScan provides quantified effort estimates, dependency analysis, risk visibility, and execution planning for business stakeholders.</p>
        <ul class="step__list">
          <li>Auto-scan of legacy ETL</li>
          <li>Complexity heatmap</li>
          <li>Quantified effort plan</li>
        </ul>
      </article>
      <article class="step reveal">
        <div class="step__num">2</div>
        <h3>Automate</h3>
        <p>Code conversion, business-aware test packs, and target deployment artefacts are auto-generated. Engineers validate, refine and harden — they don't hand-translate.</p>
        <ul class="step__list">
          <li>Auto code conversion</li>
          <li>AI-generated UAT</li>
          <li>Human-in-the-loop QA</li>
        </ul>
      </article>
      <article class="step reveal">
        <div class="step__num">3</div>
        <h3>Accelerate</h3>
        <p>Pre/post data parity is reconciled automatically. Cut-over runs against a tested, measured baseline — sign-off in days, not weeks of back-and-forth.</p>
        <ul class="step__list">
          <li>Row & column parity</li>
          <li>Audit-ready evidence</li>
          <li>Zero-surprise cut-over</li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- ============ CAPABILITIES ============ -->
<section class="capabilities">
  <div class="container">
    <div class="capabilities__head reveal">
      <div>
        <span class="eyebrow">Core capabilities</span>
        <h2>Built for the messy reality of enterprise data.</h2>
      </div>
      <p class="lede">We don't just write code — we operate the full migration motion: planning, conversion, testing, parity, cut-over, and the long tail of post-migration optimisation. Every capability is backed by certified engineers and proprietary AI tooling.</p>
    </div>

    <div class="cap-grid">
      <div class="cap reveal">
        <svg class="cap__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 7v10c0 2 1.5 3 4 3h10c2.5 0 4-1 4-3V7c0-2-1.5-3-4-3H7C4.5 4 3 5 3 7z"/><path d="M3 11h18"/><path d="M8 4v3M16 4v3"/></svg>
        <h4>Cloud DWH Migration</h4>
        <p>End-to-end migration to Snowflake, BigQuery, Databricks, Redshift — including schema, code, and data parity.</p>
      </div>
      <div class="cap reveal">
        <svg class="cap__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.6 1.6 0 0 0 .3 1.8l.1.1a2 2 0 0 1-2.8 2.8l-.1-.1a1.6 1.6 0 0 0-1.8-.3 1.6 1.6 0 0 0-1 1.5V21a2 2 0 0 1-4 0v-.1a1.6 1.6 0 0 0-1-1.5 1.6 1.6 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.6 1.6 0 0 0 .3-1.8 1.6 1.6 0 0 0-1.5-1H3a2 2 0 0 1 0-4h.1a1.6 1.6 0 0 0 1.5-1 1.6 1.6 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.6 1.6 0 0 0 1.8.3 1.6 1.6 0 0 0 1-1.5V3a2 2 0 0 1 4 0v.1a1.6 1.6 0 0 0 1 1.5 1.6 1.6 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.6 1.6 0 0 0-.3 1.8 1.6 1.6 0 0 0 1.5 1H21a2 2 0 0 1 0 4h-.1a1.6 1.6 0 0 0-1.5 1z"/></svg>
        <h4>ETL/ELT Modernisation</h4>
        <p>Convert SAP BODS, Informatica, DataStage, Talend, SSIS, PySpark to Snowpark, Matillion, dbt, or native SQL.</p>
      </div>
      <div class="cap reveal">
        <svg class="cap__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2v8M12 22v-8M2 12h8M22 12h-8M5 5l5 5M19 19l-5-5M19 5l-5 5M5 19l5-5"/></svg>
        <h4>AI-Driven Automation</h4>
        <p>Code conversion, test generation, data validation — every repeatable task is automated by our in-house AI products.</p>
      </div>
      <div class="cap reveal">
        <svg class="cap__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 15.5c-1 .5-2 1-3 1-3 0-3-2-6-2s-3 2-6 2c-1 0-2-.5-3-1V5c1 .5 2 1 3 1 3 0 3-2 6-2s3 2 6 2c1 0 2-.5 3-1z"/><path d="M3 22V15.5"/></svg>
        <h4>Data Parity & Validation</h4>
        <p>Row, column, and aggregate-level reconciliation between source and target. Audit-ready evidence on every cut-over.</p>
      </div>
      <div class="cap reveal">
        <svg class="cap__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        <h4>Resource Augmentation</h4>
        <p>Snowflake-certified engineers on long-term contracts. Plug into existing teams, scale up cleanly, and step down when the work's done.</p>
      </div>
      <div class="cap reveal">
        <svg class="cap__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 13h6M9 17h6"/></svg>
        <h4>Production Hand-Off</h4>
        <p>Run-books, observability, and managed support. We don't disappear at cut-over — we own the first 90 days of operation.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ INDUSTRIES ============ -->
<section>
  <div class="container">
    <div style="max-width: 720px;" class="reveal">
      <span class="eyebrow">Domain expertise</span>
      <h2>Deep specialisation in the four industries where data risk is highest.</h2>
      <p class="lede">Migration engineering is half-skill, half-domain. Our team brings hard-won pattern recognition across these verticals — so we don't surface surprises during cut-over.</p>
    </div>
    <div class="industries__row">
      <article class="industry reveal">
        <span class="industry__num">01 / Retail</span>
        <h3>Retail</h3>
        <p>Multi-market product catalogues, demand planning, omnichannel inventory, and seasonal pricing pipelines.</p>
      </article>
      <article class="industry reveal">
        <span class="industry__num">02 / Healthcare</span>
        <h3>Healthcare</h3>
        <p>Claims, EHR analytics, regulated PII pipelines and longitudinal patient data warehousing.</p>
      </article>
      <article class="industry reveal">
        <span class="industry__num">03 / Insurance</span>
        <h3>Insurance</h3>
        <p>Policy administration, actuarial data marts, fraud signal pipelines and reinsurance reporting.</p>
      </article>
      <article class="industry reveal">
        <span class="industry__num">04 / Logistics</span>
        <h3>Logistics</h3>
        <p>Fleet telemetry, multi-modal shipment tracking, warehouse forecasting and 3PL settlement pipelines.</p>
      </article>
    </div>
  </div>
</section>

<!-- ============ AI EXPERTISE STRIP ============ -->
<section style="background: var(--bg-warm); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line);">
  <div class="container">
    <div class="split">
      <div class="reveal">
        <span class="eyebrow">AI as infrastructure</span>
        <h2>AI isn't a feature here — it's how we deliver.</h2>
        <p class="lede">From the first estate scan to the last UAT pass, AI handles the repeatable mass — discovery, conversion, test generation, reconciliation. Our engineers spend their time on the judgment calls: edge cases, optimisation, and the architecture decisions that decide whether a migration ages well.</p>
        <div class="hero__cta" style="margin-top: 26px;">
          <a href="<?php echo esc_url(home_url('/products/')); ?>" class="btn btn--primary">See the Leap Suite <span class="arr">→</span></a>
          <a href="<?php echo esc_url(home_url('/case-studies/')); ?>" class="btn btn--ghost">Read Case Studies</a>
        </div>
      </div>
      <div class="reveal">
        <div class="stats" style="margin-top: 0;">
          <div class="stat">
            <span class="num">95%</span>
            <span class="lbl">Dependency discovery coverage</span>
          </div>
          <div class="stat">
            <span class="num">10 days</span>
            <span class="lbl">To full estate assessment</span>
          </div>
          <div class="stat">
            <span class="num">70%</span>
            <span class="lbl">Less manual migration analysis</span>
          </div>
          <div class="stat">
            <span class="num">0</span>
            <span class="lbl">Post-go-live defects</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ CTA BAND ============ -->
<section class="cta-band">
  <div class="container cta-band__inner">
    <div>
      <span class="eyebrow" style="color: var(--teal-bright);">Talk to us</span>
      <h2>Two ways to start. Both are short.</h2>
      <p class="lede" style="color: rgba(250, 247, 240, 0.78);">Book a 30-minute live walkthrough of the Leap Suite against your stack — or talk directly to our Head of Client Strategy about scoping a fixed-fee migration.</p>
    </div>
    <div class="cta-band__actions">
      <a href="<?php echo esc_url(home_url('/contact/#demo')); ?>" class="btn btn--primary">Book a Demo <span class="arr">→</span></a>
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--ghost">Talk to us</a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
