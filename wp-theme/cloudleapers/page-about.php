<?php
/**
 * Template Name: About
 */
get_header(); ?>

<!-- HEAD -->
<section class="page-head page-head--split">
  <div class="container">
    <div class="page-head__inner">
      <div>
        <div class="page-head__crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span>/</span> <span>About</span></div>
        <span class="eyebrow">About CloudLeapers</span>
        <h1>Four partners. One conviction: cloud migration shouldn't be a leap of faith.</h1>
        <p class="lede">CloudLeapers was founded by four engineers who had watched too many cloud migration programmes drag past their deadlines, blow past their budgets, and ship without anyone being sure the data was right. We built the company we wished we'd been able to hire.</p>
      </div>
      <div class="page-head__visual" aria-hidden="true">
        <svg viewBox="0 0 560 440" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="ab-grad" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0%" stop-color="#15B5A8"/>
              <stop offset="100%" stop-color="#0E6E73"/>
            </linearGradient>
          </defs>
          <circle cx="280" cy="220" r="200" fill="none" stroke="#0E6E73" stroke-opacity="0.08" stroke-dasharray="2 8"/>
          <circle cx="280" cy="220" r="140" fill="none" stroke="#0E6E73" stroke-opacity="0.10" stroke-dasharray="2 6"/>
          <g><circle cx="280" cy="100" r="48" fill="url(#ab-grad)"/><text x="280" y="108" text-anchor="middle" font-family="Bricolage Grotesque, serif" font-size="22" font-weight="600" fill="#fff">JK</text><text x="280" y="170" text-anchor="middle" font-family="JetBrains Mono, monospace" font-size="9" letter-spacing="2" fill="#6B7B82">TECH</text></g>
          <g><circle cx="430" cy="220" r="48" fill="#F26B1F"/><text x="430" y="228" text-anchor="middle" font-family="Bricolage Grotesque, serif" font-size="22" font-weight="600" fill="#fff">JI</text><text x="430" y="290" text-anchor="middle" font-family="JetBrains Mono, monospace" font-size="9" letter-spacing="2" fill="#6B7B82">AI</text></g>
          <g><circle cx="280" cy="340" r="48" fill="#1B3340"/><text x="280" y="348" text-anchor="middle" font-family="Bricolage Grotesque, serif" font-size="22" font-weight="600" fill="#fff">SK</text><text x="280" y="410" text-anchor="middle" font-family="JetBrains Mono, monospace" font-size="9" letter-spacing="2" fill="#6B7B82">DELIVERY</text></g>
          <g><circle cx="130" cy="220" r="48" fill="#F2A91E"/><text x="130" y="228" text-anchor="middle" font-family="Bricolage Grotesque, serif" font-size="22" font-weight="600" fill="#fff">CS</text><text x="130" y="290" text-anchor="middle" font-family="JetBrains Mono, monospace" font-size="9" letter-spacing="2" fill="#6B7B82">CLIENTS</text></g>
          <circle cx="280" cy="220" r="34" fill="#FAF7F0" stroke="#0E6E73" stroke-width="2"/>
          <text x="280" y="218" text-anchor="middle" font-family="Bricolage Grotesque, serif" font-size="18" font-weight="600" fill="#0A1F2E">15+</text>
          <text x="280" y="234" text-anchor="middle" font-family="JetBrains Mono, monospace" font-size="7" letter-spacing="1.5" fill="#6B7B82">YRS EACH</text>
        </svg>
      </div>
    </div>

    <?php cloudleapers_stats_strip(); ?>
  </div>
</section>

<!-- THE STORY -->
<section>
  <div class="container container--narrow">
    <div class="reveal">
      <span class="eyebrow">Our origin</span>
      <h2>We started CloudLeapers because the alternative was watching good programmes fail slowly.</h2>
      <p>Between us, we'd led data engineering, AI, delivery, and client strategy at consultancies serving retailers, insurers, healthcare networks and logistics operators across UK, US and APAC. The patterns were always the same: ambitious migration timelines, aggressive vendor promises, and — six months in — a quiet capitulation to the original baseline.</p>
      <p>The root cause wasn't talent. It was that the migration motion itself was still mostly manual: legacy code read by hand, mappings re-keyed, tests authored from scratch, parity checked only at the end (when there was time). AI changed what was possible. We built the products, hired the certified engineers, and started taking on the migrations nobody else would commit to a fixed price on.</p>
      <p>Today we run two businesses in parallel: the <strong>Leap Suite</strong> — four AI-powered migration products — and a tightly-run delivery practice of Snowflake-certified engineers. Both exist because both are needed. AI without senior engineers ships brittle code; engineers without AI burn out on the volume.</p>
    </div>
  </div>
</section>

