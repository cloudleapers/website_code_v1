<?php
/**
 * Template Name: Case Studies
 */
get_header(); ?>

<!-- HEAD -->
<section class="page-head page-head--split">
  <div class="container">
    <div class="page-head__inner">
      <div>
        <div class="page-head__crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span>/</span> <span>Case Studies</span></div>
        <span class="eyebrow">Migrations in the wild</span>
        <h1>Four products. Four migrations. Real numbers.</h1>
        <p class="lede">Every CloudLeapers engagement is governed by the same standard: did we get the client to production faster, cheaper, and with audit-ready evidence? These four case studies show what that looks like in practice. Names are anonymised; the numbers are not.</p>
      </div>
      <div class="page-head__visual" aria-hidden="true">
        <svg viewBox="0 0 560 440" xmlns="http://www.w3.org/2000/svg">
          <defs><linearGradient id="cs-grad" x1="0" y1="0" x2="1" y2="0"><stop offset="0%" stop-color="#15B5A8"/><stop offset="100%" stop-color="#0E6E73"/></linearGradient></defs>
          <circle cx="280" cy="220" r="190" fill="none" stroke="#0E6E73" stroke-opacity="0.06" stroke-dasharray="2 8"/>
          <g><rect x="80" y="80" width="180" height="120" rx="12" fill="#0E6E73"/><text x="100" y="108" font-family="JetBrains Mono, monospace" font-size="9" letter-spacing="2" fill="#15B5A8">RETAIL · CASE 01</text><text x="100" y="138" font-family="Bricolage Grotesque, serif" font-size="22" font-weight="600" fill="#fff">11 days</text><text x="100" y="184" font-family="Bricolage Grotesque, serif" font-size="13" font-weight="500" fill="#15B5A8">LeapScan</text></g>
          <g><rect x="300" y="80" width="180" height="120" rx="12" fill="#F26B1F"/><text x="320" y="108" font-family="JetBrains Mono, monospace" font-size="9" letter-spacing="2" fill="#fff" opacity="0.7">INSURANCE · CASE 02</text><text x="320" y="138" font-family="Bricolage Grotesque, serif" font-size="22" font-weight="600" fill="#fff">14 wks</text><text x="320" y="184" font-family="Bricolage Grotesque, serif" font-size="13" font-weight="500" fill="#fff">LeapShift</text></g>
          <g><rect x="80" y="220" width="180" height="120" rx="12" fill="#1B3340"/><text x="100" y="248" font-family="JetBrains Mono, monospace" font-size="9" letter-spacing="2" fill="#15B5A8">LOGISTICS · CASE 03</text><text x="100" y="278" font-family="Bricolage Grotesque, serif" font-size="22" font-weight="600" fill="#fff">4 days</text><text x="100" y="324" font-family="Bricolage Grotesque, serif" font-size="13" font-weight="500" fill="#15B5A8">LeapTest</text></g>
          <g><rect x="300" y="220" width="180" height="120" rx="12" fill="#F2A91E"/><text x="320" y="248" font-family="JetBrains Mono, monospace" font-size="9" letter-spacing="2" fill="#1B3340">HEALTHCARE · CASE 04</text><text x="320" y="278" font-family="Bricolage Grotesque, serif" font-size="22" font-weight="600" fill="#1B3340">100%</text><text x="320" y="324" font-family="Bricolage Grotesque, serif" font-size="13" font-weight="500" fill="#1B3340">LeapLens</text></g>
        </svg>
      </div>
    </div>

    <?php cloudleapers_stats_strip(); ?>
  </div>
</section>

