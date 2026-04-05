<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Meritroot Academy – Admission Admin Portal</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">
  <style>
    :root {
      --primary: #c00d0e;
      --primary-dark: #991111;
      --primary-light: #fef2f2;
      --gold: #d97706;
      --gold-light: #fbbf24;
      --navy: #111827;
      --navy-mid: #1f2937;
      --navy-soft: #374151;
      --bg-cream: #ffffff;
      --accent: #E84545;
    }

    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg-cream);
      color: var(--navy);
    }

    h1,
    h2,
    h3,
    h4 {
      font-family: 'Playfair Display', serif;
    }

    .sidebar {
      background: var(--primary);
      min-height: 100vh;
      width: 270px;
      flex-shrink: 0;
      border-right: 1px solid rgba(255, 255, 255, 0.1);
      position: relative;
    }

    .tab-btn {
      width: calc(100% - 20px);
      margin: 4px 10px;
      text-align: left;
      padding: 14px 18px;
      border-radius: 12px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      color: rgba(255, 255, 255, 0.85);
      font-size: 0.92rem;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .tab-btn:hover {
      background: rgba(255, 255, 255, 0.1);
      color: white;
    }

    .tab-btn.active {
      background: white;
      color: var(--primary);
      font-weight: 800;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .tab-section {
      display: none;
      animation: fadeIn 0.4s ease-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .tab-section.active {
      display: block;
    }

    .badge {
      display: inline-block;
      padding: 3px 12px;
      border-radius: 999px;
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 0.02em;
    }

    .card {
      background: white;
      border-radius: 16px;
      border: 1px solid #eef2f6;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
      padding: 26px;
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .card:hover {
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .gold-bar {
      height: 4px;
      background: linear-gradient(90deg, var(--primary), var(--gold));
      border-radius: 2px;
      margin-bottom: 18px;
      width: 60px;
    }

    .program-card {
      background: white;
      border-radius: 18px;
      border: 1px solid #eef2f6;
      overflow: hidden;
      transition: all 0.3s;
    }

    .program-card:hover {
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
      transform: translateY(-4px);
    }

    .program-header {
      padding: 20px 24px;
      color: white;
    }

    .program-body {
      padding: 24px;
    }

    .jee-grad {
      background: linear-gradient(135deg, #c00d0e, #d97706);
    }

    .neet-grad {
      background: linear-gradient(135deg, #166534, #15803d);
    }

    .dropper-grad {
      background: linear-gradient(135deg, #7c2d12, #c00d0e);
    }

    .fee-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 0;
      border-bottom: 1px solid #f1f5f9;
    }

    .fee-row:last-child {
      border-bottom: none;
    }

    .highlight-box {
      background: linear-gradient(135deg, var(--navy), var(--navy-mid));
      color: white;
      border-radius: 16px;
      padding: 24px;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .stat-card {
      text-align: center;
      background: white;
      border-radius: 16px;
      border: 1px solid #eef2f6;
      padding: 24px;
    }

    .stat-num {
      font-family: 'Playfair Display', serif;
      font-size: 2.5rem;
      font-weight: 900;
      color: var(--primary);
      line-height: 1;
    }

    .result-tag {
      display: inline-block;
      background: #fdf2f2;
      color: #991111;
      border: 1px solid #fee2e2;
      border-radius: 6px;
      padding: 4px 12px;
      font-size: 0.78rem;
      font-weight: 700;
      margin: 3px;
    }

    .section-title {
      font-size: 1.6rem;
      font-weight: 800;
      color: var(--navy);
      margin-bottom: 6px;
      letter-spacing: -0.01em;
    }

    .section-sub {
      color: #64748b;
      font-size: 0.9rem;
      margin-bottom: 24px;
    }

    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      font-size: 0.9rem;
    }

    th {
      background: #f8fafc;
      color: var(--navy-soft);
      padding: 14px 18px;
      text-align: left;
      font-weight: 700;
      border-bottom: 2px solid #e2e8f0;
      text-transform: uppercase;
      font-size: 0.75rem;
      letter-spacing: 0.05em;
    }

    td {
      padding: 16px 18px;
      border-bottom: 1px solid #f1f5f9;
      color: #334155;
    }

    tr:hover td {
      background: #fdfcff;
    }

    .chip {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      background: #f1f5f9;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      padding: 4px 10px;
      font-size: 0.78rem;
      font-weight: 500;
      margin: 3px;
    }

    .topbar {
      background: white;
      padding: 12px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid #f1f5f9;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }

    .scroll-area {
      height: calc(100vh - 56px);
      overflow-y: auto;
    }

    .scroll-area::-webkit-scrollbar {
      width: 5px;
    }

    .scroll-area::-webkit-scrollbar-thumb {
      background: #334155;
      border-radius: 10px;
    }

    .content-scroll {
      height: calc(100vh - 56px);
      overflow-y: auto;
      padding: 28px;
    }

    .content-scroll::-webkit-scrollbar {
      width: 5px;
    }

    .content-scroll::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 10px;
    }

    .tag-group-label {
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #94a3b8;
      margin-bottom: 6px;
      margin-top: 14px;
      padding: 0 20px;
    }

    .ribbon {
      position: absolute;
      top: 12px;
      right: 12px;
      background: var(--gold);
      color: var(--navy);
      font-size: 0.65rem;
      font-weight: 800;
      padding: 2px 8px;
      border-radius: 4px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .faq-item {
      border: 1px solid #e8e0cc;
      border-radius: 10px;
      margin-bottom: 10px;
      overflow: hidden;
    }

    .faq-q {
      padding: 14px 18px;
      cursor: pointer;
      font-weight: 600;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: white;
    }

    .faq-a {
      padding: 0 18px 14px;
      background: #fafaf7;
      color: #475569;
      font-size: 0.88rem;
      line-height: 1.7;
      display: none;
    }

    .faq-item.open .faq-a {
      display: block;
    }

    .faq-item.open .faq-q {
      background: #fefce8;
    }

    .faq-item.open .arrow {
      transform: rotate(180deg);
    }

    .arrow {
      transition: transform 0.2s;
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        min-height: auto;
      }

      .layout {
        flex-direction: column;
      }

      .scroll-area {
        height: auto;
        max-height: 40vh;
      }

      .content-scroll {
        height: auto;
        padding: 16px;
      }
    }

    /* LOGIN OVERLAY */
    #login-overlay {
      position: fixed;
      inset: 0;
      z-index: 9999;
      background: linear-gradient(135deg, var(--primary-dark), var(--primary));
      display: flex;
      align-items: center;
      justify-content: center;
    }

    #login-overlay.hidden {
      display: none;
    }

    .login-box {
      background: white;
      border-radius: 24px;
      padding: 48px 40px;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 40px 100px rgba(0, 0, 0, 0.5);
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .login-box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, var(--primary), var(--gold), var(--primary));
    }

    .login-input {
      width: 100%;
      padding: 14px 18px;
      border: 2px solid #eef2f6;
      border-radius: 12px;
      font-size: 0.95rem;
      font-family: 'Inter', sans-serif;
      outline: none;
      transition: all 0.3s;
      margin-bottom: 16px;
      background: #f8fafc;
      color: var(--navy);
    }

    .login-input:focus {
      border-color: var(--primary);
      background: white;
      box-shadow: 0 0 0 4px rgba(192, 13, 14, 0.1);
    }

    .login-btn {
      width: 100%;
      background: var(--primary);
      color: white;
      padding: 14px;
      border: none;
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s;
      margin-top: 10px;
      box-shadow: 0 4px 12px rgba(192, 13, 14, 0.3);
      font-family: 'Inter', sans-serif;
    }

    .login-btn:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(192, 13, 14, 0.4);
    }

    .login-error {
      background: #fee2e2;
      color: #991111;
      border-radius: 10px;
      padding: 12px 16px;
      font-size: 0.85rem;
      font-weight: 600;
      margin-bottom: 18px;
      display: none;
      border-left: 4px solid var(--primary);
    }

    .login-error.show {
      display: block;
    }

    .pw-wrap {
      position: relative;
    }

    .eye-btn {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #94a3b8;
      font-size: 0.9rem;
      background: none;
      border: none;
      padding: 0;
    }

    /* FORM STYLES */
    .frm-input {
      width: 100%;
      padding: 10px 13px;
      border: 1.5px solid #e2e8f0;
      border-radius: 8px;
      font-size: 0.85rem;
      font-family: 'DM Sans', sans-serif;
      outline: none;
      transition: border 0.2s;
      background: #f8fafc;
      color: #0A1628;
      box-sizing: border-box;
    }

    .frm-input:focus {
      border-color: #C8960C;
      background: white;
      box-shadow: 0 0 0 3px rgba(200, 150, 12, 0.1);
    }

    select.frm-input {
      cursor: pointer;
    }

    textarea.frm-input {
      min-height: 70px;
    }

    @media print {
      body {
        background: white !important;
      }

      #login-overlay,
      .topbar,
      .sidebar,
      .tab-btn,
      button:not(.print-keep),
      .gold-bar,
      .section-title,
      .section-sub {
        display: none !important;
      }

      .layout {
        display: block !important;
      }

      .content-scroll {
        height: auto !important;
        overflow: visible !important;
        padding: 0 !important;
      }

      .tab-section {
        display: none !important;
      }

      /* Default print behavior */
      #tab-register {
        display: block !important;
      }

      /* When printing receipt, hide everything else */
      body.printing-receipt #tab-register {
        display: none !important;
      }

      body.printing-receipt .tab-section {
        display: none !important;
      }

      body.printing-receipt #receipt-print-area {
        display: block !important;
        visibility: visible !important;
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        padding: 0;
      }

      body.printing-receipt * {
        visibility: hidden;
      }

      body.printing-receipt #receipt-print-area,
      body.printing-receipt #receipt-print-area * {
        visibility: visible !important;
      }
      /* When printing simple receipt, hide everything else */
      body.printing-simple-receipt #tab-register {
        display: none !important;
      }

      body.printing-simple-receipt .tab-section {
        display: none !important;
      }

      body.printing-simple-receipt #receipt-print-simple {
        display: block !important;
        visibility: visible !important;
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        padding: 0;
      }

      body.printing-simple-receipt * {
        visibility: hidden;
      }

      body.printing-simple-receipt #receipt-print-simple,
      body.printing-simple-receipt #receipt-print-simple * {
        visibility: visible !important;
      }

      /* When printing blank form, hide everything else */
      body.printing-blank-form #tab-register {
        display: none !important;
      }
      body.printing-blank-form .tab-section {
        display: none !important;
      }
      body.printing-blank-form #blank-form-template {
        display: block !important;
        visibility: visible !important;
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        padding: 0;
      }
      body.printing-blank-form * {
        visibility: hidden;
      }
      body.printing-blank-form #blank-form-template,
      body.printing-blank-form #blank-form-template * {
        visibility: visible !important;
      }
    }

    /* WHATSAPP BUBBLE */
    .wa-bubble {
      background: #e7fce7;
      border-radius: 0 12px 12px 12px;
      padding: 14px 16px;
      font-size: 0.82rem;
      line-height: 1.8;
      color: #1a1a1a;
      white-space: pre-wrap;
      font-family: 'DM Sans', sans-serif;
      border: 1px solid #bbf7d0;
      position: relative;
    }

    .wa-bubble::before {
      content: '';
      position: absolute;
      top: 0;
      left: -8px;
      border: 8px solid transparent;
      border-right-color: #e7fce7;
      border-top: 0;
      border-left: 0;
    }

    .copy-msg-btn {
      background: #15803d;
      color: white;
      border: none;
      padding: 7px 14px;
      border-radius: 8px;
      font-size: 0.75rem;
      font-weight: 700;
      cursor: pointer;
      white-space: nowrap;
      transition: opacity 0.2s;
      flex-shrink: 0;
    }

    .copy-msg-btn:hover {
      opacity: 0.85;
    }

    .copy-msg-btn.copied {
      background: #0369a1;
    }
  </style>
