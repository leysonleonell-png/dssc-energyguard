<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>DSSC EnergyGuard — Campus Electricity &amp; Intrusion Monitoring Platform</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('images/dssc.jpg') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" />
</head>
<body>

@if(session('just_logged_in'))
<!-- ==================== POST-LOGIN PRELOADER OVERLAY ==================== -->
<div class="preloader-overlay" id="preloaderOverlay" role="status" aria-live="polite">
  <div class="preloader-box">
    <div class="preloader-seal-wrap">
      <div class="preloader-ring"></div>
      <div class="dssc-seal-circle seal-lg">
        <img src="{{ asset('images/dssc.jpg') }}" width="64" height="64" alt="DSSC Official Seal" />
      </div>
    </div>
    <div class="preloader-wordmark">D S S C</div>
    <div class="preloader-status" id="preloaderStatus">Authenticating {{ $user['name'] }}...</div>
    <div class="preloader-track">
      <div class="preloader-fill" id="preloaderFill"></div>
    </div>
    <div class="preloader-meta">Loading Random Forest Classifier &amp; Telemetry...</div>
  </div>
</div>
@endif

<!-- ==================== MAIN DASHBOARD SHELL ==================== -->
<div class="app-shell" style="display:flex;">
  <!-- LEFT SIDEBAR -->
  <aside class="sidebar">
    <div class="brand-logo">
      <div class="dssc-seal-circle seal-sidebar">
        <img src="{{ asset('images/dssc.jpg') }}" width="38" height="38" alt="DSSC Seal" />
      </div>
      <div>
        <div class="brand-wordmark">D S S C</div>
        <div class="brand-sub">EnergyGuard Telemetry</div>
      </div>
    </div>

    <div class="sidebar-section-label" style="margin-top:6px;">Operations</div>
    <nav class="nav-list">
      <button class="nav-item active" onclick="switchView('reports', this)">
        <svg viewBox="0 0 24 24"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
        Reports
      </button>
      <button class="nav-item" onclick="switchView('gateways', this)">
        <svg viewBox="0 0 24 24"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
        Gateways
      </button>
      <button class="nav-item" onclick="switchView('security', this)">
        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        Security Logs
        <span class="nav-badge" id="sidebarBadge">{{ count($state['securityLogs']) }}</span>
      </button>
      <button class="nav-item" onclick="switchView('analytics', this)">
        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="8" y1="9" x2="16" y2="9"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="12" y2="17"/></svg>
        Activities
      </button>
    </nav>

    <div class="sidebar-section-label">Support &amp; Config</div>
    <nav class="nav-list">
      <button class="nav-item" onclick="switchView('guide', this)">
        <svg viewBox="0 0 24 24"><path d="M9 18h6"/><path d="M10 22h4"/><path d="M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z"/></svg>
        Get Started
      </button>
      <button class="nav-item" onclick="switchView('settings', this)">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.77 1.02 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
        Settings
      </button>
      @if ($canManageUsers)
      <button class="nav-item" onclick="switchView('users', this)">
        <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 8v6m3-3h-6"/></svg>
        User Management
      </button>
      @endif
    </nav>

    <div class="sidebar-bottom">
      <div class="crypto-health-box">
        <div><span class="status-dot"></span><strong>Crypto Shield:</strong> TLS + AES + HMAC</div>
        <div><strong>ML Engine:</strong> Random Forest v1.2</div>
      </div>

      <div class="user-profile-card">
        <div class="user-avatar">{{ $user['initials'] }}</div>
        <div class="user-meta">
          <div class="user-name">{{ $user['name'] }}</div>
          <div class="user-role">{{ $user['role'] }}</div>
        </div>
      </div>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:-2px; margin-right:5px;">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
          </svg>
          Sign Out
        </button>
      </form>
    </div>
  </aside>

  <!-- MAIN WORKSPACE -->
  <main class="main-content">
    <header class="top-header">
      <div class="header-left">
        <div style="display:flex; align-items:center; gap:10px;">
          <h1 class="page-title" id="headerTitle">Reports</h1>
          <span class="live-env-tag">LARAVEL LIVE</span>
        </div>
        <div class="header-subtitle">
          <span class="pulse-dot"></span>
          <span>Davao del Sur State College • Main Campus Sub-Metering Network</span>
        </div>
      </div>

      <div class="header-actions">
        <div class="live-clock-pill mono" id="liveClockPill">Dec 08, 2026 • 17:45:00 PST</div>

        <button class="icon-action-btn" title="Alerts & Notifications" onclick="toggleNotifMenu()">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
          </svg>
          <span class="notif-count" id="notifCountBadge">2</span>
        </button>

        <div class="dropdown-panel notif-menu" id="notifMenu">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
            <span style="font-size:12px; font-weight:700; color:var(--text-primary);">System &amp; Anomaly Alerts</span>
            <span style="font-size:11px; color:var(--accent-blue); font-weight:600;">Real-Time</span>
          </div>
          <div id="notifListContainer">
            <div class="notif-item">
              <strong style="color:#d97706;">After-Hours Load Alert:</strong> CIDS Academic Building drew 410W baseline after 9:00 PM.
            </div>
            <div class="notif-item">
              <strong style="color:#dc2626;">FDIA Quarantined:</strong> +45.00 kWh anomalous reading isolated on BLDG-CIDS-02.
            </div>
          </div>
        </div>

        <button class="btn-download" onclick="toggleDownloadMenu()">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="7 10 12 15 17 10"/>
            <line x1="12" y1="15" x2="12" y2="3"/>
          </svg>
          Download
        </button>
        <div class="dropdown-panel download-menu" id="downloadMenu">
          <button onclick="exportConsumptionCSV()">Export Verified Energy (CSV)</button>
          <button onclick="exportSecurityCSV()">Export Security Logs (CSV)</button>
          <button onclick="window.print()">Print / Save PDF Report</button>
        </div>
      </div>
    </header>

    <!-- ==================== VIEW 1: REPORTS ==================== -->
    <section id="view-reports" class="view-section active">

      <div class="filter-row">
        <div class="filter-pill">
          <span>Timeframe:</span>
          <select id="filterTimeframe" onchange="applyFilters()">
            <option value="1">Daily (Real-Time)</option>
            <option value="7">Weekly Summary</option>
            <option value="30" selected>Monthly (All-time)</option>
          </select>
        </div>
        <div class="filter-pill">
          <span>Building:</span>
          <select id="filterBuilding" onchange="applyFilters()">
            <option value="ALL" selected>All Stations</option>
          </select>
        </div>
        <div class="filter-pill">
          <span>Utility Tariff (₱/kWh):</span>
          <input
            type="number"
            id="quickTariffInput"
            class="pill-number-input mono"
            value="{{ $state['ratePerKwh'] }}"
            step="0.05"
            min="1"
            onchange="updateQuickTariff(this.value)"
          />
        </div>
      </div>

      <!-- Live Telemetry & Cryptographic Verification Pipeline Bar -->
      <div class="pipeline-card">
        <div class="pipeline-top">
          <div class="pipeline-stages">
            <span class="stage-pill" id="stageTls">1. TLS 1.3</span>
            <span class="stage-arrow">➔</span>
            <span class="stage-pill" id="stageAes">2. AES-128</span>
            <span class="stage-arrow">➔</span>
            <span class="stage-pill" id="stageHmac">3. HMAC-SHA256</span>
            <span class="stage-arrow">➔</span>
            <span class="stage-pill" id="stageNonce">4. Nonce Check</span>
            <span class="stage-arrow">➔</span>
            <span class="stage-pill" id="stageMl">5. ML: Normal (99.4%)</span>
          </div>

          <div class="sim-controls">
            <button class="chip-btn" id="streamBtn" onclick="toggleStream()">Auto-Poll (5s)</button>
            <button class="chip-btn" onclick="simulateEvent('Normal')">+ Telemetry</button>
            <button class="chip-btn danger" onclick="simulateEvent('FDIA')">Test FDIA</button>
            <button class="chip-btn danger" onclick="simulateEvent('Replay')">Test Replay</button>
            <button class="chip-btn danger" onclick="simulateEvent('DoS')">Test DoS</button>
            <button class="chip-btn danger" onclick="simulateEvent('Spoofing')">Test Spoof</button>
          </div>
        </div>
        <div class="pipeline-telemetry-line">
          <span class="mono" id="packetStatusText">[BLDG-ADMIN-01] V=228.4V | I=12.6A | P=2,765W | PF=0.96 | F=60.0Hz ➔ Verified &amp; Committed</span>
          <span class="mono" id="latencyBadge">Inference Latency: 14 ms • Tariff: ₱{{ number_format($state['ratePerKwh'], 2) }}/kWh</span>
        </div>
      </div>

      <!-- TOP BENTO: 3x2 KPI Cards + Interactive Rounded Pill Bar Chart -->
      <div class="top-bento">
        <div class="kpi-grid">
          <div class="card kpi-card">
            <div class="kpi-title">Active Gateways</div>
            <div>
              <div class="kpi-number" id="kpiGateways">4<span class="muted-denom">/4</span></div>
              <div class="kpi-delta">Modbus RTU + ESP32</div>
            </div>
          </div>
          <div class="card kpi-card">
            <div class="kpi-title">Verified Energy</div>
            <div>
              <div class="kpi-number" id="kpiKwh">1,826 <span class="muted-denom">kWh</span></div>
              <div class="kpi-delta" id="kpiQuarantinedNote">62.4 kWh fake data blocked</div>
            </div>
          </div>
          <div class="card kpi-card">
            <div class="kpi-title">Computed Cost</div>
            <div>
              <div class="kpi-number" id="kpiCost">₱20,903</div>
              <div class="kpi-delta" id="kpiCostRateSub">@ ₱{{ number_format($state['ratePerKwh'], 2) }} / kWh</div>
            </div>
          </div>
          <div class="card kpi-card">
            <div class="kpi-title">Avg. Power Factor <span class="info-dot" title="Verified Grid Power Factor across DSSC sub-meters">i</span></div>
            <div class="kpi-number" id="kpiPf">96%</div>
            <div class="sparkline-wrap">
              <svg viewBox="0 0 120 30" preserveAspectRatio="none">
                <path d="M2,24 C18,22 28,27 44,18 C60,9 74,23 90,14 C102,8 110,13 118,10" fill="none" stroke="#2563eb" stroke-width="2.2" stroke-linecap="round"/>
              </svg>
            </div>
          </div>
          <div class="card kpi-card">
            <div class="kpi-title">ML Classifier Acc.</div>
            <div class="kpi-number" id="kpiMlAcc">99.2%</div>
            <div class="sparkline-wrap">
              <svg viewBox="0 0 120 30" preserveAspectRatio="none">
                <path d="M2,22 C20,25 32,16 50,19 C68,22 82,10 98,13 C108,15 113,11 118,12" fill="none" stroke="#2563eb" stroke-width="2.2" stroke-linecap="round"/>
              </svg>
            </div>
          </div>
          <div class="card kpi-card">
            <div class="kpi-title">Threats Blocked</div>
            <div class="kpi-number" id="kpiBlocked">+4</div>
            <div class="sparkline-wrap">
              <svg viewBox="0 0 120 30" preserveAspectRatio="none">
                <path d="M2,25 C22,23 36,26 54,17 C70,9 84,20 100,11 C109,7 114,12 118,9" fill="none" stroke="#2563eb" stroke-width="2.2" stroke-linecap="round"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="card chart-card">
          <div class="card-header-inline">
            <div>
              <span class="card-heading">Verified Energy Activity (kWh)</span>
              <span style="display:block; font-size:11px; color:var(--text-muted); margin-top:2px;">Hover any bar for exact kWh &amp; Peso cost</span>
            </div>
            <select class="mini-select" id="chartModeSelect" onchange="renderPillChart()">
              <option value="month">Month ▾</option>
              <option value="building">Building ▾</option>
            </select>
          </div>

          <div class="pill-chart-area">
            <div class="y-axis" id="chartYAxis">
              <span>600</span>
              <span>450</span>
              <span>300</span>
              <span>150</span>
              <span>0</span>
            </div>
            <div class="bars-container" id="pillBarsContainer"></div>
          </div>
        </div>
      </div>

      <!-- MIDDLE TWO-COLUMN SECTION -->
      <div class="two-col-grid">
        <div class="card">
          <div class="card-header-inline">
            <span class="card-heading">Mitigated Attack Vectors</span>
            <span class="pill-tag tag-red">ML Quarantined</span>
          </div>
          <div class="progress-list" id="attackProgressList"></div>
        </div>

        <div class="card">
          <div class="card-header-inline">
            <span class="card-heading">Optimal Building Power Efficiency</span>
            <span class="pill-tag tag-green">PF &ge; 0.90</span>
          </div>
          <div class="progress-list" id="efficiencyProgressList"></div>
        </div>
      </div>

      <!-- BOTTOM TWO-COLUMN SECTION -->
      <div class="two-col-grid">
        <div class="card">
          <div class="card-header-inline">
            <span class="card-heading">Gateway Telemetry Ranking</span>
            <span style="font-size:11.5px; color:var(--accent-blue); font-weight:600;">Click row to inspect</span>
          </div>
          <div class="leaderboard-list" id="gatewayLeaderboard"></div>
        </div>

        <div class="card">
          <div class="card-header-inline">
            <span class="card-heading">Building Consumption Ranking</span>
            <span style="font-size:11.5px; color:var(--text-muted);">Sorted by kWh</span>
          </div>
          <div class="leaderboard-list" id="buildingLeaderboard"></div>
        </div>
      </div>
    </section>

    <!-- ==================== VIEW 2: GATEWAYS ==================== -->
    <section id="view-gateways" class="view-section">
      <div class="card" style="margin-bottom:18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div>
          <div style="font-weight:700; font-size:15px;">ESP32 + DIN-Rail Modbus RTU Building Gateways</div>
          <div style="font-size:12.5px; color:var(--text-muted);">Per-station Wi-Fi provisioning, LittleFS offline flash buffer sync, and API token rotation</div>
        </div>
        <button class="btn-primary-pill" onclick="openProvisionModal()">+ Provision New Gateway</button>
      </div>
      <div class="two-col-grid" id="gatewayCardsGrid"></div>
    </section>

    <!-- ==================== VIEW 3: SECURITY LOGS ==================== -->
    <section id="view-security" class="view-section">
      <div class="card" style="margin-bottom:18px;">
        <div class="card-header-inline">
          <span class="card-heading">Real-Time Security &amp; ML Intrusion Logs</span>
          <button class="btn-outline-pill" onclick="exportSecurityCSV()">Export Logs CSV</button>
        </div>
        <div style="overflow-x:auto;">
          <table class="clean-table">
            <thead>
              <tr>
                <th>Timestamp</th>
                <th>Station ID</th>
                <th>Source IP</th>
                <th>ML Classification</th>
                <th>Confidence</th>
                <th>Detected Anomaly</th>
                <th>Automated Mitigation</th>
              </tr>
            </thead>
            <tbody id="securityLogsTable"></tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- ==================== VIEW 4: ACTIVITIES / ANALYTICS ==================== -->
    <section id="view-analytics" class="view-section">
      <div class="card">
        <div class="card-header-inline">
          <span class="card-heading">Descriptive Consumption &amp; Cost Breakdown (₱/kWh)</span>
          <span style="font-size:12.5px; color:var(--text-muted);" id="analyticsRateBadge">Rate: ₱{{ number_format($state['ratePerKwh'], 2) }} / kWh</span>
        </div>
        <div style="overflow-x:auto;">
          <table class="clean-table">
            <thead>
              <tr>
                <th>Rank</th>
                <th>Building Name</th>
                <th>Station Code</th>
                <th>Voltage</th>
                <th>Current</th>
                <th>Active Power</th>
                <th>Verified kWh</th>
                <th>Computed Cost</th>
              </tr>
            </thead>
            <tbody id="analyticsBreakdownTable"></tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- ==================== VIEW 5: GET STARTED ==================== -->
    <section id="view-guide" class="view-section">
      <div class="card">
        <h2 style="font-size:16px; margin-bottom:10px;">System Architecture &amp; Operational Workflow</h2>
        <p style="font-size:13.5px; color:var(--text-secondary); line-height:1.6; margin-bottom:14px;">
          This Laravel application serves as the centralized monitoring, descriptive analytics, and automated cyber-defense interface for the <strong>DSSC Secured Smart Building Electricity Monitoring System</strong>:
        </p>
        <ul style="font-size:13.5px; color:var(--text-secondary); line-height:1.8; padding-left:20px;">
          <li><strong>1. Edge Sub-Metering:</strong> DIN-rail digital electricity meters transmit voltage, current, active power, power factor, frequency, and accumulated kWh via RS485 Modbus RTU to configurable ESP32 gateways with LittleFS offline flash buffering.</li>
          <li><strong>2. Cryptographic Transport &amp; Integrity:</strong> Every telemetry envelope is protected using TLS/HTTPS, AES-128 payload encryption, HMAC-SHA256 signatures, unique nonces, and per-station API tokens.</li>
          <li><strong>3. ML Cyberattack Classification:</strong> Incoming telemetry and network metadata are evaluated by a Python Random Forest / XGBoost microservice to isolate <strong>FDIA, Replay, DoS/Flooding, and Spoofing/MITM</strong> attacks before committing records to MySQL.</li>
        </ul>
      </div>
    </section>

    <!-- ==================== VIEW 6: SETTINGS ==================== -->
    <section id="view-settings" class="view-section">
      <div class="card" style="max-width:500px;">
        <h2 style="font-size:16px; margin-bottom:14px;">Utility Rate &amp; System Configuration</h2>
        <div style="margin-bottom:14px; font-size:13px; color:var(--text-secondary);">
          Active Operator: <strong>{{ $user['name'] }} ({{ $user['role'] }})</strong>
        </div>
        <label style="font-size:13px; font-weight:600; color:var(--text-secondary);">Electricity Tariff Rate (₱ / kWh)</label>
        <input type="number" id="settingsRateInput" class="form-input" value="{{ $state['ratePerKwh'] }}" step="0.05" min="1" />
        <div style="margin-top:16px; display:flex; gap:10px; flex-wrap:wrap;">
          <button class="btn-primary-pill" onclick="saveSettings()">Save Rate &amp; Recalculate</button>
          <button class="btn-outline-pill" onclick="resetDemoState()">Reset Prototype Data</button>
        </div>
      </div>
    </section>

    @if ($canManageUsers)
    <section id="view-users" class="view-section">
      <div class="card user-management-card">
        <div class="card-header-inline">
          <div>
            <span class="card-heading">User Management</span>
            <div style="margin-top:4px; color:var(--text-muted); font-size:11px;">Manage engineer and administrator access to EnergyGuard.</div>
          </div>
          <span class="pill-tag tag-green">{{ $managedUsers->count() }} accounts</span>
        </div>

        <form id="userAccountForm" class="user-create-form">
          <input type="hidden" id="managedUserId" value="">
          <div class="user-form-field">
            <label for="managedUserName">Full name</label>
            <input id="managedUserName" class="form-input" type="text" maxlength="255" placeholder="e.g. Alex Santos" required>
          </div>
          <div class="user-form-field">
            <label for="managedUserEmail">Work email</label>
            <input id="managedUserEmail" class="form-input" type="email" maxlength="255" placeholder="name@dssc.edu.ph" required>
          </div>
          <div class="user-form-field">
            <label for="managedUserRole">Access role</label>
            <select id="managedUserRole" class="form-input" required>
              <option value="DSSC Campus Engineer">Campus Engineer</option>
              <option value="DSSC IT &amp; Security Admin">System Administrator</option>
            </select>
          </div>
          <div class="user-form-field">
            <label for="managedUserPassword">Temporary password</label>
            <input id="managedUserPassword" class="form-input" type="password" minlength="8" autocomplete="new-password" placeholder="At least 8 characters">
          </div>
          <div class="user-form-actions">
            <button class="btn-primary-pill" id="userSubmitButton" type="submit">Add User</button>
            <button class="btn-outline-pill" id="cancelUserEdit" type="button" onclick="resetUserForm()" style="display:none;">Cancel</button>
          </div>
          <p class="user-form-hint" id="userPasswordHint">A password is required when creating an account.</p>
        </form>

        <div class="user-table-wrap">
          <table class="clean-table user-table">
            <thead><tr><th>User</th><th>Email</th><th>Role</th><th>Account</th><th>Actions</th></tr></thead>
            <tbody>
              @foreach ($managedUsers as $managedUser)
              <tr>
                <td><strong>{{ $managedUser->name }}</strong></td>
                <td>{{ $managedUser->email }}</td>
                <td><span class="pill-tag {{ $managedUser->role === 'DSSC IT & Security Admin' ? 'tag-amber' : 'tag-green' }}">{{ $managedUser->role === 'DSSC IT & Security Admin' ? 'Administrator' : 'Campus Engineer' }}</span></td>
                <td><span class="pill-tag {{ $managedUser->is_active ? 'tag-green' : 'tag-red' }}">{{ $managedUser->is_active ? 'Enabled' : 'Disabled' }}</span></td>
                <td>
                  <div class="user-row-actions">
                    <button class="btn-outline-pill" type="button" data-id="{{ $managedUser->id }}" data-name="{{ $managedUser->name }}" data-email="{{ $managedUser->email }}" data-role="{{ $managedUser->role }}" onclick="editManagedUser(this)">Edit</button>
                    @if ((int) ($user['id'] ?? 0) !== $managedUser->id)
                    <button class="btn-outline-pill {{ $managedUser->is_active ? 'user-disable-button' : 'user-enable-button' }}" type="button" data-url="{{ route('dashboard.users.status', $managedUser) }}" data-enabled="{{ $managedUser->is_active ? 'true' : 'false' }}" onclick="toggleManagedUserStatus(this)">{{ $managedUser->is_active ? 'Disable' : 'Enable' }}</button>
                    <button class="btn-outline-pill user-delete-button" type="button" data-url="{{ route('dashboard.users.destroy', $managedUser) }}" onclick="deleteManagedUser(this)">Remove</button>
                    @endif
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="user-access-note"><strong>Access control:</strong> Only enabled system administrators can open this page. Disabled accounts are signed out automatically and cannot sign in until re-enabled.</div>
      </div>
    </section>
    @endif
  </main>
