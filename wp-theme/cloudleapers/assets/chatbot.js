/* =========================================================
   CloudLeapers — Sales Agent Chatbot (Dummy)
   ========================================================= */

(function () {
  // -------- Bot persona & canned responses --------
  const BOT = {
    name: "Aria",
    role: "AI Sales Agent",
    initials: "A",
    welcome: [
      "Hi 👋 I'm Aria, your CloudLeapers sales assistant.",
      "I can help you scope a migration, walk through our products, or connect you with one of our partners. What brings you in today?"
    ],
    sales_handoff_email: "sales@cloudleapers.com",
    sales_handoff_name: "Chandrasekhar"
  };

  // Intent → response. Each response is { reply: string|string[], chips?: [...], action?: 'route' }
  const INTENTS = {
    products: {
      reply: [
        "We ship four AI-accelerated migration products — all built in-house and battle-tested:",
        "• <strong>LeapScan</strong> — AI discovery & estate mapping<br>" +
        "• <strong>LeapShift</strong> — Automated code conversion<br>" +
        "• <strong>LeapTest</strong> — AI-generated UAT test packs<br>" +
        "• <strong>LeapLens</strong> — Pre/post data parity validation",
        "Want me to go deeper on any one?"
      ],
      chips: ["LeapScan", "LeapShift", "LeapTest", "LeapLens", "Book a demo"]
    },
    leapscan: {
      reply: "<strong>LeapScan</strong> crawls your legacy estate (BODS, Informatica, DataStage, Talend, SSIS, PySpark) and produces a full inventory: jobs, mappings, dependencies, complexity scoring, and a migration heatmap. Most clients see it return a complete estate map in under 10 days.",
      chips: ["See a sample report", "Book a demo", "Other products"]
    },
    leapshift: {
      reply: "<strong>LeapShift</strong> converts legacy ETL code into Snowflake-native SQL, Matillion jobs, or dbt models. Human-in-the-loop validation. Average effort reduction: 75–80%.",
      chips: ["Supported sources", "Book a demo", "Other products"]
    },
    leaptest: {
      reply: "<strong>LeapTest</strong> auto-generates business-aware UAT cases from source mappings and target schemas. We've reduced UAT cycles from 6 weeks to under a week on real engagements.",
      chips: ["See a case study", "Book a demo", "Other products"]
    },
    leaplens: {
      reply: "<strong>LeapLens</strong> reconciles your pre- and post-migration datasets at row, column, and aggregate levels — full audit trail, sign-off ready. It's the difference between guessing and knowing your migration succeeded.",
      chips: ["See sample output", "Book a demo", "Other products"]
    },
    pricing: {
      reply: [
        "Pricing depends on the scope — number of jobs, source platform, and whether you need our team alongside the tooling.",
        "We typically engage in three models: <strong>fixed-fee migration</strong>, <strong>tooling + advisory</strong>, or <strong>resource augmentation</strong>. The cleanest path is a 30-min call so we can size it accurately."
      ],
      chips: ["Book a discovery call", "Talk to us", "Send me an email"]
    },
    demo: {
      reply: "Happy to set you up. A live demo runs about 30 minutes — we'll walk through the four products against your stack and answer scoping questions live.",
      chips: ["Book a demo", "Talk to us"],
      action: "demo_form"
    },
    sales: {
      reply: [
        `I'll connect you to <strong>${BOT.sales_handoff_name}</strong>, our Head of Client Strategy.`,
        `You can reach our sales team directly at <a href="mailto:${BOT.sales_handoff_email}">${BOT.sales_handoff_email}</a> — or share your details below and we'll call you within one business day.`
      ],
      chips: ["Share my details", "Book a demo"]
    },
    industries: {
      reply: "We focus on <strong>Retail, Healthcare, Insurance, and Logistics</strong> — domains where data lineage, regulatory parity, and cut-over risk are non-negotiable. Which one applies to you?",
      chips: ["Retail", "Healthcare", "Insurance", "Logistics"]
    },
    industry_specific: {
      reply: "Got it. We've delivered 8+ migrations in this domain across UK, US, and APAC markets. Our domain leads can share relevant case studies — want me to set up a call?",
      chips: ["Book a discovery call", "See case studies", "Talk to us"]
    },
    team: {
      reply: "We're 4 partners + 15 Snowflake-certified engineers. Each partner brings 15+ years across data engineering, AI, delivery, and client strategy. Want bios?",
      chips: ["See the team", "Book a discovery call"]
    },
    casestudies: {
      reply: "We have published case studies across all four products — retailer code discovery, insurer cut-over, logistics UAT, and healthcare data parity. Want to read them?",
      chips: ["Open Case Studies", "Book a demo"]
    },
    fallback: {
      reply: [
        "I want to make sure I get you the right answer. Pick what's closest to what you need:"
      ],
      chips: ["Tell me about your products", "Pricing", "Book a demo", "Talk to us"]
    },
    greet: {
      reply: "Welcome back 👋 What would you like to explore?",
      chips: ["Tell me about your products", "See case studies", "Pricing", "Talk to us"]
    },
    thanks: {
      reply: "Anytime. Anything else I can help with?",
      chips: ["Book a demo", "Talk to us", "Tell me about your products"]
    },
    handoff: {
      reply: [
        "Quick details and we'll route you to the right partner — usually within an hour during business hours (IST 9–7).",
        "<em>Drop your name, work email, and a one-line context. Our team will reach out personally.</em>"
      ],
      chips: ["I'll use the contact form instead"]
    }
  };

  // Map free-text keywords to intent IDs
  const KEYWORD_INTENTS = [
    { keys: ["product", "products", "what do you do", "offerings", "tools", "leap suite"], intent: "products" },
    { keys: ["leapscan", "leap scan", "scan", "discovery", "crawl", "crawler", "inventory"], intent: "leapscan" },
    { keys: ["leapshift", "leap shift", "lift and shift", "lift-and-shift", "convert code", "code conversion", "transpile"], intent: "leapshift" },
    { keys: ["leaptest", "leap test", "test", "uat", "qa", "testing"], intent: "leaptest" },
    { keys: ["leaplens", "leap lens", "data parity", "validate data", "reconcile", "validation"], intent: "leaplens" },
    { keys: ["price", "pricing", "cost", "quote", "rate", "how much", "budget"], intent: "pricing" },
    { keys: ["demo", "show me", "walkthrough", "see it"], intent: "demo" },
    { keys: ["sales", "human", "talk to someone", "person", "agent", "partner", "head"], intent: "sales" },
    { keys: ["retail", "ecommerce", "e-commerce"], intent: "industry_specific" },
    { keys: ["health", "healthcare", "hospital", "pharma"], intent: "industry_specific" },
    { keys: ["insurance", "insurer"], intent: "industry_specific" },
    { keys: ["logistics", "supply chain", "shipping", "freight"], intent: "industry_specific" },
    { keys: ["industry", "industries", "domain", "vertical"], intent: "industries" },
    { keys: ["team", "partners", "founders", "who are you"], intent: "team" },
    { keys: ["case study", "case studies", "examples", "references"], intent: "casestudies" },
    { keys: ["share my details", "my details", "contact me", "call me"], intent: "handoff" },
    { keys: ["hi", "hello", "hey", "yo", "good morning", "good afternoon"], intent: "greet" },
    { keys: ["thanks", "thank you", "thx", "appreciate"], intent: "thanks" }
  ];

  // -------- Build DOM --------
  function el(tag, cls, html) {
    const e = document.createElement(tag);
    if (cls) e.className = cls;
    if (html != null) e.innerHTML = html;
    return e;
  }

  function buildChatbot() {
    // Launcher
    const launcher = el("button", "chatbot-launcher");
    launcher.setAttribute("aria-label", "Open chat");
    launcher.innerHTML = `
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
      </svg>`;
    document.body.appendChild(launcher);

    // Panel
    const panel = el("div", "chatbot");
    panel.setAttribute("role", "dialog");
    panel.setAttribute("aria-label", "Sales chatbot");
    panel.innerHTML = `
      <div class="chatbot__head">
        <div class="agent-avatar">${BOT.initials}</div>
        <div>
          <div class="agent-name">${BOT.name}</div>
          <div class="agent-role">${BOT.role}</div>
        </div>
        <button class="chatbot__close" aria-label="Close chat">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M6 18L18 6"/></svg>
        </button>
      </div>
      <div class="chatbot__messages" id="cl-messages"></div>
      <form class="chatbot__input-wrap" id="cl-form" autocomplete="off">
        <input class="chatbot__input" id="cl-input" placeholder="Ask about a product, pricing, or scope..." />
        <button type="submit" class="chatbot__send" aria-label="Send">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4z"/></svg>
        </button>
      </form>
      <div class="chatbot__foot">Powered by CloudLeapers AI · Demo</div>
    `;
    document.body.appendChild(panel);
    return { launcher, panel };
  }

  // -------- Open / close --------
  function toggle(panel, open) {
    panel.classList.toggle("open", open);
  }

  // -------- Render messages --------
  function addMessage(container, type, html) {
    const m = el("div", `msg msg--${type}`);
    m.innerHTML = html;
    container.appendChild(m);
    container.scrollTop = container.scrollHeight;
    return m;
  }

  function addChips(container, chips, onPick) {
    if (!chips || !chips.length) return;
    const wrap = el("div", "chips");
    chips.forEach(label => {
      const b = el("button", "chip", label);
      b.type = "button";
      b.addEventListener("click", () => {
        // Remove all chip groups so the conversation moves forward
        container.querySelectorAll(".chips").forEach(c => c.remove());
        addMessage(container, "user", label);
        onPick(label);
      });
      wrap.appendChild(b);
    });
    container.appendChild(wrap);
    container.scrollTop = container.scrollHeight;
  }

  function showTyping(container) {
    const t = el("div", "typing");
    t.innerHTML = "<span></span><span></span><span></span>";
    container.appendChild(t);
    container.scrollTop = container.scrollHeight;
    return t;
  }

  // -------- Intent resolution --------
  function resolveIntent(text) {
    const t = text.toLowerCase().trim();
    if (!t) return "fallback";
    for (const m of KEYWORD_INTENTS) {
      if (m.keys.some(k => t.includes(k))) return m.intent;
    }
    return "fallback";
  }

  function deliverIntent(container, intentKey, onChip) {
    const intent = INTENTS[intentKey] || INTENTS.fallback;
    const replies = Array.isArray(intent.reply) ? intent.reply : [intent.reply];

    const typing = showTyping(container);
    let i = 0;
    const playOne = () => {
      if (i >= replies.length) {
        typing.remove();
        if (intent.chips) addChips(container, intent.chips, onChip);
        return;
      }
      // Cosmetic delay between bot lines
      setTimeout(() => {
        addMessage(container, "bot", replies[i]);
        i++;
        playOne();
      }, i === 0 ? 750 : 550);
    };
    playOne();
  }

  // -------- Init --------
  document.addEventListener("DOMContentLoaded", () => {
    const { launcher, panel } = buildChatbot();
    const messages = panel.querySelector("#cl-messages");
    const form = panel.querySelector("#cl-form");
    const input = panel.querySelector("#cl-input");
    const closeBtn = panel.querySelector(".chatbot__close");

    let started = false;

    const handleChip = (label) => {
      const intent = resolveIntent(label);
      // Map a few exact chip labels for cleaner routing
      const exact = {
        "Tell me about your products": "products",
        "Book a demo": "demo",
        "Talk to us": "sales",
        "Pricing": "pricing",
        "See case studies": "casestudies",
        "Open Case Studies": () => { window.location.href = "case-studies.html"; },
        "See the team": () => { window.location.href = "team.html"; },
        "Book a discovery call": () => { window.location.href = "contact.html"; },
        "Send me an email": () => { window.location.href = "mailto:" + BOT.sales_handoff_email; },
        "I'll use the contact form instead": () => { window.location.href = "contact.html"; },
        "Other products": "products",
        "Retail": "industry_specific",
        "Healthcare": "industry_specific",
        "Insurance": "industry_specific",
        "Logistics": "industry_specific",
        "Share my details": "handoff"
      };
      if (typeof exact[label] === "function") return exact[label]();
      const finalIntent = exact[label] || intent;
      deliverIntent(messages, finalIntent, handleChip);
    };

    const start = () => {
      if (started) return;
      started = true;
      // Welcome sequence
      const typing = showTyping(messages);
      setTimeout(() => {
        addMessage(messages, "bot", BOT.welcome[0]);
        setTimeout(() => {
          addMessage(messages, "bot", BOT.welcome[1]);
          typing.remove();
          addChips(messages, ["Tell me about your products", "Pricing", "Book a demo", "Talk to us"], handleChip);
        }, 700);
      }, 600);
    };

    launcher.addEventListener("click", () => {
      const isOpen = panel.classList.contains("open");
      toggle(panel, !isOpen);
      if (!isOpen) {
        setTimeout(start, 200);
        setTimeout(() => input.focus(), 400);
      }
    });
    closeBtn.addEventListener("click", () => toggle(panel, false));

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const v = input.value.trim();
      if (!v) return;
      addMessage(messages, "user", v);
      input.value = "";
      const intent = resolveIntent(v);
      deliverIntent(messages, intent, handleChip);
    });
  });

  // -------- Reveal observer (scroll-in animations, page-wide) --------
  document.addEventListener("DOMContentLoaded", () => {
    const els = document.querySelectorAll(".reveal");
    if (!("IntersectionObserver" in window)) {
      els.forEach(e => e.classList.add("in"));
      return;
    }
    const io = new IntersectionObserver((entries) => {
      entries.forEach(en => {
        if (en.isIntersecting) {
          en.target.classList.add("in");
          io.unobserve(en.target);
        }
      });
    }, { threshold: 0.12, rootMargin: "0px 0px -40px 0px" });
    els.forEach(e => io.observe(e));
  });
})();