</head>

<body>

  <!-- Top Bar -->

  <!-- LOGIN OVERLAY -->
  <div id="login-overlay">
    <div class="login-box">
      <div style="margin-bottom: 30px; text-align: center;">
        <img src="logo.svg" alt="Meritroot logo" style="height: 80px; width: auto; display: block; margin: 0 auto;">
      </div>
      <div
        style="font-family:'Playfair Display',serif; font-size:1.8rem; font-weight:900; color:var(--primary); margin-bottom:8px; letter-spacing:-0.03em;">
        Admin Portal</div>
      <div style="color:#64748b; font-size:0.9rem; margin-bottom:10px; font-weight: 500;">Secure Infrastructure Portal
      </div>
      <div
        style="display:inline-block; background:var(--primary-light); color:var(--primary-dark); border:1px solid #fee2e2; border-radius:10px; padding:6px 16px; font-size:0.8rem; font-weight:800; margin-bottom:32px; letter-spacing: 0.03em; text-transform:uppercase;">
        🔒 INTERNAL ACCESS ONLY</div>

      <div id="login-error" class="login-error">❌ Authentication Failed. Access Denied.</div>

      <input type="text" id="login-user" class="login-input" placeholder="Admin Username" autocomplete="off"
        onkeydown="if(event.key==='Enter') doLogin()" />

      <div class="pw-wrap">
        <input type="password" id="login-pass" class="login-input" placeholder="Admin Password"
          style="padding-right:44px;" onkeydown="if(event.key==='Enter') doLogin()" />
        <button class="eye-btn" onclick="togglePw()" title="Show/Hide">👁</button>
      </div>

      <button class="login-btn" onclick="doLogin()"
        style="font-weight:800; letter-spacing:0.5px; text-transform:uppercase;">Unlock Portal 🔓</button>

      <div style="margin-top:28px; color:#94a3b8; font-size:0.75rem; font-weight:500;">Authorized personnel only.
        Sessions are monitored.
      </div>
    </div>
  </div>

  <div class="topbar">
    <div class="flex items-center gap-4">
      <button onclick="toggleSidebar()"
        style="background:var(--primary-light); color:var(--primary); padding:8px; border-radius:8px; display:flex; align-items:center; justify-content:center; border:1px solid #fecaca; cursor:pointer;"
        title="Toggle Sidebar">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
      </button>
      <img src="logo.svg" alt="Meritroot logo" style="height: 48px; width: auto;">
      <div style="border-left: 2px solid #e2e8f0; padding-left: 15px; margin-left: 5px;">
        <div
          style="color:#64748b; font-size:0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em;">
          Admin Control Center</div>
      </div>
    </div>
    <div style="color:#64748b; font-size:0.8rem; font-weight: 600; display:flex; align-items:center; gap:20px;">
      <span style="display:flex; align-items:center; gap:6px;"><span style="color: #16a34a">●</span> System
        Online</span>
      <span
        style="background:var(--primary-light); color:var(--primary); padding:4px 12px; border-radius:6px; font-size:0.7rem;">ADMIN
        SESSION</span>
    </div>
  </div>

  <!-- Layout -->
  <div class="layout flex">

