<?php
/**
 * Template Name: Products
 */
get_header(); ?>

<!-- HEAD -->
<section class="page-head page-head--split">
  <div class="container">
    <div class="page-head__inner">
      <div>
        <div class="page-head__crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span>/</span> <span>Products</span></div>
        <span class="eyebrow">The Leap Suite</span>
        <h1>Four products. One end-to-end migration motion.</h1>
        <p class="lede">Discovery, conversion, testing, and validation — each automated by a purpose-built AI product, each engineered to plug into how enterprise data teams actually work. Built in-house. Battle-tested across retail, healthcare, insurance, and logistics.</p>
      </div>
      <div class="page-head__visual" aria-hidden="true">
        <svg viewBox="0 0 460 380" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="ph-arc" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0%" stop-color="#15B5A8"/>
              <stop offset="100%" stop-color="#0E6E73"/>
            </linearGradient>
          </defs>
          <circle cx="230" cy="190" r="170" fill="none" stroke="#0E6E73" stroke-opacity="0.08" stroke-dasharray="2 7"/>
          <circle cx="230" cy="190" r="120" fill="none" stroke="#0E6E73" stroke-opacity="0.10" stroke-dasharray="2 5"/>
          <path d="M 50 190 Q 140 80 230 190 T 410 190" fill="none" stroke="url(#ph-arc)" stroke-width="2.5" stroke-dasharray="4 6"/>
          <g><circle cx="50" cy="190" r="32" fill="#0E6E73"/><circle cx="50" cy="190" r="32" fill="none" stroke="#15B5A8" stroke-width="2" opacity="0.5"/><text x="50" y="195" text-anchor="middle" font-family="Bricolage Grotesque, serif" font-size="13" font-weight="600" fill="#fff">Scan</text></g>
          <g><circle cx="170" cy="120" r="32" fill="#F26B1F"/><text x="170" y="125" text-anchor="middle" font-family="Bricolage Grotesque, serif" font-size="13" font-weight="600" fill="#fff">Shift</text></g>
          <g><circle cx="290" cy="120" r="32" fill="#1B3340"/><text x="290" y="125" text-anchor="middle" font-family="Bricolage Grotesque, serif" font-size="13" font-weight="600" fill="#fff">Test</text></g>
          <g><circle cx="410" cy="190" r="32" fill="#F2A91E"/><text x="410" y="195" text-anchor="middle" font-family="Bricolage Grotesque, serif" font-size="13" font-weight="600" fill="#fff">Lens</text></g>
        </svg>
      </div>
    </div>

    <?php cloudleapers_stats_strip(); ?>
  </div>
</section>

<!-- PRODUCT GRID -->
<section>
  <div class="container">
    <div class="product-grid">
      <article class="product product--1 reveal" id="leapscan">
        <span class="product__badge">01 · Discovery</span>
        <h3>LeapScan</h3>
        <p class="product__sub">AI-powered estate discovery & migration crawler</p>
        <p>Crawls your legacy data estate end-to-end and produces a complete, quantified inventory: every job, mapping, dependency, hard-coded reference, and downstream consumer. Most clients see a complete estate map in under 10 days.</p>
        <ul class="product__features">
          <li>Auto-detection across BODS, Informatica, DataStage, Talend, SSIS, PySpark</li>
          <li>Complexity scoring + migration heatmap</li>
          <li>Dependency graphs and dead-code identification</li>
          <li>Quantified effort plan with sequencing</li>
        </ul>
      </article>

      <article class="product product--2 reveal" id="leapshift">
        <span class="product__badge">02 · Conversion</span>
        <h3>LeapShift</h3>
        <p class="product__sub">Automated lift-and-shift code conversion</p>
        <p>Converts legacy ETL into Snowflake-native SQL, Snowpark, Matillion jobs, or dbt models. AI handles the volume; engineers handle the judgment calls. We typically see 75–80% effort reduction on conversion.</p>
        <ul class="product__features">
          <li>Source-to-target code generation</li>
          <li>Pattern library across 20+ legacy idioms</li>
          <li>Schema and DDL conversion</li>
          <li>Side-by-side review tooling for engineers</li>
        </ul>
      </article>

      <article class="product product--3 reveal" id="leaptest">
        <span class="product__badge">03 · Testing</span>
        <h3>LeapTest</h3>
        <p class="product__sub">AI-generated business-aware test cases</p>
        <p>Auto-generates UAT cases from source mappings, target schemas, and business rules. Comprehensive coverage without weeks of manual test authoring. UAT cycles drop from six weeks to under a week.</p>
        <ul class="product__features">
          <li>Schema-aware test pack generation</li>
          <li>Business rule + boundary condition coverage</li>
          <li>Negative test scenario library</li>
          <li>CI/CD-friendly outputs (pytest, Jest, dbt tests)</li>
        </ul>
      </article>

      <article class="product product--4 reveal" id="leaplens">
        <span class="product__badge">04 · Validation</span>
        <h3>LeapLens</h3>
        <p class="product__sub">Pre/post data parity & validation</p>
        <p>Reconciles your pre- and post-migration datasets at row, column, and aggregate levels. Produces an audit-ready evidence pack so your business stakeholders sign off in confidence — not in faith.</p>
        <ul class="product__features">
          <li>Row-level, column-level, aggregate reconciliation</li>
          <li>Schema drift and type-cast detection</li>
          <li>Configurable tolerance for known transforms</li>
          <li>Sign-off ready audit packs</li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-band">
  <div class="container cta-band__inner">
    <div>
      <span class="eyebrow" style="color: var(--teal-bright);">See it live</span>
      <h2>30 minutes. Your stack. Real outputs.</h2>
      <p class="lede" style="color: rgba(250, 247, 240, 0.78);">Book a working demo. We'll point the Leap Suite at a sample of your real legacy code, generate live outputs, and answer scoping questions on the call.</p>
    </div>
    <div class="cta-band__actions">
      <a href="<?php echo esc_url(home_url('/contact/#demo')); ?>" class="btn btn--primary">Book a Demo <span class="arr">→</span></a>
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--ghost">Talk to us</a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
