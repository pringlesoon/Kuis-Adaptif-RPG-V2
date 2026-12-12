@verbatim
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="color-scheme" content="light" />
    <link rel="icon" href="data:," />
    <title>Kuis Adaptif RPG</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
      :root {
        --bg: #FFF1E6;
        --bg-soft: #FFE8D6;
        --card: #FFFFFF;
        --ink: #2B2B2B;
        --gray: #6B7280;
        --gray-soft: #9CA3AF;
        --line: #F3DFC9;
        --orange: #F97316;
        --orange-dark: #EA580C;
        --orange-soft: #FFF3E4;
        --teal: #0E7C7B;
        --teal-bright: #14B8A6;
        --teal-soft: #E6F6F5;
        --blue: #2563EB;
        --blue-soft: #EFF6FF;
        --sky: #38BDF8;
        --yellow: #FACC15;
        --yellow-soft: #FEF9C3;
        --purple: #A855F7;
        --pink: #EC4899;
        --red: #EF4444;
        --red-bg: #FEF2F2;
        --green-bg: #ECFDF5;
        --radius: 20px;
        --shadow: 0 2px 10px rgba(180, 110, 40, 0.08);
        --shadow-lg: 0 10px 30px rgba(180, 110, 40, 0.16);
      }
      * { box-sizing: border-box; }
      html { -webkit-text-size-adjust: 100%; }
      body {
        margin: 0;
        font-family: "Poppins", system-ui, -apple-system, "Segoe UI", sans-serif;
        background: var(--bg);
        color: var(--ink);
        font-size: 15.5px;
        line-height: 1.55;
      }
      /* Decorative flat shapes on the page background */
      body::before, body::after {
        content: "";
        position: fixed;
        border-radius: 50%;
        z-index: 0;
        pointer-events: none;
      }
      body::before { width: 340px; height: 340px; background: #FFE0C2; top: -140px; right: -110px; opacity: .55; }
      body::after { width: 260px; height: 260px; background: #D9F2F0; bottom: -120px; left: -90px; opacity: .6; }
      #app { position: relative; z-index: 1; }
      .hidden { display: none !important; }
      h1, h2, h3 { margin: 0; color: var(--ink); line-height: 1.25; }
      p { margin: 0; }
      button { font-family: inherit; cursor: pointer; }
      button, [role="button"], select, summary, input:not([type="checkbox"], [type="radio"]) { min-height: 2.75rem; }
      :focus-visible { outline: 3px solid var(--teal-bright); outline-offset: 2px; border-radius: 8px; }
      svg.ic { flex: none; display: inline-block; vertical-align: middle; }

      /* ---------- Layout ---------- */
      .wrap { max-width: 1120px; margin: 0 auto; padding: 20px 16px 110px; }
      @media (min-width: 860px) { .wrap { padding: 28px 24px 48px; } }
      .screen { min-height: 100dvh; }

      /* ---------- Buttons ---------- */
      .btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        border: none; border-radius: 999px; font-weight: 700; font-size: 15.5px;
        padding: 12px 22px; min-height: 48px; text-decoration: none;
        transition: transform .08s ease, background .15s ease, box-shadow .15s ease;
      }
      .btn:active { transform: scale(.98); }
      .btn-primary { background: var(--orange); color: #fff; box-shadow: 0 4px 14px rgba(249, 115, 22, .35); width: 100%; }
      .btn-primary:hover { background: var(--orange-dark); }
      .btn-primary:disabled { background: #FDBA74; box-shadow: none; cursor: not-allowed; }
      .btn-auto { width: auto; }
      .btn-secondary { background: #fff; color: var(--teal); border: 2px solid var(--teal); }
      .btn-secondary:hover { background: var(--teal-soft); }
      .btn-ghost { background: transparent; color: var(--gray); border: 2px solid var(--line); }
      .btn-ghost:hover { border-color: var(--gray-soft); color: var(--ink); }
      .btn-danger-ghost { background: #fff; color: var(--red); border: 2px solid #FECACA; }
      .link { color: var(--blue); font-weight: 600; text-decoration: none; background: none; border: none; font-size: inherit; padding: 6px 2px; min-height: 36px; display: inline-flex; align-items: center; }
      .link:hover { text-decoration: underline; }
      .spinner { width: 18px; height: 18px; border: 3px solid rgba(255,255,255,.45); border-top-color: #fff; border-radius: 50%; animation: spin .7s linear infinite; }
      @keyframes spin { to { transform: rotate(360deg); } }

      /* ---------- Cards & forms ---------- */
      .card { background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); padding: 20px; }
      .field { margin-bottom: 16px; }
      .field label { display: block; font-weight: 600; font-size: 14.5px; margin-bottom: 6px; }
      .field input, .field select {
        width: 100%; border: 2px solid #E5E7EB; border-radius: 14px; padding: 11px 14px;
        font: inherit; font-size: 15.5px; background: #fff; color: var(--ink);
      }
      .field input::placeholder { color: var(--gray-soft); }
      .field input:focus, .field select:focus { border-color: var(--teal-bright); outline: none; box-shadow: 0 0 0 3px var(--teal-soft); }
      .field input.err { border-color: var(--red); }
      .hint-text { font-size: 13px; color: var(--gray); margin-top: 5px; }
      .err-text { font-size: 13.5px; color: var(--red); margin-top: 5px; font-weight: 500; display: flex; gap: 5px; align-items: flex-start; }
      .form-error {
        background: var(--red-bg); border: 1.5px solid #FECACA; color: #B91C1C;
        border-radius: 14px; padding: 11px 14px; font-size: 14.5px; font-weight: 500; margin-bottom: 16px;
        display: flex; gap: 8px; align-items: flex-start;
      }
      .notice-info {
        background: var(--blue-soft); border: 1.5px solid #BFDBFE; color: #1E40AF;
        border-radius: 14px; padding: 11px 14px; font-size: 14.5px; font-weight: 500; margin-bottom: 16px;
        display: flex; gap: 8px; align-items: flex-start;
      }

      /* ---------- Auth screens ---------- */
      .auth-wrap { max-width: 980px; margin: 0 auto; padding: 28px 16px 48px; min-height: 100dvh; display: flex; flex-direction: column; justify-content: center; }
      .auth-grid { display: grid; gap: 22px; align-items: center; }
      @media (min-width: 860px) { .auth-grid { grid-template-columns: 1fr 1.05fr; } }
      .auth-illus { display: none; }
      @media (min-width: 860px) { .auth-illus { display: block; } }
      .auth-card { padding: 26px 24px; }
      .auth-card h1 { font-size: 27px; font-weight: 800; color: var(--teal); margin-bottom: 4px; }
      .auth-sub { color: var(--gray); margin-bottom: 20px; font-size: 15px; }
      .auth-foot { text-align: center; margin-top: 16px; color: var(--gray); font-size: 14.5px; }
      .pw-row { display: flex; justify-content: space-between; align-items: baseline; }

      /* ---------- Top / bottom navigation ---------- */
      .topnav {
        display: none;
        position: sticky; top: 0; z-index: 40;
        background: rgba(255, 241, 230, .92); backdrop-filter: blur(6px);
        border-bottom: 1.5px solid var(--line);
      }
      @media (min-width: 860px) { .topnav { display: block; } }
      .topnav-inner { max-width: 1120px; margin: 0 auto; padding: 10px 24px; display: flex; gap: 6px; justify-content: center; }
      .nav-item {
        display: inline-flex; align-items: center; gap: 7px; border: none; background: transparent;
        font: inherit; font-weight: 600; font-size: 15px; color: var(--gray);
        padding: 9px 16px; border-radius: 999px; min-height: 44px;
      }
      .nav-item.active { color: var(--teal); background: var(--teal-soft); font-weight: 700; }
      .bottomnav {
        position: fixed; left: 0; right: 0; bottom: 0; z-index: 40;
        background: #fff; border-top: 1.5px solid var(--line);
        display: flex; justify-content: space-around;
        padding: 6px 4px calc(6px + env(safe-area-inset-bottom));
        box-shadow: 0 -4px 16px rgba(180, 110, 40, .08);
      }
      @media (min-width: 860px) { .bottomnav { display: none; } }
      .bottomnav .nav-item { flex-direction: column; gap: 2px; font-size: 11.5px; padding: 6px 8px; min-height: 52px; border-radius: 14px; }
      .bottomnav .nav-item.active { background: var(--teal-soft); }

      /* ---------- Dashboard ---------- */
      .greet { font-size: 21px; font-weight: 700; margin-bottom: 2px; }
      .greet-sub { color: var(--gray); font-size: 14.5px; }
      .char-card { display: flex; gap: 16px; align-items: center; padding: 18px 20px; cursor: pointer; }
      .char-card .avatar-box { width: 84px; height: 84px; border-radius: 22px; background: var(--bg-soft); display: flex; align-items: flex-end; justify-content: center; overflow: hidden; flex: none; }
      .char-meta { flex: 1; min-width: 0; }
      .char-name { font-size: 19px; font-weight: 800; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
      .lvl-badge { background: var(--yellow); color: #713F12; font-size: 12.5px; font-weight: 800; padding: 2px 10px; border-radius: 999px; }
      .char-class { color: var(--gray); font-size: 13.5px; font-weight: 500; }
      .xpbar { margin-top: 10px; }
      .bar-track { height: 14px; background: #F1F5F9; border-radius: 999px; overflow: hidden; }
      .bar-fill { height: 100%; border-radius: 999px; transition: width .7s ease; }
      .bar-fill.xp { background: var(--orange); }
      .bar-fill.topic { background: var(--teal-bright); }
      .bar-label { font-size: 13px; color: var(--gray); font-weight: 600; margin-top: 5px; display: flex; justify-content: space-between; gap: 8px; }
      .streak-chip { display: inline-flex; align-items: center; gap: 6px; background: var(--orange-soft); color: var(--orange-dark); font-weight: 700; font-size: 13.5px; padding: 5px 12px; border-radius: 999px; }
      .stack { display: grid; gap: 16px; }
      .section-title { font-size: 19px; font-weight: 800; margin: 26px 0 12px; }
      .section-title:first-child { margin-top: 0; }
      .reminder-card { border: 2px solid #BFDBFE; background: linear-gradient(0deg, #fff, #fff); display: flex; gap: 14px; align-items: center; }
      .reminder-ic { width: 52px; height: 52px; border-radius: 16px; background: var(--blue-soft); display: flex; align-items: center; justify-content: center; flex: none; }
      .reminder-card h3 { font-size: 16.5px; }
      .reminder-card p { color: var(--gray); font-size: 14px; }
      .row-between { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
      .shortcut-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
      .shortcut { display: flex; gap: 12px; align-items: center; text-align: left; font: inherit; background: #fff; border: none; border-radius: var(--radius); box-shadow: var(--shadow); padding: 16px; cursor: pointer; }
      .shortcut h3 { font-size: 15.5px; }
      .shortcut p { color: var(--gray); font-size: 13px; }
      .shortcut .ic-box { width: 46px; height: 46px; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex: none; }

      /* ---------- Skeleton ---------- */
      .skel { border-radius: var(--radius); background: #fff; padding: 20px; box-shadow: var(--shadow); }
      .skel-line { height: 14px; border-radius: 8px; background: #FDEBD7; margin-bottom: 10px; animation: pulse 1.1s ease-in-out infinite; }
      @keyframes pulse { 0%,100% { opacity: .55; } 50% { opacity: 1; } }

      /* ---------- Topic cards ---------- */
      .topic-grid { display: grid; gap: 14px; grid-template-columns: 1fr; }
      @media (min-width: 640px) { .topic-grid { grid-template-columns: 1fr 1fr; } }
      @media (min-width: 1020px) { .topic-grid { grid-template-columns: repeat(4, 1fr); } }
      .topic-card { display: flex; flex-direction: column; gap: 8px; padding: 18px; position: relative; }
      .topic-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
      .topic-ic { width: 52px; height: 52px; border-radius: 16px; display: flex; align-items: center; justify-content: center; }
      .topic-card h3 { font-size: 17px; font-weight: 700; }
      .topic-card .desc { color: var(--gray); font-size: 13.5px; flex: 1; }
      .badge-tuntas { background: var(--yellow); color: #713F12; font-size: 12px; font-weight: 800; padding: 3px 10px; border-radius: 999px; display: inline-flex; gap: 4px; align-items: center; }
      .due-marker { display: inline-flex; align-items: center; gap: 5px; background: var(--blue-soft); color: var(--blue); font-size: 12.5px; font-weight: 700; padding: 3px 10px; border-radius: 999px; }
      .topic-card .btn { margin-top: 4px; }
      .btn-topic { background: #fff; border: 2px solid var(--teal); color: var(--teal); width: 100%; }
      .btn-topic:hover { background: var(--teal-soft); }
      .btn-topic.primary { background: var(--orange); border-color: var(--orange); color: #fff; box-shadow: 0 4px 14px rgba(249,115,22,.3); }
      .btn-topic.primary:hover { background: var(--orange-dark); }

      /* ---------- Practice / exam ---------- */
      .quiz-top { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
      .quiz-top .grow { flex: 1; }
      .icon-btn { width: 44px; height: 44px; border-radius: 50%; border: 2px solid var(--line); background: #fff; display: inline-flex; align-items: center; justify-content: center; color: var(--gray); flex: none; }
      .icon-btn:hover { color: var(--ink); border-color: var(--gray-soft); }
      .q-meta { font-weight: 700; font-size: 14.5px; }
      .q-topic-name { color: var(--teal); font-weight: 700; font-size: 14.5px; }
      .diff-badge { font-size: 12px; font-weight: 800; padding: 3px 10px; border-radius: 999px; }
      .diff-1 { background: var(--teal-soft); color: var(--teal); }
      .diff-2 { background: var(--yellow-soft); color: #854D0E; }
      .diff-3 { background: #FFEDD5; color: var(--orange-dark); }
      .repeat-badge { display: inline-flex; align-items: center; gap: 5px; background: var(--blue-soft); color: var(--blue); font-size: 12.5px; font-weight: 700; padding: 4px 11px; border-radius: 999px; margin-bottom: 10px; }
      .question-card { padding: 22px 20px; }
      .question-text { font-size: 17.5px; font-weight: 600; line-height: 1.55; }
      .question-text code, .opt code { background: #FFF7ED; border: 1px solid var(--line); border-radius: 6px; padding: 0 5px; font-family: ui-monospace, "Cascadia Mono", Consolas, monospace; font-size: .92em; }
      .options { display: grid; gap: 10px; margin-top: 18px; }
      .opt {
        display: flex; gap: 12px; align-items: center; text-align: left; width: 100%;
        background: #fff; border: 2px solid #EDE4D8; border-radius: 16px; padding: 13px 15px;
        font: inherit; font-size: 15.5px; min-height: 52px; color: var(--ink);
      }
      .opt:hover:not(:disabled) { border-color: var(--teal-bright); }
      .opt .letter { width: 32px; height: 32px; border-radius: 10px; background: var(--bg-soft); color: var(--orange-dark); font-weight: 800; display: flex; align-items: center; justify-content: center; flex: none; font-size: 14.5px; }
      .opt .mark { margin-left: auto; flex: none; display: none; }
      .opt.correct { border-color: var(--teal-bright); background: var(--green-bg); }
      .opt.correct .letter { background: var(--teal); color: #fff; }
      .opt.correct .mark { display: block; color: var(--teal); }
      .opt.wrong { border-color: var(--red); background: var(--red-bg); }
      .opt.wrong .letter { background: var(--red); color: #fff; }
      .opt.wrong .mark { display: block; color: var(--red); }
      .opt.dim { opacity: .55; }
      .opt:disabled { cursor: default; }
      .opt.selected { border-color: var(--blue); background: var(--blue-soft); }
      .opt.selected .letter { background: var(--blue); color: #fff; }
      .feedback { border-radius: 16px; padding: 15px 16px; margin-top: 16px; font-size: 15px; }
      .feedback.good { background: var(--green-bg); border: 1.5px solid #A7F3D0; }
      .feedback.bad { background: var(--red-bg); border: 1.5px solid #FECACA; }
      .feedback .fb-head { font-weight: 800; display: flex; align-items: center; gap: 7px; margin-bottom: 5px; }
      .feedback.good .fb-head { color: var(--teal); }
      .feedback.bad .fb-head { color: #B91C1C; }
      .feedback .due-note { margin-top: 9px; display: inline-flex; gap: 6px; align-items: center; background: #fff; border: 1.5px solid #BFDBFE; color: var(--blue); font-weight: 700; font-size: 13px; padding: 4px 11px; border-radius: 999px; }
      .xp-pop { display: inline-flex; align-items: center; gap: 5px; background: var(--yellow); color: #713F12; font-weight: 800; font-size: 13.5px; padding: 4px 12px; border-radius: 999px; animation: pop .35s ease; }
      @keyframes pop { 0% { transform: scale(.6); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
      .skills-bar { display: flex; gap: 10px; margin-top: 16px; flex-wrap: wrap; }
      .skill-btn {
        flex: 1; min-width: 100px; display: flex; flex-direction: column; align-items: center; gap: 2px;
        background: #fff; border: 2px solid var(--line); border-radius: 16px; padding: 10px 6px;
        font: inherit; font-weight: 700; font-size: 13.5px; color: var(--ink); min-height: 64px;
      }
      .skill-btn small { font-weight: 600; color: var(--gray); font-size: 12px; }
      .skill-btn:disabled { opacity: .45; cursor: not-allowed; }
      .skill-btn:not(:disabled):hover { border-color: var(--yellow); background: #FFFDF5; }
      .hint-box { background: var(--yellow-soft); border: 1.5px solid var(--yellow); border-radius: 14px; padding: 11px 14px; margin-top: 14px; font-size: 14.5px; }
      .quiz-actions { margin-top: 18px; display: flex; gap: 10px; }
      .quiz-actions .btn { flex: 1; }
      .hearts { display: inline-flex; gap: 3px; align-items: center; }

      /* Exam */
      .timer { font-size: 21px; font-weight: 800; font-variant-numeric: tabular-nums; display: inline-flex; align-items: center; gap: 7px; background: #fff; border: 2px solid var(--line); padding: 6px 15px; border-radius: 999px; }
      .timer.warn { color: var(--orange-dark); border-color: var(--orange); background: var(--orange-soft); }
      .timer.danger { color: #B91C1C; border-color: var(--red); background: var(--red-bg); }
      .exam-layout { display: grid; gap: 16px; }
      @media (min-width: 900px) { .exam-layout { grid-template-columns: 210px 1fr; align-items: start; } }
      .navsoal { display: flex; gap: 8px; overflow-x: auto; padding: 14px; scrollbar-width: thin; }
      @media (min-width: 900px) { .navsoal { flex-wrap: wrap; overflow: visible; position: sticky; top: 84px; } }
      .navsoal button {
        width: 42px; height: 42px; border-radius: 12px; border: 2px solid var(--line); background: #fff;
        font: inherit; font-weight: 700; flex: none; position: relative; color: var(--ink);
      }
      .navsoal button.answered { background: var(--teal-soft); border-color: var(--teal-bright); color: var(--teal); }
      .navsoal button.current { border-color: var(--orange); box-shadow: 0 0 0 2px #FFD9B8; }
      .navsoal button .flagdot { position: absolute; top: -5px; right: -5px; width: 13px; height: 13px; border-radius: 50%; background: var(--yellow); border: 2px solid #fff; display: none; }
      .navsoal button.flagged .flagdot { display: block; }
      .flag-toggle { display: inline-flex; align-items: center; gap: 7px; background: none; border: none; font: inherit; font-weight: 600; color: var(--gray); padding: 8px 4px; min-height: 44px; }
      .flag-toggle.on { color: #854D0E; }

      /* ---------- Results ---------- */
      .result-hero { text-align: center; padding: 28px 20px; }
      .result-hero h1 { font-size: 28px; font-weight: 800; color: var(--teal); }
      .score-big { font-size: 52px; font-weight: 800; line-height: 1.1; margin: 8px 0 2px; }
      .score-sub { color: var(--gray); font-weight: 600; }
      .levelup-block { background: var(--yellow-soft); border: 2px solid var(--yellow); border-radius: var(--radius); padding: 22px; text-align: center; }
      .levelup-block .big-badge { width: 86px; height: 86px; margin: 0 auto 8px; background: var(--yellow); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 18px rgba(250, 204, 21, .5); }
      .wrong-item { display: flex; gap: 12px; align-items: center; justify-content: space-between; padding: 13px 0; border-bottom: 1.5px solid #F7E9D7; }
      .wrong-item:last-child { border-bottom: none; }
      .wrong-item .t { font-weight: 700; font-size: 15px; }
      .wrong-item .s { color: var(--gray); font-size: 13.5px; }
      .btn-small { min-height: 42px; padding: 8px 16px; font-size: 14px; width: auto; flex: none; }

      /* ---------- Character creation ---------- */
      .pick-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
      @media (min-width: 640px) { .pick-grid { grid-template-columns: repeat(6, 1fr); } }
      .pick-card { border: 3px solid #EFE3D3; background: #fff; border-radius: 18px; padding: 8px 4px 4px; cursor: pointer; display: flex; align-items: flex-end; justify-content: center; overflow: hidden; min-height: 84px; }
      .pick-card.sel { border-color: var(--teal); background: var(--teal-soft); }
      .class-grid { display: grid; gap: 12px; }
      @media (min-width: 700px) { .class-grid { grid-template-columns: repeat(3, 1fr); } }
      .class-card { border: 3px solid #EFE3D3; background: #fff; border-radius: 18px; padding: 16px; cursor: pointer; text-align: left; font: inherit; width: 100%; }
      .class-card.sel { border-color: var(--teal); background: var(--teal-soft); }
      .class-card h3 { font-size: 16.5px; margin: 8px 0 3px; }
      .class-card p { color: var(--gray); font-size: 13.5px; }
      .class-ic { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; }
      .chips { display: flex; gap: 9px; flex-wrap: wrap; }
      .chip { border: 2px solid var(--line); background: #fff; border-radius: 999px; padding: 8px 14px; font: inherit; font-weight: 600; font-size: 14px; display: inline-flex; gap: 7px; align-items: center; min-height: 44px; }
      .chip .dot { width: 16px; height: 16px; border-radius: 50%; border: 2px solid rgba(0,0,0,.08); }
      .chip.sel { border-color: var(--teal); background: var(--teal-soft); color: var(--teal); }
      .preview-box { background: var(--bg-soft); border-radius: var(--radius); padding: 18px 14px 0; display: flex; flex-direction: column; align-items: center; overflow: hidden; }
      .preview-name { font-weight: 800; font-size: 18px; margin-top: 6px; }
      .preview-class { color: var(--gray); font-size: 13.5px; font-weight: 600; margin-bottom: 12px; }
      .char-layout { display: grid; gap: 18px; }
      @media (min-width: 860px) { .char-layout { grid-template-columns: 340px 1fr; align-items: start; } .preview-box { position: sticky; top: 24px; } }

      /* ---------- Progress / profile ---------- */
      .profile-card { display: flex; gap: 16px; align-items: center; flex-wrap: wrap; }
      .stat-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
      @media (min-width: 700px) { .stat-grid { grid-template-columns: repeat(4, 1fr); } }
      .stat-box { text-align: center; padding: 16px 10px; }
      .stat-box .num { font-size: 25px; font-weight: 800; color: var(--teal); }
      .stat-box .lbl { color: var(--gray); font-size: 13px; font-weight: 600; }
      .prog-row { width: 100%; display: block; text-align: left; background: none; border: none; border-bottom: 1.5px solid #F7E9D7; padding: 13px 2px; font: inherit; cursor: pointer; }
      .prog-row:last-child { border-bottom: none; }
      .prog-row .pr-head { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; margin-bottom: 6px; }
      .prog-row .pr-name { font-weight: 700; font-size: 15px; display: flex; gap: 8px; align-items: center; }
      .prog-row .pr-pct { color: var(--gray); font-weight: 700; font-size: 13.5px; }
      .badge-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
      @media (min-width: 700px) { .badge-grid { grid-template-columns: repeat(4, 1fr); } }
      .badge-item { text-align: center; padding: 16px 10px; }
      .badge-item .b-ic { width: 58px; height: 58px; border-radius: 50%; margin: 0 auto 8px; display: flex; align-items: center; justify-content: center; }
      .badge-item .b-name { font-weight: 700; font-size: 14px; }
      .badge-item .b-req { color: var(--gray); font-size: 12.5px; }
      .badge-item.locked { opacity: .55; }
      .badge-item.locked .b-ic { background: #F3F4F6 !important; color: var(--gray-soft) !important; }
      .settings-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 13px 0; border-bottom: 1.5px solid #F7E9D7; }
      .settings-row:last-child { border-bottom: none; }
      .settings-row .t { font-weight: 600; }
      .settings-row .s { color: var(--gray); font-size: 13.5px; }
      .empty-state { text-align: center; padding: 26px 16px; }
      .empty-state p { color: var(--gray); margin: 8px 0 16px; }
      .two-col { display: grid; gap: 16px; }
      @media (min-width: 900px) { .two-col { grid-template-columns: 1fr 1fr; align-items: start; } }

      /* ---------- Dialog & toast ---------- */
      .overlay { position: fixed; inset: 0; background: rgba(60, 35, 10, .45); z-index: 80; display: flex; align-items: center; justify-content: center; padding: 18px; }
      .dialog { background: #fff; border-radius: 22px; padding: 24px; max-width: 420px; width: 100%; box-shadow: var(--shadow-lg); }
      .dialog h2 { font-size: 19px; margin-bottom: 8px; }
      .dialog p { color: var(--gray); font-size: 15px; }
      .dialog .d-actions { display: flex; gap: 10px; margin-top: 20px; }
      .dialog .d-actions .btn { flex: 1; }
      .toast {
        position: fixed; left: 50%; bottom: 96px; transform: translateX(-50%) translateY(20px);
        background: var(--ink); color: #fff; font-weight: 600; font-size: 14.5px;
        padding: 11px 20px; border-radius: 999px; z-index: 90; opacity: 0; pointer-events: none;
        transition: opacity .25s ease, transform .25s ease; max-width: calc(100vw - 32px); text-align: center;
      }
      @media (min-width: 860px) { .toast { bottom: 32px; } }
      .toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }
      @media (prefers-reduced-motion: reduce) {
        * { animation-duration: .01ms !important; transition-duration: .01ms !important; }
      }
    </style>
  </head>
  <body>
    <div id="app">

      <!-- ==================== LAYAR DAFTAR ==================== -->
      <section id="screen-daftar" class="screen">
        <div class="auth-wrap">
          <div class="auth-grid">
            <div class="auth-illus" id="illus-daftar" aria-hidden="true"></div>
            <div class="card auth-card">
              <h1>Buat akun</h1>
              <p class="auth-sub">Satu akun untuk semua latihan struktur data dan karakter RPG-mu.</p>
              <form id="form-daftar" novalidate>
                <div class="field">
                  <label for="d-nama">Nama lengkap</label>
                  <input id="d-nama" type="text" placeholder="Nama kamu" autocomplete="name" />
                  <p class="err-text hidden" id="err-d-nama"></p>
                </div>
                <div class="field">
                  <label for="d-email">Email</label>
                  <input id="d-email" type="email" placeholder="nama@email.com" autocomplete="email" />
                  <p class="err-text hidden" id="err-d-email"></p>
                </div>
                <div class="field">
                  <label for="d-sandi">Kata sandi</label>
                  <input id="d-sandi" type="password" placeholder="Buat kata sandi" autocomplete="new-password" />
                  <p class="hint-text">Minimal 8 karakter. Pakai yang mudah kamu ingat.</p>
                  <p class="err-text hidden" id="err-d-sandi"></p>
                </div>
                <button type="submit" class="btn btn-primary" id="btn-daftar">Daftar</button>
              </form>
              <p class="auth-foot">Sudah punya akun? <button class="link" id="ke-masuk">Masuk</button></p>
            </div>
          </div>
        </div>
      </section>

      <!-- ==================== LAYAR MASUK ==================== -->
      <section id="screen-masuk" class="screen hidden">
        <div class="auth-wrap">
          <div class="auth-grid">
            <div class="auth-illus" id="illus-masuk" aria-hidden="true"></div>
            <div class="card auth-card">
              <h1>Masuk</h1>
              <p class="auth-sub">Selamat datang kembali. Lanjutkan petualangan belajarmu.</p>
              <div class="notice-info hidden" id="masuk-notice"></div>
              <div class="form-error hidden" id="masuk-error"></div>
              <form id="form-masuk" novalidate>
                <div class="field">
                  <label for="m-email">Email</label>
                  <input id="m-email" type="email" placeholder="nama@email.com" autocomplete="email" />
                </div>
                <div class="field">
                  <div class="pw-row">
                    <label for="m-sandi">Kata sandi</label>
                    <button type="button" class="link" id="lupa-sandi" style="font-size:13.5px;">Lupa kata sandi?</button>
                  </div>
                  <input id="m-sandi" type="password" placeholder="Kata sandi kamu" autocomplete="current-password" />
                </div>
                <button type="submit" class="btn btn-primary" id="btn-masuk">Masuk</button>
              </form>
              <p class="auth-foot">Belum punya akun? <button class="link" id="ke-daftar">Daftar</button></p>
            </div>
          </div>
        </div>
      </section>

      <!-- ==================== LAYAR BUAT KARAKTER ==================== -->
      <section id="screen-karakter" class="screen hidden">
        <div class="wrap" style="max-width:1020px;">
          <h1 style="font-size:26px; font-weight:800; color:var(--teal);" id="karakter-judul">Buat karaktermu</h1>
          <p style="color:var(--gray); margin:4px 0 20px;" id="karakter-sub">Karakter dibuat sekali saja di awal. Nanti dia yang naik level setiap kamu belajar. Nama dan gaya masih bisa diubah lagi di Profil.</p>
          <div class="char-layout">
            <div class="preview-box card" style="box-shadow:var(--shadow);">
              <div id="preview-avatar"></div>
              <div class="preview-name" id="preview-nama">Karakter Kamu</div>
              <div class="preview-class" id="preview-kelas">Pilih kelas dulu yuk</div>
            </div>
            <div class="stack">
              <div class="card">
                <h2 style="font-size:17px; margin-bottom:12px;">Pilih avatar</h2>
                <div class="pick-grid" id="avatar-grid"></div>
              </div>
              <div class="card">
                <h2 style="font-size:17px; margin-bottom:12px;">Pilih kelas karakter</h2>
                <div class="class-grid" id="kelas-grid"></div>
              </div>
              <div class="card">
                <div class="field" style="margin-bottom:14px;">
                  <label for="k-nama">Nama karakter</label>
                  <input id="k-nama" type="text" maxlength="16" placeholder="Misalnya: Bima" />
                  <p class="hint-text"><span id="k-counter">0</span>/16 karakter</p>
                  <p class="err-text hidden" id="err-k-nama"></p>
                </div>
                <h3 style="font-size:15px; margin-bottom:10px;">Warna pakaian</h3>
                <div class="chips" id="warna-chips"></div>
              </div>
              <div id="karakter-actions">
                <button class="btn btn-primary" id="btn-simpan-karakter">Simpan dan mulai</button>
                <button class="btn btn-ghost" id="btn-lewati-karakter" style="width:100%; margin-top:10px;">Lewati dulu, pakai karakter bawaan</button>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ==================== APLIKASI UTAMA ==================== -->
      <div id="shell" class="hidden">
        <nav class="topnav" aria-label="Navigasi utama">
          <div class="topnav-inner" id="topnav-items"></div>
        </nav>
        <main class="wrap">

          <!-- BERANDA -->
          <section id="view-beranda">
            <div id="beranda-skeleton" class="stack">
              <div class="skel"><div class="skel-line" style="width:55%"></div><div class="skel-line" style="width:80%"></div><div class="skel-line" style="width:65%"></div></div>
              <div class="skel"><div class="skel-line" style="width:40%"></div><div class="skel-line" style="width:90%"></div></div>
              <div class="skel"><div class="skel-line" style="width:50%"></div><div class="skel-line" style="width:75%"></div></div>
            </div>
            <div id="beranda-isi" class="hidden">
              <div class="row-between" style="margin-bottom:14px;">
                <div>
                  <p class="greet" id="salam">Halo!</p>
                  <p class="greet-sub" id="salam-tanggal"></p>
                </div>
                <span class="streak-chip" id="streak-chip"></span>
              </div>
              <div class="card char-card" id="kartu-karakter" role="button" tabindex="0" aria-label="Buka halaman kemajuan dan profil"></div>
              <div class="stack" style="margin-top:16px;">
                <div class="card reminder-card hidden" id="kartu-pengulangan">
                  <div class="reminder-ic" id="pengulangan-ic"></div>
                  <div style="flex:1; min-width:200px;">
                    <h3 id="pengulangan-judul">Ada soal untuk diulang</h3>
                    <p id="pengulangan-teks"></p>
                  </div>
                  <button class="btn btn-primary btn-auto" id="btn-ulangi-sekarang">Ulangi sekarang</button>
                </div>
                <div class="card hidden" id="kartu-lanjut">
                  <div class="row-between">
                    <div>
                      <p style="color:var(--gray); font-size:13px; font-weight:700;">TERAKHIR DIPELAJARI</p>
                      <h3 style="font-size:17px;" id="lanjut-nama"></h3>
                      <p style="color:var(--gray); font-size:14px;" id="lanjut-teks"></p>
                    </div>
                    <button class="btn btn-secondary btn-auto" id="btn-lanjutkan">Lanjutkan</button>
                  </div>
                </div>
                <div class="card hidden" id="kartu-mulai">
                  <h3 style="font-size:17px; margin-bottom:4px;">Mulai dari topik pertama</h3>
                  <p style="color:var(--gray); font-size:14.5px; margin-bottom:14px;">Belum ada riwayat belajar. Topik Array adalah langkah awal yang paling pas untuk memulai.</p>
                  <button class="btn btn-primary" id="btn-mulai-array">Mulai Latihan Array</button>
                </div>
                <div class="shortcut-grid">
                  <button class="shortcut" id="sc-topik">
                    <span class="ic-box" style="background:var(--teal-soft); color:var(--teal);" data-ic="topik"></span>
                    <span><h3>Pilih Topik</h3><p>8 topik struktur data</p></span>
                  </button>
                  <button class="shortcut" id="sc-ujian">
                    <span class="ic-box" style="background:#FFEDD5; color:var(--orange-dark);" data-ic="ujian"></span>
                    <span><h3>Ujian Berwaktu</h3><p>10 soal, 10 menit</p></span>
                  </button>
                  <button class="shortcut" id="sc-kemajuan">
                    <span class="ic-box" style="background:var(--blue-soft); color:var(--blue);" data-ic="kemajuan"></span>
                    <span><h3>Kemajuan</h3><p>Lihat topik terlemahmu</p></span>
                  </button>
                  <button class="shortcut" id="sc-profil">
                    <span class="ic-box" style="background:#FAE8FF; color:var(--purple);" data-ic="profil"></span>
                    <span><h3>Profil</h3><p>Karakter, badge, akun</p></span>
                  </button>
                </div>
              </div>
            </div>
          </section>

          <!-- PILIH TOPIK -->
          <section id="view-topik" class="hidden">
            <h1 style="font-size:24px; font-weight:800;">Pilih topik untuk mulai latihan</h1>
            <p style="color:var(--gray); margin:4px 0 18px;" id="topik-ringkasan"></p>
            <div class="topic-grid" id="topic-grid"></div>
          </section>

          <!-- LATIHAN -->
          <section id="view-latihan" class="hidden">
            <div class="quiz-top">
              <button class="icon-btn" id="lat-keluar" aria-label="Keluar dari latihan"></button>
              <div class="grow">
                <div class="row-between" style="flex-wrap:nowrap;">
                  <span class="q-topic-name" id="lat-topik"></span>
                  <span class="q-meta" id="lat-posisi"></span>
                </div>
                <div class="bar-track" style="margin-top:7px;"><div class="bar-fill xp" id="lat-progress" style="width:0%"></div></div>
              </div>
            </div>
            <div id="lat-isi"></div>
          </section>

          <!-- UJIAN -->
          <section id="view-ujian" class="hidden">
            <div id="ujian-mulai">
              <h1 style="font-size:24px; font-weight:800;">Ujian berwaktu</h1>
              <p style="color:var(--gray); margin:4px 0 18px;">Uji pemahamanmu tanpa bantuan, seperti ujian sungguhan.</p>
              <div class="card">
                <div class="stack" style="gap:10px;" id="ujian-info"></div>
                <div style="border-top:1.5px solid #F7E9D7; margin-top:16px; padding-top:16px;">
                  <h3 style="font-size:15.5px; margin-bottom:8px;">Aturan singkat</h3>
                  <ul style="margin:0; padding-left:20px; color:var(--gray); font-size:14.5px; display:grid; gap:5px;">
                    <li>Tidak ada penjelasan dan tidak ada petunjuk selama ujian berlangsung.</li>
                    <li>Jawaban masih bisa diganti selama waktu belum habis dan belum dikumpulkan.</li>
                    <li>Soal yang ragu-ragu bisa ditandai dulu, lalu kembali lagi nanti.</li>
                    <li>Kalau waktu habis, jawaban terkumpul otomatis.</li>
                  </ul>
                </div>
                <button class="btn btn-primary" id="btn-mulai-ujian" style="margin-top:20px;">Mulai ujian</button>
              </div>
            </div>
            <div id="ujian-jalan" class="hidden">
              <div class="quiz-top">
                <button class="icon-btn" id="uji-keluar" aria-label="Keluar dari ujian"></button>
                <div class="grow">
                  <div class="row-between" style="flex-wrap:nowrap;">
                    <span class="q-topic-name">Ujian Struktur Data</span>
                    <span class="timer" id="uji-timer"></span>
                  </div>
                  <p class="q-meta" id="uji-posisi" style="margin-top:6px;"></p>
                </div>
              </div>
              <p class="hidden" id="uji-waktu-note" style="margin-bottom:12px; font-weight:600; font-size:14px;"></p>
              <div class="exam-layout">
                <div class="card navsoal" id="uji-nav" aria-label="Navigator soal"></div>
                <div>
                  <div id="uji-isi"></div>
                  <div class="quiz-actions">
                    <button class="btn btn-ghost" id="uji-sebelumnya">Sebelumnya</button>
                    <button class="btn btn-secondary" id="uji-berikutnya">Berikutnya</button>
                  </div>
                  <button class="btn btn-primary" id="uji-kumpulkan" style="margin-top:12px;">Kumpulkan</button>
                </div>
              </div>
            </div>
          </section>

          <!-- HASIL -->
          <section id="view-hasil" class="hidden">
            <div id="hasil-isi"></div>
          </section>

          <!-- KEMAJUAN / PROFIL -->
          <section id="view-kemajuan" class="hidden">
            <h1 style="font-size:24px; font-weight:800; margin-bottom:16px;">Kemajuan dan profil</h1>
            <div id="kemajuan-isi"></div>
          </section>

        </main>
        <nav class="bottomnav" id="bottomnav" aria-label="Navigasi utama"></nav>
      </div>

      <!-- Dialog -->
      <div class="overlay hidden" id="overlay">
        <div class="dialog" role="alertdialog" aria-modal="true" aria-labelledby="dlg-judul">
          <h2 id="dlg-judul"></h2>
          <p id="dlg-teks"></p>
          <div class="d-actions">
            <button class="btn btn-ghost" id="dlg-batal">Batal</button>
            <button class="btn btn-primary btn-auto" id="dlg-ya" style="flex:1;">Ya</button>
          </div>
        </div>
      </div>
      <div class="toast" id="toast" role="status"></div>
    </div>

    <script>
    "use strict";
    /* ================= IKON FLAT (SVG) ================= */
    const ICON_PATHS = {
      beranda: '<path d="M4 11 12 4l8 7"/><path d="M6 9.5V20h12V9.5"/><path d="M10 20v-5h4v5"/>',
      topik: '<rect x="4" y="4" width="7" height="7" rx="2"/><rect x="13" y="4" width="7" height="7" rx="2"/><rect x="4" y="13" width="7" height="7" rx="2"/><rect x="13" y="13" width="7" height="7" rx="2"/>',
      ujian: '<circle cx="12" cy="13" r="7.5"/><path d="M12 9.5V13l2.5 2"/><path d="M9.5 3h5"/>',
      kemajuan: '<path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-8"/><path d="M21 20H3"/>',
      profil: '<circle cx="12" cy="8" r="4"/><path d="M4.5 20.5c1.2-3.6 4-5.4 7.5-5.4s6.3 1.8 7.5 5.4"/>',
      api: '<path d="M12 3c1 3-2.5 4.8-2.5 7.2A2.6 2.6 0 0 0 12 13a2.6 2.6 0 0 0 2.5-2.6c0-1-.6-1.8-1.2-2.7 2.3 1 4.2 3.3 4.2 6.1A5.8 5.8 0 0 1 12 19.8 5.8 5.8 0 0 1 6.5 14c0-4 3.6-5.9 5.5-11Z"/>',
      centang: '<path d="M4.5 12.5 9.5 17.5 19.5 6.5"/>',
      silang: '<path d="M6 6l12 12M18 6 6 18"/>',
      tutup: '<path d="M6 6l12 12M18 6 6 18"/>',
      bendera: '<path d="M6 21V4"/><path d="M6 5h11l-2.5 3.5L17 12H6"/>',
      hati: '<path d="M12 20.5S4 15.5 4 9.9A4.4 4.4 0 0 1 12 7a4.4 4.4 0 0 1 8 2.9c0 5.6-8 10.6-8 10.6Z"/>',
      petunjuk: '<path d="M9.5 18h5"/><path d="M10.5 21h3"/><path d="M12 3a6 6 0 0 1 3.5 10.9c-.7.5-1 1-1 2.1h-5c0-1.1-.3-1.6-1-2.1A6 6 0 0 1 12 3Z"/>',
      jam: '<path d="M7 3h10"/><path d="M7 21h10"/><path d="M8 3c0 4 8 5 8 9s-8 5-8 9"/><path d="M16 3c0 4-8 5-8 9s8 5 8 9"/>',
      pedang: '<path d="M5 19 16.5 7.5"/><path d="M14 4l6 6-3.5 1L14 8.5z"/><path d="M4 14l6 6"/><path d="M7.5 20.5 3.5 16.5"/>',
      tongkat: '<path d="M6 20 15.5 10.5"/><path d="M17.5 3l.9 2.1L20.5 6l-2.1.9L17.5 9l-.9-2.1L14.5 6l2.1-.9z"/>',
      daun: '<path d="M5 19C5 10 11 4.5 20 4c.5 9-5 15-14 15Z"/><path d="M5 19c2-5 5.5-8.5 10-10.5"/>',
      ulang: '<path d="M20 12a8 8 0 1 1-2.3-5.6"/><path d="M20 3v4.5h-4.5"/>',
      bintang: '<path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8L3.5 9.7l5.9-.9z"/>',
      trofi: '<path d="M8 4h8v5a4 4 0 0 1-8 0Z"/><path d="M8 5H4.5a3.5 3.5 0 0 0 3.6 4.5"/><path d="M16 5h3.5a3.5 3.5 0 0 1-3.6 4.5"/><path d="M12 13v3"/><path d="M8.5 20h7l-.8-4H9.3z"/>',
      buku: '<path d="M5 4.5A1.5 1.5 0 0 1 6.5 3H19v15H6.7A1.7 1.7 0 0 0 5 19.7Z"/><path d="M5 18.5V4.5"/><path d="M19 18H6.7"/>',
      target: '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1" fill="currentColor"/>',
      kunci: '<rect x="5" y="10.5" width="14" height="9.5" rx="2"/><path d="M8.5 10.5V8a3.5 3.5 0 0 1 7 0v2.5"/>',
      keluar: '<path d="M14 4H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h7"/><path d="M10 12h10"/><path d="M17 8.5 20.5 12 17 15.5"/>',
      pensil: '<path d="M4 20l1-4L16.5 4.5a2.1 2.1 0 0 1 3 3L8 19z"/><path d="M14.5 6.5l3 3"/>',
      info: '<circle cx="12" cy="12" r="9"/><path d="M12 11v5"/><path d="M12 7.8v.4"/>',
      panah: '<path d="M4 12h15"/><path d="M14 6l6 6-6 6"/>'
    };
    function ic(name, size, color) {
      size = size || 22;
      return '<svg class="ic" width="' + size + '" height="' + size + '" viewBox="0 0 24 24" fill="none" stroke="' + (color || "currentColor") + '" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + (ICON_PATHS[name] || "") + "</svg>";
    }

    /* ================= AVATAR FLAT ================= */
    const AVATAR_BASE = [
      { kulit: "#F1C27D", rambut: "#26221F", gaya: "pendek" },
      { kulit: "#FFDFC4", rambut: "#7C4A21", gaya: "panjang" },
      { kulit: "#8D5524", rambut: "#17130F", gaya: "keriting" },
      { kulit: "#FFDBAC", rambut: "#0E7C7B", gaya: "hijab" },
      { kulit: "#E0AC69", rambut: "#3B2A20", gaya: "kacamata" },
      { kulit: "#FFDFC4", rambut: "#7C3AED", gaya: "kuncir" }
    ];
    const KELAS = [
      { id: "ksatria", nama: "Ksatria Array", ikon: "pedang", warna: "#F97316", latar: "#FFEDD5", desc: "Tangguh dan teratur, seperti elemen array yang rapi berurutan." },
      { id: "penyihir", nama: "Penyihir Pointer", ikon: "tongkat", warna: "#A855F7", latar: "#F3E8FF", desc: "Lihai menunjuk alamat memori dan menghubungkan node." },
      { id: "penjaga", nama: "Penjaga Tree", ikon: "daun", warna: "#0E7C7B", latar: "#E6F6F5", desc: "Tenang menjaga akar dan cabang sampai ke daun terakhir." }
    ];
    const WARNA_PAKAIAN = [
      { nama: "Oranye", hex: "#F97316" }, { nama: "Teal", hex: "#0E7C7B" },
      { nama: "Biru", hex: "#2563EB" }, { nama: "Ungu", hex: "#A855F7" },
      { nama: "Pink", hex: "#EC4899" }, { nama: "Hijau", hex: "#16A34A" }
    ];
    function avatarSVG(baseIdx, warna, kelasId, size) {
      const b = AVATAR_BASE[baseIdx] || AVATAR_BASE[0];
      size = size || 120;
      let rambut = "";
      if (b.gaya === "panjang") rambut = '<rect x="26" y="26" width="68" height="66" rx="26" fill="' + b.rambut + '"/>';
      if (b.gaya === "hijab") rambut = '<path d="M60 12c24 0 36 16 36 38 0 16-6 26-12 32H36C30 76 24 66 24 50c0-22 12-38 36-38Z" fill="' + b.rambut + '"/>';
      let atas = "";
      if (b.gaya === "pendek" || b.gaya === "kacamata") atas = '<path d="M32 52c0-20 12-32 28-32s28 12 28 32c0 3-2 4-4 2-4-8-6-14-10-16-10 4-24 4-32-2-3 4-4 10-6 16-1 3-4 3-4 0Z" fill="' + b.rambut + '"/>';
      if (b.gaya === "panjang") atas = '<path d="M30 54c-2-22 12-36 30-36s32 14 30 36c-1 4-5 4-7 0-3-8-5-13-9-16-9 5-25 5-34-1-3 4-5 9-6 15-1 5-4 6-4 2Z" fill="' + b.rambut + '"/>';
      if (b.gaya === "keriting") atas = '<g fill="' + b.rambut + '"><circle cx="38" cy="36" r="10"/><circle cx="52" cy="27" r="11"/><circle cx="68" cy="27" r="11"/><circle cx="82" cy="36" r="10"/><circle cx="31" cy="48" r="8"/><circle cx="89" cy="48" r="8"/></g>';
      if (b.gaya === "kuncir") atas = '<path d="M34 50c0-19 11-30 26-30s26 11 26 30c0 3-2 4-4 1-3-7-5-12-9-14-9 4-23 4-30-1-3 3-4 8-5 13-1 4-4 4-4 1Z" fill="' + b.rambut + '"/><circle cx="26" cy="62" r="9" fill="' + b.rambut + '"/><path d="M24 70c-2 10 1 18 6 24l6-4c-4-6-6-12-5-18Z" fill="' + b.rambut + '"/>';
      let ekstra = "";
      if (b.gaya === "kacamata") ekstra = '<g stroke="#2B2B2B" stroke-width="2.6" fill="none"><circle cx="48" cy="58" r="8"/><circle cx="73" cy="58" r="8"/><path d="M56 58h9"/></g>';
      let aksesoris = "";
      if (kelasId === "ksatria") aksesoris = '<g transform="rotate(24 100 92)"><rect x="96" y="58" width="7" height="34" rx="3" fill="#C7CEDA"/><rect x="90" y="90" width="19" height="6" rx="3" fill="#B45309"/><rect x="96.5" y="96" width="6" height="14" rx="3" fill="#92400E"/></g>';
      if (kelasId === "penyihir") aksesoris = '<rect x="97" y="66" width="5" height="40" rx="2.5" transform="rotate(18 100 86)" fill="#92400E"/><path d="M104 44l2.4 5.4 5.4 2.4-5.4 2.4L104 59.6l-2.4-5.4-5.4-2.4 5.4-2.4Z" fill="#FACC15"/>';
      if (kelasId === "penjaga") aksesoris = '<rect x="14" y="62" width="5" height="48" rx="2.5" transform="rotate(-14 16 86)" fill="#92400E"/><path d="M10 34c10-2 18 2 20 12-8 4-16 0-20-12Z" fill="#16A34A"/><path d="M12 44C16 38 22 34 28 32" stroke="#15803D" stroke-width="2" fill="none"/>';
      return '<svg width="' + size + '" height="' + size + '" viewBox="0 0 120 120" role="img" aria-label="Avatar karakter">'
        + rambut
        + '<path d="M18 120c2-22 18-34 42-34s40 12 42 34Z" fill="' + warna + '"/>'
        + '<rect x="50" y="76" width="20" height="16" rx="6" fill="' + b.kulit + '"/>'
        + '<circle cx="60" cy="56" r="27" fill="' + b.kulit + '"/>'
        + atas
        + '<circle cx="49" cy="57" r="3" fill="#2B2B2B"/><circle cx="71" cy="57" r="3" fill="#2B2B2B"/>'
        + '<path d="M52 69c3 3 13 3 16 0" stroke="#2B2B2B" stroke-width="2.6" fill="none" stroke-linecap="round"/>'
        + '<circle cx="40" cy="66" r="4" fill="#F9A8A8" opacity=".65"/><circle cx="80" cy="66" r="4" fill="#F9A8A8" opacity=".65"/>'
        + ekstra + aksesoris + "</svg>";
    }
    function ilustrasiAuth() {
      return '<svg viewBox="0 0 320 260" width="100%" role="img" aria-label="Ilustrasi mahasiswa dan karakter RPG belajar struktur data">'
        + '<circle cx="160" cy="118" r="98" fill="#FFE8D6"/>'
        + '<rect x="36" y="196" width="248" height="10" rx="5" fill="#FBD9B8"/>'
        + '<g><rect x="52" y="70" width="52" height="40" rx="8" fill="#38BDF8"/><rect x="62" y="80" width="32" height="6" rx="3" fill="#E0F2FE"/><rect x="62" y="92" width="22" height="6" rx="3" fill="#E0F2FE"/></g>'
        + '<g><rect x="216" y="52" width="52" height="40" rx="8" fill="#FACC15"/><path d="M228 82l10-14 8 8 8-10 8 16z" fill="#A16207"/></g>'
        + '<g stroke="#0E7C7B" stroke-width="4" fill="#14B8A6"><circle cx="86" cy="150" r="9"/><circle cx="128" cy="128" r="9"/><circle cx="128" cy="172" r="9"/></g><path d="M94 145l25-13M94 155l25 13" stroke="#0E7C7B" stroke-width="4"/>'
        + '<g transform="translate(150 58)">' + avatarSVG(1, "#F97316", "ksatria", 128) + "</g>"
        + '<g><path d="M238 150l3.5 7.7 7.7 3.5-7.7 3.5-3.5 7.7-3.5-7.7-7.7-3.5 7.7-3.5z" fill="#F97316"/></g>'
        + '<g><circle cx="60" cy="34" r="6" fill="#EC4899"/><circle cx="282" cy="120" r="5" fill="#2563EB"/></g>'
        + "</svg>";
    }

    /* ================= DATA TOPIK ================= */
    const TOPIK = [
      { id: "array", nama: "Array", desc: "Kumpulan elemen sejenis yang tersimpan berurutan dan diakses lewat indeks.", warna: "#F97316", latar: "#FFEDD5", ikon: "topik" },
      { id: "string", nama: "String", desc: "Rangkaian karakter: cara teks disimpan, diukur, dan digabungkan.", warna: "#EC4899", latar: "#FCE7F3", ikon: "buku" },
      { id: "matriks", nama: "Matriks", desc: "Data dua dimensi dalam baris dan kolom, seperti tabel angka.", warna: "#2563EB", latar: "#DBEAFE", ikon: "topik" },
      { id: "pointer", nama: "Pointer dan Node", desc: "Alamat memori dan simpul data — fondasi struktur berantai.", warna: "#A855F7", latar: "#F3E8FF", ikon: "target" },
      { id: "linkedlist", nama: "Linked List", desc: "Node-node yang saling terhubung lewat pointer, tanpa harus berurutan di memori.", warna: "#0E7C7B", latar: "#E6F6F5", ikon: "ulang" },
      { id: "stackqueue", nama: "Stack dan Queue", desc: "Tumpukan LIFO dan antrean FIFO untuk mengatur urutan data.", warna: "#CA8A04", latar: "#FEF9C3", ikon: "buku" },
      { id: "tree", nama: "Tree", desc: "Struktur bercabang dari akar sampai daun untuk data berjenjang.", warna: "#16A34A", latar: "#DCFCE7", ikon: "daun" },
      { id: "graph", nama: "Graph", desc: "Simpul dan sisi yang memodelkan hubungan, seperti peta dan jaringan.", warna: "#0284C7", latar: "#E0F2FE", ikon: "kemajuan" }
    ];
    function topikById(id) { return TOPIK.find(function (t) { return t.id === id; }); }

    /* Bank soal: [tingkat(1 mudah,2 sedang,3 susah), soal, [pilihan], indeks benar, penjelasan, petunjuk] */
    const topicCounts = {}; const questionCache = {};
    const NAMA_TINGKAT = { 1: "Mudah", 2: "Sedang", 3: "Susah" };
    
    function qid(topikId, idx) { return topikId + ":" + idx; }
    function soalDariQid(id) { return questionCache[id]; }
    /* ================= KEADAAN APLIKASI (sesi berjalan) ================= */

    const S = {
      akun: null,
      karakter: null, // {avatar, kelas, nama, warna}
      totalXP: 0,
      mastered: {},   // qid -> true
      due: {},        // qid -> true (soal untuk diulang)
      dijawab: 0, benarTotal: 0,
      sesiLatihan: 0, sesiUjian: 0,
      topikDicoba: {},
      badges: {},
      bankWaktu: 0,   // detik ekstra untuk ujian, dari skill Waktu Ekstra
      lastTopic: null,
      lastStudyDate: null,
      studyStreak: 0,
      pernahLatihan: false
    };
    /* ================= KOMUNIKASI BACKEND ================= */
    let csrf = null;
    async function api(path, data) {
      if (data !== undefined && !csrf) await api('/auth/csrf');
      const response = await fetch(path, {credentials:'same-origin', cache:'no-store', method:data === undefined ? 'GET' : 'POST', headers:{'Accept':'application/json', ...(data === undefined ? {} : {'Content-Type':'application/json','X-CSRF-TOKEN':csrf})}, ...(data === undefined ? {} : {body:JSON.stringify(data)})});
      const result = await response.json().catch(() => ({}));
      if (result.csrf_token) csrf = result.csrf_token;
      if (!response.ok) {
        if (response.status === 419) csrf = null;
        const err = new Error(response.status === 419 ? 'Sesi berubah. Silakan coba lagi.' : response.status === 429 ? 'Terlalu banyak percobaan. Tunggu sebentar.' : response.status >= 500 ? 'Sistem sedang sibuk. Silakan coba lagi.' : result.message || 'Permintaan gagal.');
        err.status = response.status; err.errors = result.errors || {}; throw err;
      }
      return result;
    }
    function resetProgres() {
      S.karakter = null; S.totalXP = 0; S.mastered = {}; S.due = {};
      S.dijawab = 0; S.benarTotal = 0; S.sesiLatihan = 0; S.sesiUjian = 0;
      S.topikDicoba = {}; S.badges = {}; S.bankWaktu = 0; S.lastTopic = null; S.pernahLatihan = false; S.lastStudyDate = null; S.studyStreak = 0;
    }
    function persistProgress() {} // Data akun disimpan oleh backend.
    async function restoreUser(user) {
      resetProgres(); S.akun={id:user.id,nama:user.name,email:user.email};
      await syncProgress();
      if(S.karakter){masukBeranda(); await resumeActive();}else bukaBuatKarakter(false);
    }
    function streakAktif(){return S.studyStreak;}
    const BADGES = [
      { id: "langkah-pertama", nama: "Langkah Pertama", ikon: "bintang", warna: "#F97316", latar: "#FFEDD5", syarat: "Selesaikan sesi latihan pertamamu" },
      { id: "penjelajah", nama: "Penjelajah Topik", ikon: "topik", warna: "#2563EB", latar: "#DBEAFE", syarat: "Coba latihan di 4 topik berbeda" },
      { id: "sempurna", nama: "Tanpa Cela", ikon: "target", warna: "#0E7C7B", latar: "#E6F6F5", syarat: "Selesaikan satu sesi latihan tanpa jawaban salah" },
      { id: "topik-tuntas", nama: "Topik Pertama Tuntas", ikon: "trofi", warna: "#CA8A04", latar: "#FEF9C3", syarat: "Kuasai semua soal di satu topik" },
      { id: "lulus-ujian", nama: "Lulus Ujian", ikon: "ujian", warna: "#A855F7", latar: "#F3E8FF", syarat: "Dapatkan nilai ujian minimal 70" },
      { id: "pengulangan-bersih", nama: "Bersih-Bersih", ikon: "ulang", warna: "#0284C7", latar: "#E0F2FE", syarat: "Selesaikan sesi pengulangan sampai tidak ada soal tersisa" },
      { id: "level-3", nama: "Naik Kelas", ikon: "api", warna: "#EA580C", latar: "#FFEDD5", syarat: "Capai level 3" },
      { id: "streak-7", nama: "7 Hari Beruntun", ikon: "api", warna: "#EF4444", latar: "#FEF2F2", syarat: "Belajar 7 hari berturut-turut" }
    ];
    function levelInfo(xp) {
      let lvl = 1, sisa = xp, perlu = 100;
      while (sisa >= perlu) { sisa -= perlu; lvl++; perlu += 50; }
      return { lvl: lvl, sisa: sisa, perlu: perlu };
    }
    function topikProgress(tid) {
      const total = topicCounts[tid] || 6;
      const m = Object.keys(S.mastered).filter(id=>id.split(":")[0]===tid).length;
    return { mastered: m, total: total, pct: Math.round(m / total * 100) };
    }
    function jumlahDue() { return Object.keys(S.due).length; }
    function duePerTopik(tid) { return Object.keys(S.due).filter(function (id) { return id.split(":")[0] === tid; }).length; }

    /* ================= UTILITAS UI ================= */
    const $ = function (id) { return document.getElementById(id); };
    function esc(s) { return String(s).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;"); }
    let toastTimer = null;
    function toast(teks) {
      const t = $("toast"); t.textContent = teks; t.classList.add("show");
      clearTimeout(toastTimer);
      toastTimer = setTimeout(function () { t.classList.remove("show"); }, 2600);
    }
    let dlgCb = null;
    function dialog(judul, teks, labelYa, cb) {
      $("dlg-judul").textContent = judul; $("dlg-teks").textContent = teks; $("dlg-ya").textContent = labelYa;
      $("overlay").classList.remove("hidden"); dlgCb = cb;
    }
    $("dlg-batal").addEventListener("click", function () { $("overlay").classList.add("hidden"); dlgCb = null; });
    $("dlg-ya").addEventListener("click", function () { $("overlay").classList.add("hidden"); const cb = dlgCb; dlgCb = null; if (cb) cb(); });
    function setLoading(btn, teksAsli, loading) {
      if (loading) { btn.disabled = true; btn.innerHTML = '<span class="spinner"></span> Memproses…'; }
      else { btn.disabled = false; btn.textContent = teksAsli; }
    }

    /* ================= NAVIGASI ================= */
    const NAV = [
      { id: "beranda", nama: "Beranda", ikon: "beranda" },
      { id: "topik", nama: "Topik", ikon: "topik" },
      { id: "ujian", nama: "Ujian", ikon: "ujian" },
      { id: "kemajuan", nama: "Kemajuan", ikon: "kemajuan" },
      { id: "profil", nama: "Profil", ikon: "profil" }
    ];
    let viewAktif = "beranda";
    function renderNav() {
      const html = NAV.map(function (n) {
        const aktif = (viewAktif === n.id) || (n.id === "profil" && viewAktif === "kemajuan") || (n.id === "kemajuan" && viewAktif === "profil");
        return '<button class="nav-item' + (aktif ? " active" : "") + '" data-nav="' + n.id + '">' + ic(n.ikon, 21) + "<span>" + n.nama + "</span></button>";
      }).join("");
      $("topnav-items").innerHTML = html;
      $("bottomnav").innerHTML = html;
      document.querySelectorAll("[data-nav]").forEach(function (b) {
        b.addEventListener("click", function () { pergi(b.getAttribute("data-nav")); });
      });
    }
    function tampilScreen(id) {
      ["screen-daftar", "screen-masuk", "screen-karakter", "shell"].forEach(function (s) { $(s).classList.toggle("hidden", s !== id); });
      window.scrollTo(0, 0);
    }
    function tampilView(v) {
      viewAktif = v;
      ["beranda", "topik", "latihan", "ujian", "hasil", "kemajuan"].forEach(function (x) {
        $("view-" + x).classList.toggle("hidden", x !== v);
      });
      renderNav();
      window.scrollTo(0, 0);
    }
    function pergi(tujuan) {
      if(busy) return;
      if (sedangLatihan()) { konfirmasiKeluar(function () { bukaTujuan(tujuan); }); return; }
      if (sedangUjian()) { konfirmasiKeluarUjian(function () { bukaTujuan(tujuan); }); return; }
      bukaTujuan(tujuan);
    }
    function bukaTujuan(tujuan) {
      if (tujuan === "beranda") { tampilView("beranda"); renderBeranda(); }
      else if (tujuan === "topik") { tampilView("topik"); renderTopik(); }
      else if (tujuan === "ujian") { tampilView("ujian"); resetLayarUjian(); }
      else { tampilView("kemajuan"); renderKemajuan(); }
    }

    /* ================= LAYAR MASUK & DAFTAR ================= */
    $("illus-daftar").innerHTML = ilustrasiAuth();
    $("illus-masuk").innerHTML = ilustrasiAuth();
    function tampilFieldError(inputId, errId, pesan) {
      const inp = $(inputId), err = $(errId);
      if (pesan) { inp.classList.add("err"); err.innerHTML = ic("silang", 14, "#EF4444") + "<span>" + esc(pesan) + "</span>"; err.classList.remove("hidden"); }
      else { inp.classList.remove("err"); err.classList.add("hidden"); }
    }
    $("form-daftar").addEventListener("submit", async function(e) {
      e.preventDefault(); const btn = $("btn-daftar"); if(btn.disabled) return;
      const fields = {name:'d-nama',email:'d-email',password:'d-sandi'};
      Object.values(fields).forEach(id => tampilFieldError(id,'err-'+id,null));
      setLoading(btn,'Daftar',true);
      try {
        const result = await api('/auth/register',{name:$("d-nama").value.trim(),email:$("d-email").value.trim().toLowerCase(),password:$("d-sandi").value});
        $("d-sandi").value = ''; await restoreUser(result.user,true);
      } catch(err) {
        Object.entries(fields).forEach(([key,id]) => { if(err.errors?.[key]) tampilFieldError(id,'err-'+id,err.errors[key][0]); });
        toast(err.message);
      } finally { setLoading(btn,'Daftar',false); }
    });
    $("ke-masuk").addEventListener("click", () => tampilScreen("screen-masuk"));
    $("ke-daftar").addEventListener("click", () => tampilScreen("screen-daftar"));
    $("lupa-sandi").addEventListener("click", e => {e.preventDefault(); accountForm('forgot');});
    $("form-masuk").addEventListener("submit", async function(e) {
      e.preventDefault(); const btn = $("btn-masuk"), errBox = $("masuk-error"); if(btn.disabled) return;
      setLoading(btn,'Masuk',true);
      try {
        const result = await api('/auth/login',{email:$("m-email").value.trim().toLowerCase(),password:$("m-sandi").value});
        $("m-sandi").value = ''; errBox.classList.add('hidden'); $("masuk-notice").classList.add('hidden'); await restoreUser(result.user);
      } catch(err) { errBox.textContent = err.message; errBox.classList.remove('hidden'); }
      finally { setLoading(btn,'Masuk',false); }
    });
    function masukBeranda() {
      tampilScreen("shell");
      tampilView("beranda");
      $("beranda-skeleton").classList.remove("hidden");
      $("beranda-isi").classList.add("hidden");
      setTimeout(function () {
        $("beranda-skeleton").classList.add("hidden");
        $("beranda-isi").classList.remove("hidden");
        renderBeranda();
      }, 450);
    }

    /* ================= BUAT / UBAH KARAKTER ================= */
    const karState = { avatar: 0, kelas: null, warna: WARNA_PAKAIAN[0].hex, modeEdit: false };
    function bukaBuatKarakter(modeEdit) {
      karState.modeEdit = modeEdit;
      if (S.karakter) { karState.avatar = S.karakter.avatar; karState.kelas = S.karakter.kelas; karState.warna = S.karakter.warna; $("k-nama").value = S.karakter.nama; }
      else { karState.avatar = 0; karState.kelas = null; karState.warna = WARNA_PAKAIAN[0].hex; $("k-nama").value = ""; }
      $("karakter-judul").textContent = modeEdit ? "Ubah karakter" : "Buat karaktermu";
      $("karakter-sub").textContent = modeEdit
        ? "Ganti avatar, kelas, nama, atau warna pakaian karaktermu. Perubahan langsung terlihat di pratinjau."
        : "Karakter dibuat sekali saja di awal. Nanti dia yang naik level setiap kamu belajar. Nama dan gaya masih bisa diubah lagi di Profil.";
      $("btn-simpan-karakter").textContent = modeEdit ? "Simpan perubahan" : "Simpan dan mulai";
      $("btn-lewati-karakter").classList.toggle("hidden", modeEdit);
      tampilScreen("screen-karakter");
      renderPilihanKarakter();
    }
    function renderPilihanKarakter() {
      $("avatar-grid").innerHTML = AVATAR_BASE.map(function (b, i) {
        return '<button type="button" class="pick-card' + (karState.avatar === i ? " sel" : "") + '" data-avatar="' + i + '" aria-label="Pilihan avatar ' + (i + 1) + '">' + avatarSVG(i, karState.warna, karState.kelas, 74) + "</button>";
      }).join("");
      $("kelas-grid").innerHTML = KELAS.map(function (k) {
        return '<button type="button" class="class-card' + (karState.kelas === k.id ? " sel" : "") + '" data-kelas="' + k.id + '">'
          + '<span class="class-ic" style="background:' + k.latar + '; color:' + k.warna + ';">' + ic(k.ikon, 26) + "</span>"
          + "<h3>" + k.nama + "</h3><p>" + k.desc + "</p></button>";
      }).join("");
      $("warna-chips").innerHTML = WARNA_PAKAIAN.map(function (w) {
        return '<button type="button" class="chip' + (karState.warna === w.hex ? " sel" : "") + '" data-warna="' + w.hex + '"><span class="dot" style="background:' + w.hex + '"></span>' + w.nama + "</button>";
      }).join("");
      document.querySelectorAll("[data-avatar]").forEach(function (b) { b.addEventListener("click", function () { karState.avatar = parseInt(b.getAttribute("data-avatar"), 10); renderPilihanKarakter(); }); });
      document.querySelectorAll("[data-kelas]").forEach(function (b) { b.addEventListener("click", function () { karState.kelas = b.getAttribute("data-kelas"); renderPilihanKarakter(); }); });
      document.querySelectorAll("[data-warna]").forEach(function (b) { b.addEventListener("click", function () { karState.warna = b.getAttribute("data-warna"); renderPilihanKarakter(); }); });
      updatePreview();
    }
    function updatePreview() {
      $("preview-avatar").innerHTML = avatarSVG(karState.avatar, karState.warna, karState.kelas, 150);
      const nama = $("k-nama").value.trim();
      $("preview-nama").textContent = nama || "Karakter Kamu";
      const k = KELAS.find(function (x) { return x.id === karState.kelas; });
      const li = levelInfo(S.totalXP);
      $("preview-kelas").textContent = k ? (k.nama + " • Level " + li.lvl) : "Pilih kelas dulu yuk";
      $("k-counter").textContent = $("k-nama").value.length;
    }
    $("k-nama").addEventListener("input", updatePreview);
    function simpanKarakter(karakter) { return action(async()=>{
      const d=await api("/learning/character",karakter); S.karakter=d.character;
      if (karState.modeEdit) { tampilScreen("shell"); tampilView("kemajuan"); renderKemajuan(); toast("Karakter berhasil diubah."); }
      else { toast("Karakter " + karakter.nama + " siap bertualang!"); masukBeranda(); }
    }); }
    $("btn-simpan-karakter").addEventListener("click", function () {
      const nama = $("k-nama").value.trim();
      if (!nama) { tampilFieldError("k-nama", "err-k-nama", "Nama karakter belum diisi."); $("k-nama").focus(); return; }
      tampilFieldError("k-nama", "err-k-nama", null);
      if (!karState.kelas) { toast("Pilih kelas karakter dulu ya."); return; }
      simpanKarakter({ avatar: karState.avatar, kelas: karState.kelas, nama: nama, warna: karState.warna });
    });
    $("btn-lewati-karakter").addEventListener("click", function () {
      const namaAkun = S.akun ? S.akun.nama.split(" ")[0] : "Petualang";
      simpanKarakter({ avatar: 0, kelas: "ksatria", nama: Array.from(namaAkun).slice(0,16).join(""), warna: WARNA_PAKAIAN[0].hex });
    });

    /* ================= BERANDA ================= */
    function namaKelas(id) { const k = KELAS.find(function (x) { return x.id === id; }); return k ? k.nama : ""; }
    function renderBeranda() {
      if (!S.karakter) return;
      const jam = new Date().getHours();
      const sapa = jam < 11 ? "Selamat pagi" : jam < 15 ? "Selamat siang" : jam < 19 ? "Selamat sore" : "Selamat malam";
      $("salam").textContent = sapa + ", " + esc(S.akun.nama.split(" ")[0]) + "!";
      const tgl = new Date().toLocaleDateString("id-ID", { weekday: "long", day: "numeric", month: "long", year: "numeric" });
      $("salam-tanggal").textContent = tgl;
      $("streak-chip").innerHTML = ic("api", 16, "#EA580C") + "<span>" + streakAktif() + " hari beruntun</span>";
      const li = levelInfo(S.totalXP);
      $("kartu-karakter").innerHTML =
        '<div class="avatar-box">' + avatarSVG(S.karakter.avatar, S.karakter.warna, S.karakter.kelas, 80) + "</div>"
        + '<div class="char-meta"><div class="char-name">' + esc(S.karakter.nama) + ' <span class="lvl-badge">Level ' + li.lvl + '</span></div>'
        + '<div class="char-class">' + namaKelas(S.karakter.kelas) + '</div>'
        + '<div class="xpbar"><div class="bar-track"><div class="bar-fill xp" style="width:' + Math.round(li.sisa / li.perlu * 100) + '%"></div></div>'
        + '<div class="bar-label"><span>' + li.sisa + " / " + li.perlu + ' XP</span><span>menuju Level ' + (li.lvl + 1) + "</span></div></div></div>";
      const due = jumlahDue();
      const kartuPengulangan = $("kartu-pengulangan");
      if (due > 0) {
        kartuPengulangan.classList.remove("hidden");
        $("pengulangan-ic").innerHTML = ic("ulang", 26, "#2563EB");
        $("pengulangan-judul").textContent = "Ada " + due + " soal untuk diulang";
        $("pengulangan-teks").textContent = "Soal yang pernah salah muncul lagi di sini. Jawab dengan benar supaya materinya benar-benar nempel.";
      } else kartuPengulangan.classList.add("hidden");
      const kartuLanjut = $("kartu-lanjut"), kartuMulai = $("kartu-mulai");
      if (!S.pernahLatihan) {
        kartuLanjut.classList.add("hidden"); kartuMulai.classList.remove("hidden");
        $("btn-mulai-array").classList.toggle("hidden", due > 0);
      } else {
        kartuMulai.classList.add("hidden"); kartuLanjut.classList.remove("hidden");
        const t = topikById(S.lastTopic), p = topikProgress(S.lastTopic);
        $("lanjut-nama").textContent = t.nama;
        $("lanjut-teks").textContent = "Kemajuan topik ini " + p.pct + "% (" + p.mastered + " dari " + p.total + " soal dikuasai).";
        $("btn-lanjutkan").textContent = p.pct >= 100 ? "Ulangi" : "Lanjutkan";
      }
    }
    $("kartu-karakter").addEventListener("click", function () { pergi("kemajuan"); });
    $("kartu-karakter").addEventListener("keydown", function (e) { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); pergi("kemajuan"); } });
    $("btn-ulangi-sekarang").addEventListener("click", function () { mulaiPengulangan(null); });
    $("btn-lanjutkan").addEventListener("click", function () { mulaiLatihan(S.lastTopic); });
    $("btn-mulai-array").addEventListener("click", function () { mulaiLatihan("array"); });
    $("sc-topik").addEventListener("click", function () { pergi("topik"); });
    $("sc-ujian").addEventListener("click", function () { pergi("ujian"); });
    $("sc-kemajuan").addEventListener("click", function () { pergi("kemajuan"); });
    $("sc-profil").addEventListener("click", function () { pergi("profil"); });
    document.querySelectorAll("[data-ic]").forEach(function (el) { el.innerHTML = ic(el.getAttribute("data-ic"), 24); });

    /* ================= PILIH TOPIK ================= */
    function renderTopik() {
      const tuntas = TOPIK.filter(function (t) { return topikProgress(t.id).pct >= 100; }).length;
      $("topik-ringkasan").textContent = tuntas + " dari 8 topik tuntas. Soal yang pernah salah ditandai untuk diulang.";
      $("topic-grid").innerHTML = TOPIK.map(function (t) {
        const p = topikProgress(t.id), due = duePerTopik(t.id);
        const status = p.pct >= 100
          ? '<span class="badge-tuntas">' + ic("centang", 13, "#713F12") + " Tuntas</span>"
          : (due > 0 ? '<span class="due-marker">' + ic("ulang", 13, "#2563EB") + " Ada soal diulang (" + due + ")</span>" : "");
        const label = p.pct >= 100 ? "Ulangi" : (p.mastered > 0 ? "Lanjutkan" : "Mulai");
        return '<div class="card topic-card">'
          + '<div class="topic-top"><span class="topic-ic" style="background:' + t.latar + '; color:' + t.warna + ';">' + ic(t.ikon, 27) + "</span>" + status + "</div>"
          + "<h3>" + t.nama + "</h3>"
          + '<p class="desc">' + t.desc + "</p>"
          + '<div><div class="bar-track"><div class="bar-fill topic" style="width:' + p.pct + '%"></div></div>'
          + '<div class="bar-label"><span>Kemajuan</span><span>' + p.pct + "%</span></div></div>"
          + '<button class="btn btn-topic" data-latihan="' + t.id + '">' + label + "</button></div>";
      }).join("");
      document.querySelectorAll("[data-latihan]").forEach(function (b) {
        b.addEventListener("click", function () { mulaiLatihan(b.getAttribute("data-latihan")); });
      });
    }

    /* ================= LATIHAN ADAPTIF ================= */
    let P = null; // sesi latihan/pengulangan berjalan
    function sedangLatihan() { return !!P && !P.selesai; }
    let busy = false;
    async function action(fn) { if(busy) return; busy=true; try { await fn(); } catch(e) { toast(e.message); } finally {busy=false;} }
    async function syncProgress(){
      const [p,t]=await Promise.all([api('/learning/progress'),api('/learning/topics')]);
      t.topics.forEach(x=>topicCounts[x.id]=x.jumlah_soal);
      S.mastered=Object.fromEntries(p.mastered.map(id=>[id,true])); S.due=Object.fromEntries(p.due.map(id=>[id,true]));
      S.karakter=p.character; S.studyStreak=p.streak; S.lastStudyDate=p.last_study_date; S.badges=Object.fromEntries(p.badges.map(id=>[id,true])); S.dijawab=p.attempts; S.benarTotal=p.correct; S.totalXP=p.xp; S.sesiLatihan=p.practice; S.sesiUjian=p.exam; S.pernahLatihan=p.practice>0; S.topikDicoba=Object.fromEntries(p.topics.map(id=>[id,true])); S.bankWaktu=p.bank; S.lastTopic=p.last_topic || p.topics[0] || null; persistProgress();
    }
    function safeQuestion(s){return esc(s).replace(/&lt;code&gt;/g,"<code>").replace(/&lt;\/code&gt;/g,"</code>").replace(/&amp;(lt|gt|amp|quot|#39);/g,"&$1;");}
    function cacheQuestion(q){questionCache[q.qid]=q;}
    function mulaiLatihan(topikId){return startLearning('latihan',topikId);}
    function mulaiPengulangan(topikId){return startLearning('pengulangan',topikId);}
    function startLearning(mode,topic){return action(async()=>{const d=await api(mode==='latihan'?'/learning/start':'/learning/review/start',topic?{topic}:{}); await loadPractice(d);});}
    async function loadPractice(d){
      const st=await api('/learning/status'); cacheQuestion(d.question);
      P={id:d.session_id,mode:st.mode==='review'?'pengulangan':'latihan',topikId:st.topic,idx:d.number-1,targetJumlah:d.total,question:d.question,skill:{petunjuk:st.hints,waktu:st.times,nyawa:d.lives},selesai:false,excluded:d.excluded_index,wrongSeen:P?.id===d.session_id?P.wrongSeen:(d.number>1||d.retried),hint:st.hint};
      tampilView('latihan'); renderSoalLatihan(); if(d.answered) showFeedback(d.feedback,d.can_retry); 
    }
    async function resumeActive(){
      try {const d=await api('/learning/exam/current'); if(d.finished) await finishExamUI(d); else loadExam(d); return;} catch(e){if(e.status!==404) throw e;}
      try {await loadPractice(await api('/learning/current'));} catch(e){if(e.status!==404) throw e;}
    }
    function shuffle(a) {
      const r = a.slice();
      for (let i = r.length - 1; i > 0; i--) { const j = Math.floor(Math.random() * (i + 1)); const tmp = r[i]; r[i] = r[j]; r[j] = tmp; }
      return r;
    }
    function soalSekarang(){return P.question;}
    function renderSoalLatihan() {

      const s = soalSekarang();
      P.kunci = false; P.pilihanUser = null; P.nyawaDitawar = false; P.nyawaDipakaiSoalIni = false;
      P.urutanPilihan = shuffle(s.pilihan.map(function (_, i) { return i; }));
      const t = topikById(s.topik);
      $("lat-topik").textContent = P.mode === "pengulangan" ? "Latihan Pengulangan" : "Latihan • " + t.nama;
      $("lat-posisi").textContent = "Soal " + (P.idx + 1) + " dari " + P.targetJumlah;
      $("lat-progress").style.width = Math.round(P.idx / P.targetJumlah * 100) + "%";
      $("lat-keluar").innerHTML = ic("tutup", 20);
      const isUlang = !!S.due[s.qid] && P.mode === "latihan";
      let html = "";
      if (isUlang || P.mode === "pengulangan") html += '<span class="repeat-badge">' + ic("ulang", 13, "#2563EB") + " Soal ulangan</span>";
      html += '<div class="card question-card">'
        + '<div class="row-between" style="margin-bottom:10px;"><span class="diff-badge diff-' + s.tingkat + '">' + NAMA_TINGKAT[s.tingkat] + '</span>'
        + '<span class="hearts" id="lat-nyawa-view" title="Sisa skill Nyawa"></span></div>'
        + '<p class="question-text">' + safeQuestion(s.soal) + "</p>"
        + '<div class="options" id="lat-opsi">'
        + P.urutanPilihan.map(function (oi, pos) {
            return '<button class="opt" data-opt="' + oi + '"><span class="letter">' + "ABCD"[pos] + '</span><span>' + safeQuestion(s.pilihan[oi]) + '</span><span class="mark"></span></button>';
          }).join("")
        + "</div>"
        + '<div id="lat-hint"></div>'
        + '<div id="lat-feedback"></div>'
        + '<div class="skills-bar">'
        + '<button class="skill-btn" id="sk-petunjuk">' + ic("petunjuk", 20, "#CA8A04") + "Petunjuk<small>Sisa " + P.skill.petunjuk + "</small></button>"
        + '<button class="skill-btn" id="sk-waktu">' + ic("jam", 20, "#2563EB") + "Waktu Ekstra<small>Sisa " + P.skill.waktu + " • +1 mnt ujian</small></button>"
        + '<button class="skill-btn" id="sk-nyawa">' + ic("hati", 20, "#EF4444") + "Nyawa<small>Sisa " + P.skill.nyawa + "</small></button>"
        + "</div>"
        + '<div class="quiz-actions hidden" id="lat-actions"><button class="btn btn-primary" id="lat-next"></button></div>'
        + "</div>";
      $("lat-isi").innerHTML = html;
      renderNyawaView();
      document.querySelectorAll("#lat-opsi .opt").forEach(function (b) {
        b.addEventListener("click", function () { jawabLatihan(parseInt(b.getAttribute("data-opt"), 10)); });
      });
      $("sk-petunjuk").disabled = P.skill.petunjuk <= 0;
      $("sk-waktu").disabled = P.skill.waktu <= 0;
      $("sk-nyawa").disabled = true;
      $("sk-petunjuk").addEventListener("click", pakaiPetunjuk);
      $("sk-waktu").addEventListener("click", pakaiWaktuEkstra);
      if(P.excluded!==null) document.querySelectorAll('#lat-opsi .opt').forEach(b=>{if(Number(b.dataset.opt)===P.excluded){b.disabled=true;b.classList.add('dim');}});
      if(P.hint!==null){$('lat-hint').innerHTML='<div class="hint-box"><strong>Petunjuk:</strong> '+esc(P.hint)+'</div>'; $('sk-petunjuk').disabled=true;}
    }
    function renderNyawaView() {
      const el = $("lat-nyawa-view"); if (!el || !P) return;
      let h = "";
      for (let i = 0; i < 3; i++) h += ic("hati", 17, i < P.skill.nyawa ? "#EF4444" : "#E5E7EB");
      el.innerHTML = h;
    }
    function pakaiPetunjuk(){return useSkill('hint');}
    function pakaiWaktuEkstra(){return useSkill('time');}
    function useSkill(skill){return action(async()=>{const d=await api('/learning/skills',{session_id:P.id,qid:P.question.qid,skill}); P.skill.petunjuk=d.hints;P.skill.waktu=d.times;S.bankWaktu=d.bank;persistProgress(); $('sk-petunjuk').querySelector('small').textContent='Sisa '+d.hints; $('sk-waktu').querySelector('small').textContent='Sisa '+d.times+' • +1 mnt ujian'; $('sk-waktu').disabled=d.times===0;if(skill==='hint'){P.hint=d.hint;$('lat-hint').innerHTML='<div class="hint-box"><strong>Petunjuk:</strong> '+esc(d.hint)+'</div>';$('sk-petunjuk').disabled=true;}else toast('+1 menit tersimpan untuk ujian berikutnya.');});}
    function pakaiNyawa(){return action(async()=>{await loadPractice(await api('/learning/retry',{session_id:P.id}));});}
    function showFeedback(f,canRetry){P.kunci=true; if(!f.is_correct)P.wrongSeen=true;
      document.querySelectorAll('#lat-opsi .opt').forEach(b=>{const i=Number(b.dataset.opt);b.disabled=true;if(i===f.correct_index)b.classList.add('correct');else if(i===f.selected_index&&!f.is_correct)b.classList.add('wrong');else b.classList.add('dim');});
      $('lat-feedback').innerHTML='<div class="feedback '+(f.is_correct?'good':'bad')+'"><div class="fb-head">'+(f.is_correct?'Benar! +'+f.xp+' XP':'Belum tepat.')+'</div>'+esc(f.explanation||'Gunakan Nyawa atau lanjut untuk melihat pembahasan.')+'</div>'+(canRetry?'<button class="btn btn-secondary" id="btn-nyawa">Pakai 1 Nyawa untuk mencoba lagi</button>':'');
      if(canRetry){$('btn-nyawa').onclick=pakaiNyawa;$('sk-nyawa').disabled=false;$('sk-nyawa').onclick=pakaiNyawa;}
      $('sk-petunjuk').disabled=true;$('lat-next').textContent=P.idx+1===P.targetJumlah?'Selesai':'Soal berikutnya';$('lat-actions').classList.remove('hidden');$('lat-next').onclick=lanjutLatihan;
    }
    function jawabLatihan(i){if(P.kunci)return;return action(async()=>{const d=await api('/learning/answer',{session_id:P.id,qid:P.question.qid,selected_index:i});showFeedback({...d,selected_index:i},d.can_retry);});}
    function lanjutLatihan(){return action(async()=>{const d=await api('/learning/next',{session_id:P.id,qid:P.question.qid});if(!d.finished){await loadPractice(d);if(d.previous_feedback&&!d.previous_feedback.is_correct)toast('Pembahasan: '+d.previous_feedback.explanation);return;}const mode=P.mode,wrong=P.wrongSeen,topic=P.topikId;if(d.previous_feedback&&!d.previous_feedback.is_correct)toast("Pembahasan: "+d.previous_feedback.explanation);P=null;await syncProgress();if(topic)S.lastTopic=topic;const badgeBaru=d.gamification?.new_badges||[];persistProgress();tampilHasil({mode,judul:mode==='latihan'?'Selesai!':'Pengulangan selesai!',benar:d.result.correct,total:d.result.total,xp:d.result.xp,badgeBaru,salahIds:Object.keys(S.due)});});}
    function cancelActive(mode,cb){return action(async()=>{const d=await api('/learning/cancel',{mode,session_id:mode==='exam'?U.id:P.id});if(d.finished){await finishExamUI(d);return;}P=null;U=null;clearInterval(timerId);await syncProgress();cb();});}
    function konfirmasiKeluar(cb){dialog('Keluar dari latihan?','XP sesi ini hilang, tetapi riwayat percobaan tetap tercatat.','Ya, keluar',()=>cancelActive('learning',cb));}
    $('lat-keluar').addEventListener('click',()=>konfirmasiKeluar(()=>bukaTujuan('beranda')));
    
    /* ================= UJIAN BERWAKTU ================= */
    let U = null, timerId = null;
    function sedangUjian() { return !!U && !U.selesai; }
    function resetLayarUjian() {
      $("ujian-mulai").classList.remove("hidden");
      $("ujian-jalan").classList.add("hidden");
      const bankMenit = Math.round(S.bankWaktu / 60);
      $("ujian-info").innerHTML =
        '<div class="row-between"><span style="font-weight:600;">Jumlah soal</span><strong>10 soal dari semua topik</strong></div>'
        + '<div class="row-between"><span style="font-weight:600;">Durasi</span><strong>10 menit' + (bankMenit > 0 ? " + " + bankMenit + " menit bank waktu" : "") + "</strong></div>"
        + '<div class="row-between"><span style="font-weight:600;">Nilai lulus</span><strong>70</strong></div>'
        + '<div class="row-between"><span style="font-weight:600;">XP</span><strong>10 XP per jawaban benar</strong></div>';
    }
    $('btn-mulai-ujian').addEventListener('click',()=>action(async()=>loadExam(await api('/learning/exam/start',{}))));
    function loadExam(d){d.questions.forEach(cacheQuestion);U={id:d.session_id,daftar:d.questions.map(q=>q.qid),idx:0,jawaban:{},tandai:{},sisa:d.remaining_seconds,end:performance.now()+d.remaining_seconds*1000,selesai:false};d.questions.forEach(q=>{if(q.selected_index!==null)U.jawaban[q.qid]=q.selected_index;if(q.flagged)U.tandai[q.qid]=true;});S.bankWaktu=0;tampilView('ujian');$('ujian-mulai').classList.add('hidden');$('ujian-jalan').classList.remove('hidden');renderSoalUjian();updateTimer();clearInterval(timerId);timerId=setInterval(tickTimer,500);}
    function tickTimer(){if(!U){clearInterval(timerId);return;}U.sisa=Math.max(0,Math.ceil((U.end-performance.now())/1000));updateTimer();if(U.sisa===0&&!busy)kumpulkanUjian(true);}
    
    function updateTimer() {
      if (!U) return;
      const m = Math.floor(U.sisa / 60), d = U.sisa % 60;
      const el = $("uji-timer");
      el.innerHTML = ic("ujian", 17) + "<span>" + String(m).padStart(2, "0") + ":" + String(d).padStart(2, "0") + "</span>";
      el.classList.toggle("warn", U.sisa < 300 && U.sisa >= 60);
      el.classList.toggle("danger", U.sisa < 60);
      const note = $("uji-waktu-note");
      if (U.sisa < 60) { note.textContent = "Waktu hampir habis — kurang dari 1 menit lagi."; note.style.color = "#B91C1C"; note.classList.remove("hidden"); }
      else if (U.sisa < 300) { note.textContent = "Sisa waktu di bawah 5 menit. Periksa lagi soal yang belum dijawab."; note.style.color = "#9A3412"; note.classList.remove("hidden"); }
      else note.classList.add("hidden");
    }
    function renderSoalUjian() {
      const s = soalDariQid(U.daftar[U.idx]);
      $("uji-posisi").textContent = "Soal " + (U.idx + 1) + " dari " + U.daftar.length + " • Topik: " + topikById(s.topik).nama;
      $("uji-nav").innerHTML = U.daftar.map(function (id, i) {
        const cls = [];
        if (U.jawaban[id] !== undefined) cls.push("answered");
        if (U.tandai[id]) cls.push("flagged");
        if (i === U.idx) cls.push("current");
        return '<button class="' + cls.join(" ") + '" data-nav-soal="' + i + '" aria-label="Soal ' + (i + 1) + '">' + (i + 1) + '<span class="flagdot"></span></button>';
      }).join("");
      document.querySelectorAll("[data-nav-soal]").forEach(function (b) {
        b.addEventListener("click", function () { U.idx = parseInt(b.getAttribute("data-nav-soal"), 10); renderSoalUjian(); });
      });
      const pilihanTersimpan = U.jawaban[s.qid];
      $("uji-isi").innerHTML =
        '<div class="card question-card"><p class="question-text">' + safeQuestion(s.soal) + "</p>"
        + '<div class="options" id="uji-opsi">'
        + s.pilihan.map(function (p, i) {
            return '<button class="opt' + (pilihanTersimpan === i ? " selected" : "") + '" data-uopt="' + i + '"><span class="letter">' + "ABCD"[i] + '</span><span>' + safeQuestion(p) + "</span></button>";
          }).join("")
        + "</div>"
        + '<button class="flag-toggle' + (U.tandai[s.qid] ? " on" : "") + '" id="uji-flag">' + ic("bendera", 17, U.tandai[s.qid] ? "#CA8A04" : "#6B7280") + (U.tandai[s.qid] ? " Ditandai — akan dicek lagi" : " Tandai dulu") + "</button>"
        + "</div>";
      document.querySelectorAll("[data-uopt]").forEach(function (b) {
        b.addEventListener("click", function () {
          action(async()=>{const d=await api('/learning/exam/answer',{session_id:U.id,qid:s.qid,selected_index:Number(b.dataset.uopt)});if(d.finished){await finishExamUI(d);return;}U.jawaban[s.qid]=d.selected_index;U.end=performance.now()+d.remaining_seconds*1000;renderSoalUjian();});
        });
      });
      $("uji-flag").addEventListener("click", function () { action(async()=>{const d=await api("/learning/exam/flag",{session_id:U.id,qid:s.qid,flagged:!U.tandai[s.qid]});if(d.finished){await finishExamUI(d);return;}U.tandai[s.qid]=d.flagged;renderSoalUjian();}); });
      $("uji-sebelumnya").disabled = U.idx === 0;
      $("uji-berikutnya").disabled = U.idx === U.daftar.length - 1;
    }
    $("uji-sebelumnya").addEventListener("click", function () { if (U.idx > 0) { U.idx--; renderSoalUjian(); } });
    $("uji-berikutnya").addEventListener("click", function () { if (U.idx < U.daftar.length - 1) { U.idx++; renderSoalUjian(); } });
    $("uji-kumpulkan").addEventListener("click", function () {
      const belum = U.daftar.filter(function (id) { return U.jawaban[id] === undefined; }).length;
      dialog("Kumpulkan ujian?", belum > 0
        ? "Masih ada " + belum + " soal yang belum dijawab. Soal kosong dihitung salah. Yakin mau mengumpulkan sekarang?"
        : "Semua soal sudah dijawab. Kumpulkan sekarang dan lihat hasilnya?",
        "Kumpulkan", function () { kumpulkanUjian(false); });
    });
    function kumpulkanUjian(){return action(async()=>{if(U)await finishExamUI(await api('/learning/exam/submit',{session_id:U.id}));});}
    async function finishExamUI(d){clearInterval(timerId);U=null;const r=d.result;await syncProgress();const badgeBaru=d.gamification?.new_badges||[];persistProgress();tampilHasil({mode:'ujian',judul:'Hasil ujian',benar:r.correct,total:r.total,xp:r.xp,nilai:r.score,badgeBaru,salahIds:r.details.filter(x=>!x.is_correct).map(x=>x.qid),waktuHabis:d.expired});}
    function konfirmasiKeluarUjian(cb){dialog('Keluar dari ujian?','Ujian dibatalkan dan jawaban tidak dinilai.','Ya, keluar',()=>cancelActive('exam',cb));}
    $('uji-keluar').addEventListener('click',()=>konfirmasiKeluarUjian(()=>bukaTujuan('beranda')));
    
    /* ================= HASIL & BADGE ================= */
    function tampilHasil(h) {
      tampilView("hasil");
      const li = levelInfo(S.totalXP);
      const xpSebelum = S.totalXP - h.xp;
      const lvlSebelum = levelInfo(Math.max(0, xpSebelum)).lvl;
      const naikLevel = li.lvl > lvlSebelum;
      const persen = h.total ? Math.round(h.benar / h.total * 100) : 0;
      let pesan;
      if (h.mode === "ujian") pesan = h.nilai >= 70 ? "Kamu lulus ujian ini. Pertahankan!" : "Belum lulus kali ini — tidak apa-apa. Latih lagi topik yang masih salah di bawah, lalu coba lagi.";
      else if (persen >= 80) pesan = "Pemahamanmu kuat di sesi ini. Lanjut ke topik berikutnya?";
      else if (persen >= 50) pesan = "Sudah lumayan. Soal yang masih salah sudah ditandai untuk diulang nanti.";
      else pesan = "Tidak apa-apa, ini bagian dari proses belajar. Baca lagi penjelasannya lewat latihan pengulangan, pelan-pelan pasti bisa.";
      let html = '<div class="card result-hero"><h1>' + esc(h.judul) + "</h1>";
      if (h.waktuHabis) html += '<p style="color:#B91C1C; font-weight:600; margin-top:6px;">Waktu habis — jawabanmu terkumpul otomatis.</p>';
      if (h.mode === "ujian") html += '<div class="score-big">' + h.nilai + '</div><p class="score-sub">Nilai ujian • ' + h.benar + " dari " + h.total + " soal benar</p>";
      else html += '<div class="score-big">' + h.benar + " / " + h.total + '</div><p class="score-sub">Soal dijawab benar</p>';
      html += '<p style="color:var(--gray); margin-top:10px;">' + pesan + "</p></div>";
      html += '<div class="card" style="margin-top:16px;"><div class="row-between"><h3 style="font-size:16.5px;">XP didapat</h3><span class="xp-pop">+' + h.xp + ' XP</span></div>'
        + '<div class="xpbar"><div class="bar-track"><div class="bar-fill xp" style="width:' + Math.round(li.sisa / li.perlu * 100) + '%"></div></div>'
        + '<div class="bar-label"><span>Level ' + li.lvl + " • " + li.sisa + " / " + li.perlu + ' XP</span><span>' + (naikLevel ? "Baru naik level!" : "Kurang " + (li.perlu - li.sisa) + " XP lagi ke Level " + (li.lvl + 1)) + "</span></div></div></div>";
      if (naikLevel) {
        html += '<div class="levelup-block" style="margin-top:16px;"><div class="big-badge">' + ic("bintang", 42, "#713F12") + "</div>"
          + '<h2 style="font-size:21px;">Naik ke Level ' + li.lvl + "!</h2>"
          + '<div style="display:flex; justify-content:center; margin-top:6px;">' + avatarSVG(S.karakter.avatar, S.karakter.warna, S.karakter.kelas, 110) + "</div>"
          + '<p style="color:#854D0E; font-weight:600;">' + esc(S.karakter.nama) + " makin kuat. Teruskan!</p></div>";
      }
      h.badgeBaru.forEach(function (bid) {
        const b = BADGES.find(function (x) { return x.id === bid; });
        if (!b) return;
        html += '<div class="card" style="margin-top:16px; border:2px solid var(--yellow);"><div class="row-between"><div style="display:flex; gap:13px; align-items:center;"><span class="class-ic" style="background:' + b.latar + '; color:' + b.warna + '; width:52px; height:52px; border-radius:50%;">' + ic(b.ikon, 26) + '</span><div><p style="font-size:12.5px; font-weight:800; color:#854D0E;">BADGE BARU</p><h3 style="font-size:16.5px;">' + b.nama + '</h3><p style="color:var(--gray); font-size:13.5px;">' + b.syarat + "</p></div></div></div></div>";
      });
      if (h.salahIds.length) {
        const perTopik = {};
        h.salahIds.forEach(function (id) { const t = id.split(":")[0]; perTopik[t] = (perTopik[t] || 0) + 1; });
        html += '<div class="card" style="margin-top:16px;"><h3 style="font-size:16.5px; margin-bottom:4px;">Masih perlu dilatih</h3><p style="color:var(--gray); font-size:14px;">Soal-soal ini sudah masuk daftar pengulanganmu.</p>'
          + Object.keys(perTopik).map(function (tid) {
              const t = topikById(tid);
              return '<div class="wrong-item"><div><div class="t">' + t.nama + '</div><div class="s">' + perTopik[tid] + ' soal masih salah</div></div><button class="btn btn-secondary btn-small" data-latih-lagi="' + tid + '">Latihan lagi</button></div>';
            }).join("") + "</div>";
      }
      html += '<div style="margin-top:18px; display:grid; gap:10px;"><button class="btn btn-primary" id="hasil-beranda">Kembali ke beranda</button>'
        + '<button class="btn btn-secondary" id="hasil-topik" style="width:100%;">Pilih topik lain</button></div>';
      $("hasil-isi").innerHTML = html;
      $("hasil-beranda").addEventListener("click", function () { bukaTujuan("beranda"); });
      $("hasil-topik").addEventListener("click", function () { bukaTujuan("topik"); });
      document.querySelectorAll("[data-latih-lagi]").forEach(function (b) {
        b.addEventListener("click", function () { mulaiLatihan(b.getAttribute("data-latih-lagi")); });
      });
    }

    /* ================= KEMAJUAN & PROFIL ================= */
    function renderKemajuan() {
      const li = levelInfo(S.totalXP);
      const akurasi = S.dijawab ? Math.round(S.benarTotal / S.dijawab * 100) : 0;
      const adaAktivitas = S.dijawab > 0;
      let html = "";
      html += '<div class="card profile-card"><div class="avatar-box" style="width:84px; height:84px; border-radius:22px; background:var(--bg-soft); display:flex; align-items:flex-end; justify-content:center; overflow:hidden;">'
        + avatarSVG(S.karakter.avatar, S.karakter.warna, S.karakter.kelas, 80) + '</div>'
        + '<div style="flex:1; min-width:200px;"><div class="char-name">' + esc(S.karakter.nama) + ' <span class="lvl-badge">Level ' + li.lvl + '</span></div>'
        + '<div class="char-class">' + namaKelas(S.karakter.kelas) + " • " + esc(S.akun.nama) + "</div>"
        + '<div style="margin-top:6px; display:flex; gap:8px; flex-wrap:wrap;"><span class="streak-chip">' + ic("api", 15, "#EA580C") + " " + streakAktif() + " hari beruntun</span>"
        + '<span class="streak-chip" style="background:var(--orange-soft);">' + ic("bintang", 15, "#EA580C") + " Total " + S.totalXP + " XP</span></div></div>"
        + '<button class="btn btn-secondary btn-auto" id="btn-ubah-karakter">' + ic("pensil", 16, "#0E7C7B") + " Ubah karakter</button></div>";
      if (!adaAktivitas) {
        html += '<div class="card empty-state" style="margin-top:16px;">' + ic("buku", 40, "#F97316")
          + '<h3 style="font-size:17px;">Belum ada aktivitas belajar</h3><p>Grafik kemajuanmu akan muncul di sini setelah latihan pertama. Mulai dari topik Array, yuk.</p>'
          + '<button class="btn btn-primary btn-auto" id="kosong-mulai">Mulai Latihan</button></div>';
      } else {
        html += '<div class="card" style="margin-top:16px;"><h3 style="font-size:16.5px; margin-bottom:6px;">Kemajuan per topik</h3><p style="color:var(--gray); font-size:13.5px; margin-bottom:6px;">Diurutkan dari yang paling perlu dilatih. Ketuk barisnya untuk langsung latihan.</p>'
          + TOPIK.slice().sort(function (a, b) { return topikProgress(a.id).pct - topikProgress(b.id).pct; }).map(function (t) {
              const p = topikProgress(t.id);
              return '<button class="prog-row" data-prog="' + t.id + '"><span class="pr-head"><span class="pr-name"><span style="width:10px; height:10px; border-radius:50%; background:' + t.warna + '; display:inline-block;"></span>' + t.nama + '</span><span class="pr-pct">' + p.mastered + "/" + p.total + " soal • " + p.pct + '%</span></span>'
                + '<span class="bar-track" style="display:block;"><span class="bar-fill topic" style="display:block; width:' + p.pct + '%"></span></span></button>';
            }).join("") + "</div>";
        html += '<div class="stat-grid" style="margin-top:16px;">'
          + '<div class="card stat-box"><div class="num">' + S.dijawab + '</div><div class="lbl">Soal dijawab</div></div>'
          + '<div class="card stat-box"><div class="num">' + akurasi + '%</div><div class="lbl">Ketepatan jawaban</div></div>'
          + '<div class="card stat-box"><div class="num">' + S.sesiLatihan + '</div><div class="lbl">Sesi latihan</div></div>'
          + '<div class="card stat-box"><div class="num">' + S.sesiUjian + '</div><div class="lbl">Sesi ujian</div></div></div>';
      }
      const due = jumlahDue();
      html += '<div class="card" style="margin-top:16px;"><h3 style="font-size:16.5px; margin-bottom:6px;">Soal untuk diulang</h3>';
      if (due === 0) html += '<p style="color:var(--gray); font-size:14.5px;">Tidak ada soal yang perlu diulang hari ini. Kerja bagus!</p>';
      else {
        html += '<p style="color:var(--gray); font-size:14px; margin-bottom:6px;">' + due + ' soal menunggu. Mengulang soal yang pernah salah membuat materi lebih nempel.</p>'
          + TOPIK.filter(function (t) { return duePerTopik(t.id) > 0; }).map(function (t) {
              return '<div class="wrong-item"><div><div class="t">' + t.nama + '</div><div class="s">' + duePerTopik(t.id) + ' soal untuk diulang</div></div><button class="btn btn-secondary btn-small" data-ulang-topik="' + t.id + '">Latihan pengulangan</button></div>';
            }).join("");
      }
      html += "</div>";
      html += '<div class="card" style="margin-top:16px;"><h3 style="font-size:16.5px; margin-bottom:14px;">Kumpulan badge</h3><div class="badge-grid">'
        + BADGES.map(function (b) {
            const punya = !!S.badges[b.id];
            return '<div class="badge-item' + (punya ? "" : " locked") + '"><div class="b-ic" style="background:' + b.latar + '; color:' + b.warna + ';">' + ic(b.ikon, 27) + '</div><div class="b-name">' + b.nama + '</div><div class="b-req">' + (punya ? "Sudah didapat" : b.syarat) + "</div></div>";
          }).join("") + "</div></div>";
      html += '<div class="two-col" style="margin-top:16px;"><div class="card"><h3 style="font-size:16.5px; margin-bottom:6px;">Pengaturan akun</h3>'
        + '<div class="settings-row"><div><div class="t">Nama pengguna</div><div class="s" id="set-nama-teks">' + esc(S.akun.nama) + '</div></div><button class="btn btn-ghost btn-small" id="set-ubah-nama">Ubah</button></div>'
        + '<div id="set-nama-form" class="hidden" style="padding:10px 0;"><div class="field" style="margin-bottom:10px;"><label for="set-nama-input">Nama baru</label><input id="set-nama-input" type="text" value="' + esc(S.akun.nama) + '"></div><button class="btn btn-primary" id="set-simpan-nama">Simpan nama</button></div>'
        + '<div class="settings-row"><div><div class="t">Kata sandi</div><div class="s">Ganti kata sandi akunmu</div></div><button class="btn btn-ghost btn-small" id="set-ubah-sandi">Ubah</button></div>'
        + '<div id="set-sandi-form" class="hidden" style="padding:10px 0;"><div class="field"><label for="set-sandi-lama">Kata sandi lama</label><input id="set-sandi-lama" type="password"></div><div class="field"><label for="set-sandi-baru">Kata sandi baru</label><input id="set-sandi-baru" type="password"><p class="hint-text">Minimal 8 karakter.</p><p class="err-text hidden" id="err-set-sandi"></p></div><button class="btn btn-primary" id="set-simpan-sandi">Simpan kata sandi</button></div>'
        + '<div class="settings-row"><div><div class="t">Keluar</div><div class="s">Akhiri sesi di perangkat ini</div></div><button class="btn btn-danger-ghost btn-small" id="set-keluar">' + ic("keluar", 16, "#EF4444") + " Keluar</button></div></div>"
        + '<div class="card"><h3 style="font-size:16.5px; margin-bottom:6px;">Uji usabilitas</h3>'
        + '<p style="color:var(--gray); font-size:14.5px; margin-bottom:14px;">Sudah mencoba aplikasinya? Isi kuesioner evaluasi untuk membantu perbaikan aplikasi ini.</p>'
        + '<button class="btn btn-secondary" style="width:100%;" id="set-sus">Isi Kuesioner Uji Usabilitas</button></div></div>';
      $("kemajuan-isi").innerHTML = html;
      $("btn-ubah-karakter").addEventListener("click", function () { bukaBuatKarakter(true); });
      const kosongMulai = $("kosong-mulai");
      if (kosongMulai) kosongMulai.addEventListener("click", function () { mulaiLatihan("array"); });
      document.querySelectorAll("[data-prog]").forEach(function (b) { b.addEventListener("click", function () { mulaiLatihan(b.getAttribute("data-prog")); }); });
      document.querySelectorAll("[data-ulang-topik]").forEach(function (b) { b.addEventListener("click", function () { mulaiPengulangan(b.getAttribute("data-ulang-topik")); }); });
      $("set-ubah-nama").addEventListener("click", () => accountForm('name'));
      $("set-ubah-sandi").addEventListener("click", () => accountForm('password'));
      $("set-sus").addEventListener("click", () => accountForm("sus"));
      $("set-keluar").addEventListener("click", function () {
        dialog("Keluar dari akun?", "Kamu perlu masuk lagi untuk melanjutkan belajar. Kemajuan akunmu tersimpan di database dan pulih saat masuk kembali.", "Keluar", async function () {
          persistProgress();
          try { await api("/auth/logout", {}); } catch(err) { toast(err.message); return; }
          S.akun = null;
          resetProgres();
          $("m-email").value = ""; $("m-sandi").value = "";
          const n = $("masuk-notice");
          n.innerHTML = ic("info", 16, "#1E40AF") + "<span>Sesi berakhir. Silakan masuk lagi untuk melanjutkan.</span>";
          n.classList.remove("hidden");
          tampilScreen("screen-masuk");
        });
      });
    }


    function accountForm(mode) {
      const titles={name:'Ubah nama pengguna',password:'Ubah kata sandi',forgot:'Lupa kata sandi',reset:'Atur ulang kata sandi',sus:'Uji usabilitas'};
      const questions=['Saya ingin sering menggunakan sistem ini.','Saya merasa sistem ini terlalu rumit.','Saya merasa sistem ini mudah digunakan.','Saya membutuhkan bantuan orang yang memahami teknologi untuk menggunakan sistem ini.','Saya merasa fungsi sistem terintegrasi dengan baik.','Saya merasa terlalu banyak ketidakkonsistenan dalam sistem ini.','Saya membayangkan kebanyakan orang belajar menggunakan sistem ini dengan cepat.','Saya merasa sistem ini merepotkan untuk digunakan.','Saya merasa percaya diri menggunakan sistem ini.','Saya perlu mempelajari banyak hal sebelum menggunakan sistem ini.'];
      const overlay=document.createElement('div'); overlay.className='overlay';
      const field=(name,label,type='text',auto='off')=>`<div class="field"><label for="acc-${name}">${label}</label><input id="acc-${name}" name="${name}" type="${type}" autocomplete="${auto}" required></div>`;
      let fields=mode==='name'?field('name','Nama baru'):mode==='forgot'?field('email','Email','email','email'):mode==='sus'?'<p>1 = Sangat tidak setuju; 5 = Sangat setuju. Jawaban dikaitkan dengan akun untuk mencegah duplikasi. Partisipasi sukarela.</p>'+questions.map((q,i)=>`<fieldset style="margin:12px 0;border:0"><legend>${i+1}. ${q}</legend>${[1,2,3,4,5].map(v=>`<label style="margin-right:12px"><input type="radio" name="q${i}" value="${v}" required> ${v}</label>`).join('')}</fieldset>`).join('')+'<label><input type="checkbox" name="consent" required> Saya setuju jawaban digunakan untuk evaluasi penelitian.</label>':(mode==='password'?field('current_password','Kata sandi lama','password','current-password'):field('email','Email','email','email'))+field('password','Kata sandi baru (minimal 8 karakter)','password','new-password')+field('password_confirmation','Konfirmasi kata sandi','password','new-password');
      overlay.innerHTML=`<div class="dialog" role="dialog" aria-modal="true" aria-label="${titles[mode]}" style="max-height:90vh;overflow:auto"><h2>${titles[mode]}</h2><form>${fields}<p role="alert" class="acc-error" style="color:#b91c1c"></p><div class="d-actions"><button type="button" class="btn btn-ghost">Batal</button><button type="submit" class="btn btn-primary">${mode==='forgot'?'Kirim tautan':'Simpan'}</button></div></form></div>`;
      document.body.append(overlay);const form=overlay.querySelector('form'), submit=form.querySelector('[type=submit]');
      const close=()=>{overlay.remove();if(mode==='reset')history.replaceState(null,'','/');};
      form.querySelector('[type=button]').onclick=close;
      if(mode==='name')form.elements.name.value=S.akun.nama;
      if(mode==='reset')form.elements.email.value=new URLSearchParams(location.search).get('email')||'';
      form.addEventListener('submit',async e=>{e.preventDefault();if(submit.disabled)return;submit.disabled=true;const data=Object.fromEntries(new FormData(form));
        if(mode==='sus'){data.answers=questions.map((_,i)=>Number(data['q'+i]));data.consent=true;}
        if(mode==='reset')data.token=decodeURIComponent(location.pathname.split('/').pop());
        try{const result=await api(({name:'/account/name',password:'/account/password',forgot:'/auth/forgot-password',reset:'/auth/reset-password',sus:'/account/sus'})[mode],data);
          if(mode==='name'){S.akun.nama=result.user.name;renderKemajuan();renderNav();}close();toast(result.message);
        }catch(err){form.querySelector('.acc-error').textContent=Object.values(err.errors||{}).flat().join(' ')||err.message;}finally{submit.disabled=false;}
      });
      form.querySelector('input')?.focus();
    }

    /* ================= MULAI ================= */
    renderNav();
    (async function () {
      ["screen-daftar", "screen-masuk", "screen-karakter", "shell"].forEach(id => $(id).classList.add('hidden'));
      if(location.pathname.startsWith('/reset-password/')){tampilScreen('screen-masuk');accountForm('reset');return;}
      try { const result = await api('/auth/me'); await restoreUser(result.user); }
      catch(err) { tampilScreen('screen-daftar'); if(err.status !== 401) toast(err.message); }
    })();
    </script>
  </body>
</html>

@endverbatim