<!-- CASE GRID -->
<section>
  <div class="container">
    <div class="case-grid">
      <article class="case case--1 reveal">
        <div class="case__cover">
          <span class="case__cover-num">CASE 01 / LEAPSCAN</span>
          <span class="case__cover-product">LeapScan</span>
        </div>
        <div class="case__body">
          <span class="case__industry">Retail · UK / Europe</span>
          <h3>Mapping 2,400 legacy jobs for a top-10 European retailer in 11 days</h3>
          <p><strong>Challenge —</strong> A 28-year-old SAP BODS estate. Two acquired companies. Nobody on staff who could answer "what does this job actually do" with confidence.</p>
          <p style="margin-top:10px;"><strong>Outcome —</strong> Delivered a quantified estate map in 11 days. Identified 312 dead jobs that could be retired pre-migration, cutting in-scope effort by 13%.</p>
          <div class="case__metrics">
            <div class="case__metric"><span class="num">11</span><span class="lbl">days to full estate map</span></div>
            <div class="case__metric"><span class="num">2,400</span><span class="lbl">jobs analysed</span></div>
            <div class="case__metric"><span class="num">13%</span><span class="lbl">scope reduction</span></div>
          </div>
        </div>
      </article>

      <article class="case case--2 reveal">
        <div class="case__cover">
          <span class="case__cover-num">CASE 02 / LEAPSHIFT</span>
          <span class="case__cover-product">LeapShift</span>
        </div>
        <div class="case__body">
          <span class="case__industry">Insurance · United States</span>
          <h3>From Informatica to Snowflake — a Fortune-500 insurer's 14-week cut-over</h3>
          <p><strong>Challenge —</strong> 1,800 Informatica PowerCenter mappings. Existing vendor had quoted 18 months. Regulatory deadlines wouldn't move.</p>
          <p style="margin-top:10px;"><strong>Outcome —</strong> Production cut-over in 14 weeks. 78% of mappings converted by AI. Total cost at 41% of original vendor quote.</p>
          <div class="case__metrics">
            <div class="case__metric"><span class="num">14</span><span class="lbl">weeks to cut-over</span></div>
            <div class="case__metric"><span class="num">1,800</span><span class="lbl">mappings converted</span></div>
            <div class="case__metric"><span class="num">59%</span><span class="lbl">cost vs. baseline</span></div>
          </div>
        </div>
      </article>

      <article class="case case--3 reveal">
        <div class="case__cover">
          <span class="case__cover-num">CASE 03 / LEAPTEST</span>
          <span class="case__cover-product">LeapTest</span>
        </div>
        <div class="case__body">
          <span class="case__industry">Logistics · APAC + Global</span>
          <h3>Reducing UAT from 6 weeks to 4 days at a global logistics operator</h3>
          <p><strong>Challenge —</strong> Six-week UAT cycles were the bottleneck — each minor pipeline change triggered a manual regression sweep across 14 business domains.</p>
          <p style="margin-top:10px;"><strong>Outcome —</strong> First full UAT cycle ran in 4 days. Caught 47 defects pre-production that the legacy regression suite had missed.</p>
          <div class="case__metrics">
            <div class="case__metric"><span class="num">4 days</span><span class="lbl">UAT cycle (was 6 wks)</span></div>
            <div class="case__metric"><span class="num">4,100</span><span class="lbl">test cases generated</span></div>
            <div class="case__metric"><span class="num">47</span><span class="lbl">defects caught early</span></div>
          </div>
        </div>
      </article>

      <article class="case case--4 reveal">
        <div class="case__cover">
          <span class="case__cover-num">CASE 04 / LEAPLENS</span>
          <span class="case__cover-product">LeapLens</span>
        </div>
        <div class="case__body">
          <span class="case__industry">Healthcare · United States</span>
          <h3>Achieving 100% data parity across 740 tables for a healthcare network</h3>
          <p><strong>Challenge —</strong> HIPAA-bound, zero tolerance for silent data drift — a single mismatched diagnosis code could ripple into denied claims.</p>
          <p style="margin-top:10px;"><strong>Outcome —</strong> 100% data parity certified across 740 tables before cut-over. Full audit pack accepted by internal audit without requalification.</p>
          <div class="case__metrics">
            <div class="case__metric"><span class="num">100%</span><span class="lbl">parity certified</span></div>
            <div class="case__metric"><span class="num">740</span><span class="lbl">tables reconciled</span></div>
            <div class="case__metric"><span class="num">0</span><span class="lbl">audit re-runs needed</span></div>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- CTA BAND -->
<section class="cta-band">
  <div class="container cta-band__inner">
    <div>
      <span class="eyebrow" style="color: var(--teal-bright);">Your migration, scoped properly</span>
      <h2>Most migrations fail in scoping. Yours doesn't have to.</h2>
      <p class="lede" style="color: rgba(250, 247, 240, 0.78);">Talk to us about a 2-week paid discovery — fixed-fee, fully scoped, with a quantified migration plan you can take to the board.</p>
    </div>
    <div class="cta-band__actions">
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">Talk to us <span class="arr">→</span></a>
      <a href="<?php echo esc_url(home_url('/contact/#demo')); ?>" class="btn btn--ghost">Book a Demo</a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