</div>

<!-- PROVISION MODAL -->
<div class="modal-backdrop" id="provisionModal">
  <div class="modal-box">
    <h3 style="font-size:16px; margin-bottom:6px;">Provision New ESP32 Gateway</h3>
    <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:14px;">Register a new building sub-meter node and generate TLS/HMAC credentials.</p>
    <div style="margin-bottom:10px;">
      <label style="font-size:12.5px; font-weight:600;">Station Code</label>
      <input type="text" id="modalCode" class="form-input mono" placeholder="e.g., BLDG-SCI-05" />
    </div>
    <div style="margin-bottom:14px;">
      <label style="font-size:12.5px; font-weight:600;">Campus Building Name</label>
      <input type="text" id="modalName" class="form-input" placeholder="e.g., Science &amp; Laboratory Building" />
    </div>
    <div style="display:flex; justify-content:flex-end; gap:8px;">
      <button class="btn-outline-pill" onclick="closeProvisionModal()">Cancel</button>
      <button class="btn-primary-pill" onclick="confirmAddStation()">Register Station</button>
    </div>
  </div>
</div>

<!-- SUB-METER DETAIL MODAL -->
<div class="modal-backdrop" id="meterDetailModal">
  <div class="modal-box">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px;">
      <div>
        <h3 style="font-size:16px;" id="mdBuildingName">Administration Building</h3>
        <div class="mono" style="font-size:12px; color:var(--text-muted);" id="mdStationCode">BLDG-ADMIN-01 • Modbus Slave ID #1</div>
      </div>
      <span class="pill-tag tag-green" id="mdStatusBadge">Online</span>
    </div>

    <div style="margin-bottom:12px;">
      <div style="display:flex; justify-content:space-between; font-size:11.5px; margin-bottom:5px;">
        <span style="color:var(--text-secondary); font-weight:600;">Sub-Panel Load Utilization (5.0 kW Rated)</span>
        <span class="mono" style="font-weight:700;" id="mdLoadPct">55.3%</span>
      </div>
      <div class="h-track" style="background:#e2e8f0; height:8px;">
        <div id="mdLoadBar" style="height:100%; width:55%; background:linear-gradient(90deg, #2563eb, #10b981); border-radius:999px; transition:width 0.3s ease;"></div>
      </div>
    </div>

    <div class="meter-grid">
      <div class="meter-cell">
        <div class="meter-cell-label">Line Voltage</div>
        <div class="meter-cell-val mono" id="mdVoltage">228.4 V</div>
      </div>
      <div class="meter-cell">
        <div class="meter-cell-label">Load Current</div>
        <div class="meter-cell-val mono" id="mdCurrent">12.6 A</div>
      </div>
      <div class="meter-cell">
        <div class="meter-cell-label">Active Power</div>
        <div class="meter-cell-val mono" id="mdPower">2,765 W</div>
      </div>
      <div class="meter-cell">
        <div class="meter-cell-label">Power Factor</div>
        <div class="meter-cell-val mono" id="mdPf">0.96</div>
      </div>
      <div class="meter-cell">
        <div class="meter-cell-label">Grid Frequency</div>
        <div class="meter-cell-val mono" id="mdFreq">60.0 Hz</div>
      </div>
      <div class="meter-cell">
        <div class="meter-cell-label">Verified Energy</div>
        <div class="meter-cell-val mono" id="mdKwh">418.5 kWh</div>
      </div>
    </div>

    <div style="background:#f8fafc; border:1px solid var(--border-subtle); border-radius:12px; padding:11px 13px; font-size:12px; color:var(--text-secondary); margin-bottom:16px;">
      <div><strong>Cryptographic Session:</strong> TLS 1.3 + AES-128 + HMAC-SHA256</div>
      <div style="margin-top:3px;"><strong>Active Token:</strong> <span class="mono" id="mdToken">dssc_tok_adm_98a1****</span></div>
      <div style="margin-top:3px;"><strong>Computed Period Cost:</strong> <strong style="color:#059669;" id="mdCost">₱4,791.83</strong></div>
    </div>

    <div style="display:flex; justify-content:flex-end;">
      <button class="btn-primary-pill" onclick="closeMeterModal()">Close Inspector</button>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="toast-pill" id="toastPill"></div>

