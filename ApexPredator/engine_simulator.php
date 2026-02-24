<?php
// Start the session to manage login state (for the Navbar)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Apex Predator Engine Simulator</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  
  <link href="https://fonts.googleapis.com/css2?family=Teko:wght@300;400;500;600;700&family=Rajdhani:wght@300;400;500;600;700&family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="Assets/css/engine_v2.css">

  <style>
      /* --- NAVBAR & FOOTER STYLES (Matches index.php) --- */
      :root {
          --primary-color: #e63946; 
          --dark-bg: #111111;
      }

      body { 
          font-family: 'Rajdhani', sans-serif; 
          background-color: var(--dark-bg); 
          color: #eee;
          min-height: 100vh;
          display: flex;
          flex-direction: column;
          padding-top: 76px; /* Space for fixed navbar */
      }

      /* Navbar Styling */
      .navbar {
          background-color: rgba(17, 17, 17, 0.95) !important;
          backdrop-filter: blur(10px);
          border-bottom: 2px solid var(--primary-color);
          z-index: 1000;
      }
      .navbar-brand {
          font-family: 'Teko', sans-serif;
          font-size: 2.2rem;
          text-transform: uppercase;
          color: white !important;
      }
      .navbar-brand span { color: var(--primary-color); }
      .nav-link {
          font-weight: 600;
          text-transform: uppercase;
          margin-left: 20px;
          color: #ccc !important;
      }
      .nav-link:hover, .nav-link.active { color: white !important; }

      /* Footer Styling */
      footer {
          background-color: #0a0a0a;
          color: #888;
          padding: 1rem 0;
          margin-top: auto;
          border-top: 1px solid #333;
          font-size: 0.9rem;
      }

      /* Ensure Simulator fits in the flex container */
      .sim-main {
          flex-grow: 1;
          padding: 20px;
      }
  </style>
</head>