<!-- WHY US STATS -->
<section style="background: var(--bg-warm); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line);">
  <div class="container">
    <div style="max-width: 720px;" class="reveal">
      <span class="eyebrow">By the numbers</span>
      <h2>What 60+ years of combined leadership looks like in practice.</h2>
    </div>
    <div class="stats">
      <div class="stat reveal"><span class="num">4</span><span class="lbl">Founding partners</span></div>
      <div class="stat reveal"><span class="num">15+</span><span class="lbl">Years average experience</span></div>
      <div class="stat reveal"><span class="num">15</span><span class="lbl">Snowflake-certified engineers</span></div>
      <div class="stat reveal"><span class="num">4</span><span class="lbl">In-house AI products</span></div>
    </div>
  </div>
</section>

<!-- PARTNERS -->
<section>
  <div class="container">
    <div style="max-width: 720px;" class="reveal">
      <span class="eyebrow">The partners</span>
      <h2>Four people accountable for everything we ship.</h2>
      <p class="lede">Every CloudLeapers engagement has a named partner sponsor. No diffuse account teams, no escalation maze. If something needs deciding, one of these four decides it.</p>
    </div>

    <div class="team-grid">
      <article class="bio bio--1 reveal">
        <div class="bio__avatar">JK</div>
        <div class="bio__role">Co-founder · Chief Technology Officer</div>
        <h3>Jithendra Kumar</h3>
        <p>Architects the technical backbone of every engagement. Deep, hands-on expertise in legacy ETL, modern data lakehouses, and the high-throughput patterns that decide whether a migration ages well or rusts in production.</p>
        <div class="bio__skills"><span>Snowflake</span><span>Snowpark</span><span>SAP BODS</span><span>Informatica</span><span>Architecture</span><span>Performance</span></div>
      </article>
      <article class="bio bio--2 reveal">
        <div class="bio__avatar">JI</div>
        <div class="bio__role">Co-founder · Head of AI</div>
        <h3>John Israel</h3>
        <p>Leads the integration of AI into every layer of our delivery model. Builds production-grade AI workflows that compress migration timelines by 3× while reducing cost.</p>
        <div class="bio__skills"><span>LLM Engineering</span><span>Agentic Workflows</span><span>Prompt Systems</span><span>AI Cost Optimisation</span><span>Eval Design</span></div>
      </article>
      <article class="bio bio--3 reveal">
        <div class="bio__avatar">SK</div>
        <div class="bio__role">Co-founder · Chief Operating Officer</div>
        <h3>Sai Kiran</h3>
        <p>Runs delivery, team operations, and financials. Owns the engine that turns commitments into outcomes — sprint by sprint, dollar by dollar.</p>
        <div class="bio__skills"><span>Delivery</span><span>Programme Management</span><span>Financials</span><span>Team Operations</span><span>Snowflake</span></div>
      </article>
      <article class="bio bio--4 reveal">
        <div class="bio__avatar">CS</div>
        <div class="bio__role">Co-founder · Head of Client Strategy</div>
        <h3>Chandrasekhar</h3>
        <p>Owns client relationships from first conversation to long-term partnership. Plans engagements end-to-end and is the safety net for everything that could otherwise be missed.</p>
        <div class="bio__skills"><span>Client Strategy</span><span>Engagement Design</span><span>Stakeholder Management</span><span>Pre-sales</span></div>
      </article>
    </div>
  </div>
</section>

<!-- HOW WE WORK -->
<section class="capabilities">
  <div class="container">
    <div class="capabilities__head reveal">
      <div>
        <span class="eyebrow">How we work</span>
        <h2>Three principles that decide everything else.</h2>
      </div>
      <p class="lede">A short list, but every operating decision — pricing, hiring, tooling, how we run a delivery — comes back to these.</p>
    </div>
    <div class="cap-grid">
      <div class="cap reveal"><h4 style="font-family: var(--display); font-size: 22px; font-weight: 500;">01 — Outcomes, not hours.</h4><p>We bias toward fixed-fee and outcome-shaped engagements.</p></div>
      <div class="cap reveal"><h4 style="font-family: var(--display); font-size: 22px; font-weight: 500;">02 — Senior engineers in the room.</h4><p>Junior engineers learn here, but they don't carry the engagement.</p></div>
      <div class="cap reveal"><h4 style="font-family: var(--display); font-size: 22px; font-weight: 500;">03 — Audit-ready, always.</h4><p>Every output is reviewable, traceable, and signable. No black boxes.</p></div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-band">
  <div class="container cta-band__inner">
    <div>
      <span class="eyebrow" style="color: var(--teal-bright);">Start a conversation</span>
      <h2>Talk to a partner. Not a junior account exec.</h2>
      <p class="lede" style="color: rgba(250, 247, 240, 0.78);">Every first call is taken by one of the four partners. You'll get straight technical answers and a credible scoping conversation, not a sales pitch.</p>
    </div>
    <div class="cta-band__actions">
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">Talk to us <span class="arr">→</span></a>
      <a href="<?php echo esc_url(home_url('/contact/#demo')); ?>" class="btn btn--ghost">Book a Demo</a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