<script>
  // ==================== POST-LOGIN PRELOADER ====================
  window.addEventListener('DOMContentLoaded', () => {
    const overlay = document.getElementById('preloaderOverlay');
    if (overlay) {
      const fillEl = document.getElementById('preloaderFill');
      setTimeout(() => { fillEl.style.width = '45%'; }, 25);
      setTimeout(() => { fillEl.style.width = '90%'; }, 120);
      setTimeout(() => { fillEl.style.width = '100%'; }, 250);
      setTimeout(() => { overlay.classList.add('hidden'); }, 420);
    }
    renderAll();
  });

  // ==================== LIVE CLOCK ====================
  function updateClock() {
    const el = document.getElementById('liveClockPill');
    if (!el) return;
    const now = new Date();
    const datePart = now.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    const timePart = now.toLocaleTimeString('en-GB', { hour12: false });
    el.textContent = `${datePart} • ${timePart} PST`;
  }
  setInterval(updateClock, 1000);
  updateClock();

  // ==================== LARAVEL SESSION STATE SYNC ====================
  let appState = @json($state);
  let streamInterval = null;
  const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  let accessCheckRunning = false;
  let accountAccessRevoked = false;

  async function checkAccountAccess() {
    if (accessCheckRunning || accountAccessRevoked) return;
    accessCheckRunning = true;
    try {
      const response = await fetch("{{ route('dashboard.access-status') }}", {
        headers: { 'Accept': 'application/json' },
        cache: 'no-store'
      });
      if (response.status === 423 || response.status === 401) {
        accountAccessRevoked = true;
        const result = await response.json();
        window.alert(result.message || 'Your session has ended. Please sign in again.');
        window.location.replace("{{ route('login') }}");
      }
    } catch (error) {
      // A temporary network issue should not end the current session.
    } finally {
      accessCheckRunning = false;
    }
  }

  setInterval(checkAccountAccess, 2500);
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) checkAccountAccess();
  });

  function persistState() {
    fetch("{{ route('dashboard.sync') }}", {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      },
      body: JSON.stringify(appState)
    }).catch(() => {});
  }

  function resetDemoState() {
    fetch("{{ route('dashboard.reset') }}", {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrfToken }
    })
      .then(res => res.json())
      .then(data => {
        if (data.state) {
          appState = data.state;
          renderAll();
          showToast('Laravel session telemetry and logs restored to default baseline.');
        }
      });
  }

  // ==================== NAVIGATION & DROPDOWNS ====================
  function switchView(viewId, btn) {
    document.querySelectorAll('.view-section').forEach(s => s.classList.remove('active'));
    const targetView = document.getElementById('view-' + viewId);
    if (!targetView) return;
    targetView.classList.add('active');

    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    if (btn) btn.classList.add('active');

    const titles = {
      reports: 'Reports',
      gateways: 'Gateways',
      security: 'Security Logs',
      analytics: 'Activities',
      guide: 'Get Started',
      settings: 'Settings',
      users: 'User Management'
    };
    document.getElementById('headerTitle').textContent = titles[viewId] || 'Reports';
    closeAllDropdowns();
  }

  function closeAllDropdowns() {
    document.getElementById('downloadMenu').classList.remove('open');
    document.getElementById('notifMenu').classList.remove('open');
  }

  function toggleDownloadMenu() {
    const isOpen = document.getElementById('downloadMenu').classList.contains('open');
    closeAllDropdowns();
    if (!isOpen) document.getElementById('downloadMenu').classList.add('open');
  }

  function toggleNotifMenu() {
    const isOpen = document.getElementById('notifMenu').classList.contains('open');
    closeAllDropdowns();
    if (!isOpen) {
      document.getElementById('notifMenu').classList.add('open');
      document.getElementById('notifCountBadge').style.display = 'none';
    }
  }

  function showToast(msg) {
    const t = document.getElementById('toastPill');
    t.textContent = msg;
    t.style.display = 'block';
    clearTimeout(t._timer);
    t._timer = setTimeout(() => { t.style.display = 'none'; }, 3800);
  }

  function updateQuickTariff(rawVal) {
    const val = parseFloat(rawVal);
    if (!isNaN(val) && val > 0) {
      appState.ratePerKwh = val;
      document.getElementById('settingsRateInput').value = val;
      persistState();
      renderAll();
      showToast(`Utility tariff updated to ₱${appState.ratePerKwh.toFixed(2)} / kWh.`);
    }
  }

  function saveSettings() {
    const val = parseFloat(document.getElementById('settingsRateInput').value);
    if (!isNaN(val) && val > 0) {
      updateQuickTariff(val);
    }
  }

  // ==================== USER MANAGEMENT ====================
  const userAccountForm = document.getElementById('userAccountForm');
  const userUpdateUrlTemplate = @json(route('dashboard.users.update', ['managedUser' => '__USER__']));

  function resetUserForm() {
    if (!userAccountForm) return;
    userAccountForm.reset();
    document.getElementById('managedUserId').value = '';
    document.getElementById('managedUserPassword').required = false;
    document.getElementById('userPasswordHint').textContent = 'A password is required when creating an account.';
    document.getElementById('userSubmitButton').textContent = 'Add User';
    document.getElementById('cancelUserEdit').style.display = 'none';
  }

  function editManagedUser(button) {
    document.getElementById('managedUserId').value = button.dataset.id;
    document.getElementById('managedUserName').value = button.dataset.name;
    document.getElementById('managedUserEmail').value = button.dataset.email;
    document.getElementById('managedUserRole').value = button.dataset.role;
    document.getElementById('managedUserPassword').value = '';
    document.getElementById('managedUserPassword').required = false;
    document.getElementById('userPasswordHint').textContent = 'Leave the password blank to keep the current one.';
    document.getElementById('userSubmitButton').textContent = 'Save Changes';
    document.getElementById('cancelUserEdit').style.display = 'inline-flex';
    document.getElementById('managedUserName').focus();
  }

  if (userAccountForm) {
    userAccountForm.addEventListener('submit', async (event) => {
      event.preventDefault();
      const userId = document.getElementById('managedUserId').value;
      const payload = {
        name: document.getElementById('managedUserName').value.trim(),
        email: document.getElementById('managedUserEmail').value.trim(),
        role: document.getElementById('managedUserRole').value,
        password: document.getElementById('managedUserPassword').value
      };
      if (!payload.password) delete payload.password;

      const response = await fetch(userId ? userUpdateUrlTemplate.replace('__USER__', userId) : "{{ route('dashboard.users.store') }}", {
        method: userId ? 'PUT' : 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify(payload)
      });
      const result = await response.json();
      if (!response.ok) {
        const validationMessage = result.errors ? Object.values(result.errors).flat()[0] : null;
        showToast(validationMessage || result.message || 'Unable to save this account.');
        return;
      }
      window.location.reload();
    });
  }

  async function deleteManagedUser(button) {
    if (!window.confirm('Remove this user account? They will no longer be able to sign in.')) return;
    const response = await fetch(button.dataset.url, {
      method: 'DELETE',
      headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
    });
    const result = await response.json();
    if (!response.ok) {
      showToast(result.message || 'Unable to remove this account.');
      return;
    }
    window.location.reload();
  }

  async function toggleManagedUserStatus(button) {
    const currentlyEnabled = button.dataset.enabled === 'true';
    const nextEnabled = !currentlyEnabled;
    const action = nextEnabled ? 'enable' : 'disable';
    if (!window.confirm(`Are you sure you want to ${action} this account?`)) return;

    const response = await fetch(button.dataset.url, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
      body: JSON.stringify({ is_active: nextEnabled })
    });
    const result = await response.json();
    if (!response.ok) {
      showToast(result.message || `Unable to ${action} this account.`);
      return;
    }
    showToast(result.message);
    window.location.reload();
  }

  // ==================== PIPELINE VISUALIZER ====================
  function updatePipelineStages(mode, labelText) {
    const ids = ['stageTls', 'stageAes', 'stageHmac', 'stageNonce', 'stageMl'];
    ids.forEach(id => document.getElementById(id).classList.remove('alert'));

    const mlStage = document.getElementById('stageMl');
    if (mode === 'Normal') {
      mlStage.textContent = `5. ML: ${labelText}`;
      return;
    }

    mlStage.classList.add('alert');
    mlStage.textContent = `5. ML: ${labelText}`;

    if (mode === 'FDIA' || mode === 'Spoofing') {
      document.getElementById('stageHmac').classList.add('alert');
    } else if (mode === 'Replay') {
      document.getElementById('stageNonce').classList.add('alert');
    }
  }

  // ==================== FILTERS & RENDERING ====================
  function syncBuildingFilterDropdown() {
    const sel = document.getElementById('filterBuilding');
    const currentVal = sel.value;
    sel.innerHTML = '<option value="ALL">All Stations</option>' +
      appState.stations.map(s => `<option value="${s.code}">${s.name}</option>`).join('');
    if ([...sel.options].some(o => o.value === currentVal)) {
      sel.value = currentVal;
    }
  }

  function getFilteredStations() {
    const bldg = document.getElementById('filterBuilding').value;
    if (bldg === 'ALL') return appState.stations;
    return appState.stations.filter(s => s.code === bldg);
  }

  function applyFilters() {
    renderKPIs();
    renderPillChart();
  }

  function renderKPIs() {
    const mult = parseInt(document.getElementById('filterTimeframe').value, 10) || 1;
    const scale = mult === 30 ? 1 : (mult === 7 ? 0.25 : 0.04);
    const list = getFilteredStations();

    const online = list.filter(s => s.status === 'Online').length;
    const totalKwh = list.reduce((acc, s) => acc + parseFloat(s.kwh), 0) * scale;
    const totalCost = totalKwh * appState.ratePerKwh;
    const avgPf = Math.round(list.reduce((acc, s) => acc + parseInt(s.pf, 10), 0) / list.length);

    document.getElementById('kpiGateways').innerHTML = `${online}<span class="muted-denom">/${list.length}</span>`;
    document.getElementById('kpiKwh').innerHTML = `${totalKwh.toLocaleString('en-US', { maximumFractionDigits: 1 })} <span class="muted-denom">kWh</span>`;
    document.getElementById('kpiQuarantinedNote').textContent = `${parseFloat(appState.quarantinedKwh).toFixed(1)} kWh fake data blocked`;
    document.getElementById('kpiCost').textContent = `₱${Math.round(totalCost).toLocaleString('en-US')}`;
    document.getElementById('kpiCostRateSub').textContent = `@ ₱${parseFloat(appState.ratePerKwh).toFixed(2)} / kWh`;
    document.getElementById('latencyBadge').textContent = `Inference Latency: ${11 + Math.floor(Math.random() * 6)} ms • Tariff: ₱${parseFloat(appState.ratePerKwh).toFixed(2)}/kWh`;
    document.getElementById('kpiPf').textContent = `${avgPf}%`;
    document.getElementById('kpiBlocked').textContent = `+${appState.securityLogs.length}`;
    document.getElementById('sidebarBadge').textContent = appState.securityLogs.length;
  }

  function renderPillChart() {
    const mode = document.getElementById('chartModeSelect').value;
    const container = document.getElementById('pillBarsContainer');
    const yAxis = document.getElementById('chartYAxis');

    let items = [];
    let maxVal = 600;

    if (mode === 'month') {
      items = appState.monthlySeries;
      maxVal = 600;
      yAxis.innerHTML = '<span>600</span><span>450</span><span>300</span><span>150</span><span>0</span>';
    } else {
      items = appState.stations.map(s => ({ label: s.short.toUpperCase(), val: Math.round(s.kwh) }));
      maxVal = 700;
      yAxis.innerHTML = '<span>700</span><span>525</span><span>350</span><span>175</span><span>0</span>';
    }

    container.innerHTML = items.map(item => {
      const pct = Math.min(100, Math.max(8, Math.round((item.val / maxVal) * 100)));
      const pesoEst = Math.round(item.val * appState.ratePerKwh).toLocaleString('en-US');
      return `
        <div class="bar-col">
          <div class="bar-track">
            <div class="bar-tooltip mono">${item.val} kWh<br/>₱${pesoEst}</div>
            <div class="bar-fill" style="height: ${pct}%;"></div>
          </div>
          <span class="bar-label">${item.label}</span>
        </div>
      `;
    }).join('');
  }

  function renderProgressCards() {
    const attackEl = document.getElementById('attackProgressList');
    attackEl.innerHTML = appState.attackStats.map(a => `
      <div class="progress-item">
        <div class="item-thumb thumb-red">${a.icon}</div>
        <div class="progress-info">
          <div class="progress-name">${a.name}</div>
          <div class="progress-bar-row">
            <div class="h-track red-track">
              <div class="h-fill-red" style="width: ${a.rate}%;"></div>
            </div>
            <div class="progress-stat">${a.rate}% <span>Blocked</span></div>
          </div>
        </div>
      </div>
    `).join('');

    const effEl = document.getElementById('efficiencyProgressList');
    effEl.innerHTML = appState.stations.slice(0, 3).map(s => `
      <div class="progress-item">
        <div class="item-thumb thumb-green">🏢</div>
        <div class="progress-info">
          <div class="progress-name">${s.name}</div>
          <div class="progress-bar-row">
            <div class="h-track green-track">
              <div class="h-fill-green" style="width: ${s.pf}%;"></div>
            </div>
            <div class="progress-stat">${s.pf}% <span>Optimal</span></div>
          </div>
        </div>
      </div>
    `).join('');
  }

  function renderLeaderboards() {
    const gwEl = document.getElementById('gatewayLeaderboard');
    gwEl.innerHTML = appState.stations.map((s, i) => `
      <div class="lb-row" onclick="openMeterModal(${i})">
        <div class="lb-avatar" style="background:${s.color};">${s.short.slice(0, 2).toUpperCase()}</div>
        <div class="lb-meta">
          <div class="lb-name">${s.code}</div>
          <div class="lb-sub">${parseFloat(s.voltage).toFixed(1)} V • ${Number(s.power).toLocaleString()} W • ${s.status}</div>
        </div>
        <div class="lb-rank">
          <span>${i + 1}</span>
          <span class="${s.trend === 'up' ? 'tri-up' : 'tri-down'}">${s.trend === 'up' ? '▲' : '▼'}</span>
        </div>
      </div>
    `).join('');

    const sortedBuildings = [...appState.stations]
      .map((s, origIdx) => ({ ...s, origIdx }))
      .sort((a, b) => b.kwh - a.kwh);

    const bldgEl = document.getElementById('buildingLeaderboard');
    bldgEl.innerHTML = sortedBuildings.map((s, i) => `
      <div class="lb-row" onclick="openMeterModal(${s.origIdx})">
        <div class="lb-avatar" style="background:${s.color};">${i + 1}</div>
        <div class="lb-meta">
          <div class="lb-name">${s.name}</div>
          <div class="lb-sub">${parseFloat(s.kwh).toFixed(1)} kWh • ₱${(s.kwh * appState.ratePerKwh).toLocaleString('en-US', { maximumFractionDigits: 0 })}</div>
        </div>
        <div class="lb-rank">
          <span>${i + 1}</span>
          <span class="${i < 2 ? 'tri-up' : 'tri-down'}">${i < 2 ? '▲' : '▼'}</span>
        </div>
      </div>
    `).join('');
  }

  function renderSecondaryTables() {
    document.getElementById('gatewayCardsGrid').innerHTML = appState.stations.map((s, idx) => `
      <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
          <div>
            <div style="font-weight:700; font-size:14.5px;">${s.name}</div>
            <div class="mono" style="font-size:11.5px; color:var(--text-muted);">${s.code} • Token: ${s.token}****</div>
          </div>
          <span class="pill-tag ${s.status === 'Online' ? 'tag-green' : 'tag-amber'}">${s.status}</span>
        </div>
        <div style="font-size:12.5px; color:var(--text-secondary); margin-bottom:12px;">
          Voltage: <strong>${parseFloat(s.voltage).toFixed(1)} V</strong> • Current: <strong>${parseFloat(s.current).toFixed(1)} A</strong> • Flash Buffer: <strong>${s.buffer} pkts</strong>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
          <button class="btn-outline-pill" onclick="openMeterModal(${idx})">Inspect Meter</button>
          <button class="btn-outline-pill" onclick="syncBuffer(${idx})" ${s.buffer === 0 ? 'disabled' : ''}>Sync Buffer (${s.buffer})</button>
          <button class="btn-outline-pill" onclick="rotateToken(${idx})">Rotate Token</button>
        </div>
      </div>
    `).join('');

    document.getElementById('securityLogsTable').innerHTML = appState.securityLogs.map(l => `
      <tr>
        <td class="mono" style="font-size:12px;">${l.ts}</td>
        <td class="mono"><strong>${l.station}</strong></td>
        <td class="mono">${l.ip}</td>
        <td><span class="pill-tag tag-red">${l.type}</span></td>
        <td><strong>${l.conf}</strong></td>
        <td>${l.detail}</td>
        <td><span class="pill-tag tag-amber mono" style="font-size:11px;">${l.action}</span></td>
      </tr>
    `).join('');

    const ranked = [...appState.stations].sort((a, b) => b.kwh - a.kwh);
    document.getElementById('analyticsRateBadge').textContent = `Rate: ₱${parseFloat(appState.ratePerKwh).toFixed(2)} / kWh`;
    document.getElementById('analyticsBreakdownTable').innerHTML = ranked.map((s, i) => `
      <tr>
        <td><strong>#${i + 1}</strong></td>
        <td>${s.name}</td>
        <td class="mono">${s.code}</td>
        <td>${parseFloat(s.voltage).toFixed(1)} V</td>
        <td>${parseFloat(s.current).toFixed(1)} A</td>
        <td>${Number(s.power).toLocaleString()} W</td>
        <td><strong>${parseFloat(s.kwh).toFixed(2)} kWh</strong></td>
        <td><strong style="color:#059669;">₱${(s.kwh * appState.ratePerKwh).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</strong></td>
      </tr>
    `).join('');
  }

  function renderAll() {
    syncBuildingFilterDropdown();
    document.getElementById('settingsRateInput').value = appState.ratePerKwh;
    document.getElementById('quickTariffInput').value = appState.ratePerKwh;
    renderKPIs();
    renderPillChart();
    renderProgressCards();
    renderLeaderboards();
    renderSecondaryTables();
  }

  // ==================== SUB-METER INSPECTOR MODAL ====================
  function openMeterModal(idx) {
    const s = appState.stations[idx];
    if (!s) return;
    document.getElementById('mdBuildingName').textContent = s.name;
    document.getElementById('mdStationCode').textContent = `${s.code} • Modbus RTU Slave #${idx + 1}`;
    const badge = document.getElementById('mdStatusBadge');
    badge.textContent = s.status;
    badge.className = `pill-tag ${s.status === 'Online' ? 'tag-green' : 'tag-amber'}`;

    const loadPct = Math.min(100, Math.round((s.power / 5000) * 100));
    document.getElementById('mdLoadPct').textContent = `${loadPct}% (${(s.power / 1000).toFixed(2)} kW)`;
    document.getElementById('mdLoadBar').style.width = `${loadPct}%`;

    document.getElementById('mdVoltage').textContent = `${parseFloat(s.voltage).toFixed(1)} V`;
    document.getElementById('mdCurrent').textContent = `${parseFloat(s.current).toFixed(1)} A`;
    document.getElementById('mdPower').textContent = `${Number(s.power).toLocaleString()} W`;
    document.getElementById('mdPf').textContent = (s.pf / 100).toFixed(2);
    document.getElementById('mdFreq').textContent = `${parseFloat(s.freq || 60.0).toFixed(2)} Hz`;
    document.getElementById('mdKwh').textContent = `${parseFloat(s.kwh).toFixed(2)} kWh`;
    document.getElementById('mdToken').textContent = `${s.token}****`;
    document.getElementById('mdCost').textContent = `₱${(s.kwh * appState.ratePerKwh).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    document.getElementById('meterDetailModal').classList.add('open');
  }

  function closeMeterModal() {
    document.getElementById('meterDetailModal').classList.remove('open');
  }

  // ==================== SIMULATION & ACTIONS ====================
  function simulateEvent(type) {
    const st = appState.stations[Math.floor(Math.random() * appState.stations.length)];
    const statusEl = document.getElementById('packetStatusText');
    const nowStr = new Date().toISOString().replace('T', ' ').substring(0, 19);

    if (type === 'Normal') {
      st.voltage = +(228.0 + (Math.random() * 1.4 - 0.7)).toFixed(1);
      st.current = +(parseFloat(st.current) + (Math.random() * 0.8 - 0.3)).toFixed(1);
      st.power = Math.round(st.voltage * st.current * (st.pf / 100));
      const addKwh = +((st.power / 1000) * 0.15).toFixed(2);
      st.kwh = +(parseFloat(st.kwh) + addKwh).toFixed(2);
      appState.monthlySeries[appState.monthlySeries.length - 1].val = Math.min(600, appState.monthlySeries[appState.monthlySeries.length - 1].val + 4);

      updatePipelineStages('Normal', 'Normal (99.5%)');
      statusEl.textContent = `[${st.code}] V=${st.voltage}V | I=${st.current}A | +${addKwh} kWh ➔ Verified & Committed`;
      persistState();
      renderAll();
      return;
    }

    const actions = {
      FDIA: { detail: 'Injected +42.5 kWh tamper spike & voltage mismatch', act: 'QUARANTINE_PAYLOAD', idx: 0, fakeKwh: 42.5 },
      Replay: { detail: 'Re-sent captured packet with duplicate nonce', act: 'DROP_DUPLICATE_NONCE', idx: 1, fakeKwh: 0 },
      DoS: { detail: '215 requests/min exceeded gateway rate limit', act: 'RATE_LIMIT_AND_BLOCK_IP', idx: 2, fakeKwh: 0 },
      Spoofing: { detail: 'Invalid Bearer token & forged HMAC-SHA256', act: 'DENY_AND_REVOKE_TOKEN', idx: 2, fakeKwh: 0 }
    };

    const info = actions[type];
    appState.attackStats[info.idx].count += 1;
    appState.quarantinedKwh = +(parseFloat(appState.quarantinedKwh) + info.fakeKwh).toFixed(1);

    appState.securityLogs.unshift({
      ts: nowStr,
      station: st.code,
      ip: '192.168.10.' + (110 + Math.floor(Math.random() * 90)),
      type: type,
      conf: '99.4%',
      detail: info.detail,
      action: info.act
    });

    const notifList = document.getElementById('notifListContainer');
    const item = document.createElement('div');
    item.className = 'notif-item';
    item.innerHTML = `<strong style="color:#dc2626;">${type} Blocked (${st.code}):</strong> ${info.act}`;
    notifList.prepend(item);
    const badge = document.getElementById('notifCountBadge');
    badge.style.display = 'flex';
    badge.textContent = notifList.children.length;

    updatePipelineStages(type, `${type} (99.4%)`);
    statusEl.textContent = `ALERT [${st.code}] ML Classified: ${type} (99.4%) ➔ Executed ${info.act}`;
    persistState();
    renderAll();
    showToast(`Blocked ${type} attack on ${st.code} (${info.act})`);
  }

  function toggleStream() {
    const btn = document.getElementById('streamBtn');
    if (streamInterval) {
      clearInterval(streamInterval);
      streamInterval = null;
      btn.classList.remove('active-stream');
      btn.textContent = 'Auto-Poll (5s)';
    } else {
      simulateEvent('Normal');
      streamInterval = setInterval(() => simulateEvent('Normal'), 5000);
      btn.classList.add('active-stream');
      btn.textContent = 'Polling Live...';
      showToast('Live 5-second ESP32 sub-meter polling active.');
    }
  }

  function syncBuffer(idx) {
    const st = appState.stations[idx];
    st.kwh = +(parseFloat(st.kwh) + st.buffer * 0.15).toFixed(2);
    st.buffer = 0;
    st.status = 'Online';
    persistState();
    renderAll();
    showToast(`Flushed LittleFS offline buffer for ${st.code}.`);
  }

  function rotateToken(idx) {
    const st = appState.stations[idx];
    st.token = 'dssc_tok_' + Math.random().toString(16).substring(2, 6);
    persistState();
    renderSecondaryTables();
    showToast(`Rotated API token & HMAC secret for ${st.code}.`);
  }

  function openProvisionModal() {
    document.getElementById('provisionModal').classList.add('open');
  }

  function closeProvisionModal() {
    document.getElementById('provisionModal').classList.remove('open');
  }

  function confirmAddStation() {
    const code = document.getElementById('modalCode').value.trim().toUpperCase();
    const name = document.getElementById('modalName').value.trim();
    if (!code || !name) return;

    appState.stations.push({
      code,
      name,
      short: code.split('-')[1] || 'New',
      voltage: 228.5,
      current: 8.2,
      power: 1800,
      pf: 95,
      freq: 60.0,
      kwh: 150.0,
      status: 'Online',
      buffer: 0,
      token: 'dssc_tok_' + Math.random().toString(16).substring(2, 6),
      color: '#0ea5e9',
      trend: 'up'
    });

    document.getElementById('modalCode').value = '';
    document.getElementById('modalName').value = '';
    closeProvisionModal();
    persistState();
    renderAll();
    showToast(`Provisioned gateway ${code} (${name}).`);
  }

  // ==================== CSV EXPORTS ====================
  function downloadCSV(filename, rows) {
    const csv = rows.map(r => r.map(v => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\n');
    const a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
    a.download = filename;
    a.click();
    closeAllDropdowns();
  }

  function exportConsumptionCSV() {
    downloadCSV('DSSC_Verified_Consumption.csv', [
      ['Station Code', 'Building', 'Voltage (V)', 'Current (A)', 'Power (W)', 'Verified kWh', 'Rate (PHP/kWh)', 'Cost (PHP)'],
      ...appState.stations.map(s => [s.code, s.name, s.voltage, s.current, s.power, parseFloat(s.kwh).toFixed(2), appState.ratePerKwh, (s.kwh * appState.ratePerKwh).toFixed(2)])
    ]);
  }

  function exportSecurityCSV() {
    downloadCSV('DSSC_Security_Logs.csv', [
      ['Timestamp', 'Station', 'Source IP', 'Attack Type', 'Confidence', 'Anomaly Detail', 'Automated Action'],
      ...appState.securityLogs.map(l => [l.ts, l.station, l.ip, l.type, l.conf, l.detail, l.action])
    ]);
  }
</script>
</body>
</html>