<body class="sim-body">

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-flag-checkered"></i> Apex<span>Predator</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="all_products.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="maintenance.php">Maintenance</a></li>
                <li class="nav-item"><a class="nav-link active" href="simulator.php"><i class="fas fa-cube me-1"></i>Simulator</a></li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="view_cart.php">Cart</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="sim-main container-fluid">
  <div class="row g-3">

    <div class="col-auto sim-nav">
      <button class="sim-nav-btn active" data-section="engine"><i class="bi bi-gear-wide-connected"></i><span>Engine</span></button>
      <button class="sim-nav-btn" data-section="internals"><i class="bi bi-nut"></i><span>Internals</span></button>
      <button class="sim-nav-btn" data-section="fuel"><i class="bi bi-fuel-pump"></i><span>Fuel</span></button>
      <button class="sim-nav-btn" data-section="drivetrain"><i class="bi bi-car-front-fill"></i><span>Drivetrain</span></button>
      <button class="sim-nav-btn" data-section="testing"><i class="bi bi-speedometer2"></i><span>Testing</span></button>
    </div>

    <div class="col sim-center">
      <div class="sim-preview-box" style="position: relative; overflow: hidden; border-radius: 20px; margin-bottom: 1.2rem; min-height: 520px; background: radial-gradient(circle at 18% 10%, #2a62ff 0%, rgba(0,0,0,0) 55%), linear-gradient(135deg, #020716 0%, #020c1f 45%, #000812 100%); box-shadow: inset 0 0 120px rgba(0,0,0,0.65);">
        
        <div class="sim-preview-overlay"></div>
        <div class="sim-preview-title" style="position: absolute; top: 25px; left: 25px; z-index: 5; color: #f7fbff; font-size: 1rem; text-transform: uppercase; letter-spacing: 0.12em;">
            <i class="bi bi-fire" style="color: #ffdb6f;"></i> New Motor Project
        </div>

        <div class="sim-preview-actions" style="position: absolute; top: 20px; right: 20px; left: auto !important; z-index: 100; display: flex; gap: 10px;">
          <button class="preview-btn" type="button" id="btnExplode" style="background: rgba(0,10,25,0.6); border: 1px solid rgba(255,255,255,0.15); color: #eaf4ff; padding: 8px 14px; border-radius: 8px; backdrop-filter: blur(4px); cursor: pointer; display: flex; align-items: center; gap: 6px;"><i class="bi bi-bounding-box-circles" style="color: #35e2ff;"></i> Explode</button>
          <button class="preview-btn" type="button" id="btnRotate" style="background: rgba(0,10,25,0.6); border: 1px solid rgba(255,255,255,0.15); color: #eaf4ff; padding: 8px 14px; border-radius: 8px; backdrop-filter: blur(4px); cursor: pointer; display: flex; align-items: center; gap: 6px;"><i class="bi bi-arrow-repeat" style="color: #35e2ff;"></i> Rotate</button>
          <button class="preview-btn" type="button" id="btnReset" style="background: rgba(0,10,25,0.6); border: 1px solid rgba(255,255,255,0.15); color: #eaf4ff; padding: 8px 14px; border-radius: 8px; backdrop-filter: blur(4px); cursor: pointer; display: flex; align-items: center; gap: 6px;"><i class="bi bi-arrow-counterclockwise" style="color: #35e2ff;"></i> Reset</button>
        </div>

        <div class="sim-preview-2d" id="preview2d">
          <div class="engine-stage" id="engineStage">
            <div id="enginePreview" class="engine-svg-container"></div> 
            <div class="engine-floor"></div>
            <div class="engine-iso" id="engineIso">
              <div class="engine-head"><div class="head-ribs"></div><div class="head-bolts"></div></div>
              <div class="engine-block">
                <div class="block-vents"></div><div class="block-bolts"></div>
                <div class="cylinders">
                  <div class="cyl-hole"></div><div class="cyl-hole"></div><div class="cyl-hole"></div><div class="cyl-hole"></div>
                </div>
                <div class="pistons" id="pistons">
                  <div class="piston p1"><div class="cap"></div><div class="rod"></div></div>
                  <div class="piston p2"><div class="cap"></div><div class="rod"></div></div>
                  <div class="piston p3"><div class="cap"></div><div class="rod"></div></div>
                  <div class="piston p4"><div class="cap"></div><div class="rod"></div></div>
                </div>
              </div>
              <div class="engine-intake"></div>
              <div class="engine-turbo" id="visualTurbo"><div class="turbo-core"></div><div class="turbo-ring"></div></div>
              <div class="engine-shadow"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="sim-control-card sim-panel active-panel" id="panel-engine">
        <h2 class="control-title"><i class="bi bi-gear"></i> Engine Block</h2>
        <div class="row g-4">
          <div class="col-md-6">
            <label class="sim-label">
              Engine Layout
              <span class="sim-info" data-bs-toggle="tooltip" title="Affects balance and packaging size." style="margin-left:5px; opacity:0.6; cursor:help;">ⓘ</span>
            </label>
            <select id="engineType" class="form-select sim-input">
              <option value="inline4">Inline-4</option>
              <option value="boxer6">Boxer-6</option>
              <option value="v8">V8</option>
              <option value="v12">V12</option>
              <option value="w16">W16</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="sim-label">
              Block Material
              <span class="sim-info" data-bs-toggle="tooltip" title="Iron handles boost better, Aluminium is lighter." style="margin-left:5px; opacity:0.6; cursor:help;">ⓘ</span>
            </label>
            <select id="engineMaterial" class="form-select sim-input">
              <option value="aluminium">Aluminium</option>
              <option value="iron">Cast Iron</option>
            </select>
          </div>
          <div class="col-md-12">
            <label class="sim-label">
              Displacement (L)
              <span class="sim-info" data-bs-toggle="tooltip" title="Determines Road Tax and base torque." style="margin-left:5px; opacity:0.6; cursor:help;">ⓘ</span>
            </label>
            <div class="d-flex justify-content-between text-secondary small mb-1">
                <span id="dispMinLabel">1.0 L</span>
                <span id="dispValueLabel">2.0 L</span>
                <span id="dispMaxLabel">3.0 L</span>
            </div>
            <input id="displacement" type="range" min="1.0" max="3.0" step="0.1" class="form-range sim-slider" value="2.0">
          </div>
        </div>
      </div>

      <div class="sim-control-card sim-panel hidden" id="panel-internals">
        <h2 class="control-title"><i class="bi bi-nut"></i> Internal Components</h2>
        <div class="row g-4">
          <div class="col-md-6">
            <label class="sim-label">
              Pistons
              <span class="sim-info" data-bs-toggle="tooltip" title="Forged pistons are required for high boost levels." style="margin-left:5px; opacity:0.6; cursor:help;">ⓘ</span>
            </label>
            <select id="pistonType" class="form-select sim-input">
              <option value="stock">Cast Aluminium (OEM)</option>
              <option value="hypereutectic">Hypereutectic</option>
              <option value="forged">Forged Aluminium</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="sim-label">
              Connecting Rods
              <span class="sim-info" data-bs-toggle="tooltip" title="Stronger rods prevent engine failure at high RPM." style="margin-left:5px; opacity:0.6; cursor:help;">ⓘ</span>
            </label>
            <select id="conrodType" class="form-select sim-input">
              <option value="stock">Stock Steel</option>
              <option value="forged">Forged H-Beam</option>
              <option value="titanium">Titanium Alloy</option>
            </select>
          </div>
          <div class="col-md-12">
            <label class="sim-label">
              RPM Limit
              <span class="sim-info" data-bs-toggle="tooltip" title="Max engine speed." style="margin-left:5px; opacity:0.6; cursor:help;">ⓘ</span>
            </label>
            <div class="d-flex justify-content-between text-secondary small mb-1"><span>5000</span><span id="rpmLimitLabel">7000 rpm</span><span>10000</span></div>
            <input id="rpmLimit" type="range" class="form-range sim-slider" min="5000" max="10000" step="100" value="7000">
          </div>
        </div>
      </div>

      <div class="sim-control-card sim-panel hidden" id="panel-fuel">
        <h2 class="control-title"><i class="bi bi-fuel-pump"></i> Induction & Fuel</h2>
        <div class="row g-4">
          <div class="col-md-6">
            <label class="sim-label">Aspiration</label>
            <select id="inductionType" class="form-select sim-input">
              <option value="na">Naturally Aspirated</option>
              <option value="turbo">Single Turbocharger</option>
              <option value="twin_turbo">Twin Turbochargers</option>
              <option value="quad_turbo">Quad Turbochargers (W16/V12)</option>
              <option value="supercharger">Supercharger (Roots/Screw)</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="sim-label">Boost Pressure (PSI)</label>
            <div class="d-flex justify-content-between text-secondary small mb-1"><span>0</span><span id="boostLabel">0 psi</span><span>30</span></div>
            <input id="boostLevel" type="range" class="form-range sim-slider" min="0" max="30" step="1" value="0" disabled>
          </div>
          <div class="col-md-6">
            <label class="sim-label">
              Fuel Type
              <span class="sim-info" data-bs-toggle="tooltip" title="RON95/97 are pump fuels. E85 is imported race fuel." style="margin-left:5px; opacity:0.6; cursor:help;">ⓘ</span>
            </label>
            <select id="fuelType" class="form-select sim-input">
              <option value="95">RON 95 (Standard Pump)</option>
              <option value="97">RON 97 (Premium Pump)</option>
              <option value="100">RON 100 (Petron Blaze 100)</option>
              <option value="e85">E85 (Imported Race Drum)</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="sim-label">Fuel System</label>
            <select id="fuelSystem" class="form-select sim-input">
              <option value="stock">Standard Injection</option>
              <option value="gdi">Direct Injection</option>
            </select>
          </div>
        </div>
      </div>

      <div class="sim-control-card sim-panel hidden" id="panel-drivetrain">
        <h2 class="control-title"><i class="bi bi-car-front-fill"></i> Transmission & Drive</h2>
        <div class="row g-4">
          <div class="col-md-6">
             <label class="sim-label">Drive Wheels</label>
             <select id="driveType" class="form-select sim-input">
               <option value="fwd">Front Wheel Drive (FWD)</option>
               <option value="rwd">Rear Wheel Drive (RWD)</option>
               <option value="awd">All Wheel Drive (AWD)</option>
             </select>
          </div>
          <div class="col-md-6">
             <label class="sim-label">Transmission</label>
             <select id="transType" class="form-select sim-input">
               <option value="manual">Manual 6-Speed</option>
               <option value="auto">Automatic (Torque Converter)</option>
               <option value="cvt">CVT (Continuously Variable)</option>
               <option value="dct">Dual Clutch (DCT)</option>
               <option value="seq">Sequential Dogbox (Race)</option>
             </select>
          </div>
        </div>
      </div>

      <div class="sim-control-card sim-panel hidden" id="panel-testing">
        <h2 class="control-title"><i class="bi bi-speedometer2"></i> Performance Testing</h2>
        <div class="row g-4 align-items-center">
            <div class="col-md-4">
                <button id="btnRunDyno" class="btn btn-primary w-100 py-3 fw-bold" style="background: linear-gradient(135deg, #2a62ff, #00c6ff); border:none;">
                    RUN TEST & INVOICE
                </button>
            </div>
            <div class="col-md-8">
                <div class="p-3" style="background: rgba(0,0,0,0.3); border-radius: 12px; border: 1px solid rgba(255,255,255,0.08);">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-secondary">0-100 km/h:</span>
                        <span id="result0100" class="fw-bold text-white">--</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-secondary">Top Speed:</span>
                        <span id="resultTopSpeed" class="fw-bold text-white">--</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary" style="color:#ffdb6f">Road Tax (MY):</span>
                        <span id="resultTax" class="fw-bold" style="color:#ffdb6f">--</span>
                    </div>

                    <div id="dynoReport" class="mt-3 border-top border-secondary pt-3" style="display:none;">
                        </div>

                </div>
            </div>
        </div>
      </div>

    </div>

    <div class="col-12 col-lg-3 sim-spec-card">
      <h3 class="spec-title"><i class="bi bi-meter"></i> Specifications</h3>
      
      <div class="d-flex gap-2 mb-3">
        <span id="specUsagePill" class="spec-pill pill-usage-default">Street</span>
        <span id="specRiskPill" class="spec-pill pill-risk-safe">Safe</span>
      </div>

      <div class="spec-row"><div class="d-flex justify-content-between"><div class="spec-label">Power</div><div class="spec-value"><span id="specPower">0</span> hp</div></div><div class="spec-bar"><div id="barPower" class="spec-bar-fill"></div></div></div>
      <div class="spec-row"><div class="d-flex justify-content-between"><div class="spec-label">Torque</div><div class="spec-value"><span id="specTorque">0</span> Nm</div></div><div class="spec-bar"><div id="barTorque" class="spec-bar-fill"></div></div></div>
      <div class="spec-row"><div class="d-flex justify-content-between"><div class="spec-label">Reliability</div><div class="spec-value"><span id="specReliability">0</span>%</div></div><div class="spec-bar"><div id="barReliability" class="spec-bar-fill"></div></div></div>
      <div class="spec-row"><div class="d-flex justify-content-between"><div class="spec-label">Fuel Use</div><div class="spec-value"><span id="specFuel">0</span> L/100km</div></div><div class="spec-bar"><div id="barFuel" class="spec-bar-fill fuel"></div></div></div>
      <div class="spec-row"><div class="d-flex justify-content-between"><div class="spec-label">Weight</div><div class="spec-value"><span id="specWeight">0</span> kg</div></div><div class="spec-bar"><div id="barWeight" class="spec-bar-fill weight"></div></div></div>
    </div>
  </div>
</div>

<footer>
    <div class="container text-center">
        <small>&copy; 2025 Apex Predator. Engine Simulation Module.</small>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
  const navButtons = document.querySelectorAll(".sim-nav-btn");
  const panels = document.querySelectorAll(".sim-panel");
  navButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      const target = btn.dataset.section;
      if (!target) return;
      navButtons.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      panels.forEach(panel => {
        panel.classList.toggle("hidden", panel.id !== "panel-" + target);
        panel.classList.toggle("active-panel", panel.id === "panel-" + target);
      });
    });
  });
});
</script>

<script src="Assets/js/engine_calculator_v3.js?v=<?php echo time(); ?>"></script>
<script src="Assets/js/preview_v2.js?v=<?php echo time(); ?>"></script>
<?php include 'instant.php'; ?>
</body>
</html>