(function () {
  const clamp = (v, min, max) => Math.max(min, Math.min(max, v));

  // --- 1. PRICING DATABASE (MYR) ---
  const PRICES = {
      base: { inline4: 5000, boxer6: 9000, v8: 14000, v12: 35000, w16: 85000 },
      material: { aluminium: 0, iron: 2500 },
      pistons: { stock: 0, hypereutectic: 1800, forged: 4500 },
      rods: { stock: 0, forged: 3200, titanium: 9500 },
      induction: { na: 0, turbo: 4500, twin_turbo: 8500, quad_turbo: 28000, supercharger: 7500 },
      fuelSystem: { stock: 0, gdi: 3500 },
      fuelType: { "95": 0, "97": 0, "100": 0, "e85": 2800 },
      trans: { manual: 0, auto: 2500, cvt: 1500, dct: 9000, seq: 35000 },
      ecu: { stock: 0, remap: 1200, standalone: 5500 }
  };

  // MALAYSIAN ROAD TAX
  function calculateRoadTax(cc) {
      if (cc <= 1000) return 20;
      if (cc <= 1200) return 55;
      if (cc <= 1400) return 70;
      if (cc <= 1600) return 90; 
      if (cc <= 1800) return 280;
      if (cc <= 2000) return 380;
      if (cc <= 2500) return 880;
      if (cc <= 3000) return 2130;
      if (cc > 3000) return 2130 + ((cc - 3000) * 4.5); 
      return 2130;
  }

  // DEFAULTS
  const ENGINE_LAYOUTS = {
    inline4: { label: 'Inline-4', cylinders: 4, dispMin: 1.0, dispMax: 2.5, defaultDisp: 2.0, basePowerPerL: 75, baseWeight: 130 },
    boxer6: { label: 'Boxer-6', cylinders: 6, dispMin: 2.5, dispMax: 4.0, defaultDisp: 3.0, basePowerPerL: 82, baseWeight: 180 },
    v8: { label: 'V8', cylinders: 8, dispMin: 3.5, dispMax: 7.0, defaultDisp: 5.0, basePowerPerL: 85, baseWeight: 220 },
    v12: { label: 'V12', cylinders: 12, dispMin: 5.0, dispMax: 7.5, defaultDisp: 6.5, basePowerPerL: 95, baseWeight: 280 },
    w16: { label: 'W16', cylinders: 16, dispMin: 6.0, dispMax: 8.0, defaultDisp: 8.0, basePowerPerL: 110, baseWeight: 420 }
  };

  window.engineConfig = {
    engineType: 'inline4', engineMaterial: 'aluminium', displacement: 2.0, 
    pistonType: 'stock', conrodType: 'stock', rpmLimit: 6500,
    induction: 'na', boost: 0, fuelType: '95', driveType: 'fwd', 
    transType: 'manual', ecu: 'stock'
  };

  function $(id) { return document.getElementById(id); }

  document.addEventListener('DOMContentLoaded', () => {
    // Inputs
    const engineTypeEl = $('engineType');
    const engineMaterialEl = $('engineMaterial');
    const dispSliderEl = $('displacement');
    const dispMinLabelEl = $('dispMinLabel');
    const dispMaxLabelEl = $('dispMaxLabel');
    const dispValueLabelEl = $('dispValueLabel');
    
    const pistonTypeEl = $('pistonType');
    const conrodTypeEl = $('conrodType');
    const rpmLimitEl = $('rpmLimit');
    const rpmLimitLabelEl = $('rpmLimitLabel');
    const inductionEl = $('inductionType');
    const boostEl = $('boostLevel');
    const boostLabelEl = $('boostLabel');
    const fuelTypeEl = $('fuelType');
    const fuelSystemEl = $('fuelSystem'); 
    const driveTypeEl = $('driveType');
    const transTypeEl = $('transType');
    const btnRunDyno = $('btnRunDyno');
    const dynoReportEl = $('dynoReport');

    // Outputs
    const specPowerEl = $('specPower');
    const specTorqueEl = $('specTorque');
    const specReliabilityEl = $('specReliability');
    const specFuelEl = $('specFuel');
    const specWeightEl = $('specWeight');
    const barPowerEl = $('barPower');
    const barTorqueEl = $('barTorque');
    const barReliabilityEl = $('barReliability');
    const barFuelEl = $('barFuel');
    const barWeightEl = $('barWeight');
    const specUsagePillEl = $('specUsagePill');
    const specRiskPillEl = $('specRiskPill');

    // --- LOCK OPTIONS ---
    function validateInductionOptions(layout) {
        if(!inductionEl) return;
        const quadOption = inductionEl.querySelector('option[value="quad_turbo"]');
        const allowQuad = (layout === 'v12' || layout === 'w16');
        if (quadOption) {
            quadOption.disabled = !allowQuad;
            quadOption.text = allowQuad ? "Quad Turbochargers (W16/V12)" : "Quad Turbo (Requires V12/W16)";
        }
        if (!allowQuad && inductionEl.value === 'quad_turbo') {
            inductionEl.value = 'turbo';
            inductionEl.dispatchEvent(new Event('change'));
        }
    }

    // --- SLIDERS ---
    function updateDisplacementSlider(type) {
        const layout = ENGINE_LAYOUTS[type] || ENGINE_LAYOUTS.inline4;
        dispSliderEl.min = layout.dispMin;
        dispSliderEl.max = layout.dispMax;
        dispSliderEl.step = 0.1;
        if(dispMinLabelEl) dispMinLabelEl.innerText = layout.dispMin.toFixed(1) + " L";
        if(dispMaxLabelEl) dispMaxLabelEl.innerText = layout.dispMax.toFixed(1) + " L";
        const newLogicalValue = layout.defaultDisp;
        dispSliderEl.value = newLogicalValue;
        window.engineConfig.displacement = newLogicalValue;
        if(dispValueLabelEl) dispValueLabelEl.innerText = newLogicalValue.toFixed(1) + " L";
    }

    // --- EVENTS ---
    if(engineTypeEl) {
        engineTypeEl.addEventListener('change', () => {
            const newType = engineTypeEl.value;
            window.engineConfig.engineType = newType;
            updateDisplacementSlider(newType);
            validateInductionOptions(newType);
            document.dispatchEvent(new CustomEvent('engineLayoutChange', { detail: { type: newType } }));
            recalcSpecs();
        });
    }

    const inputs = [
        [dispSliderEl, 'displacement', (v) => parseFloat(v)],
        [rpmLimitEl, 'rpmLimit', (v) => parseInt(v)],
        [boostEl, 'boost', (v) => parseInt(v)],
        [engineMaterialEl, 'engineMaterial'],
        [pistonTypeEl, 'pistonType'],
        [conrodTypeEl, 'conrodType'],
        [fuelTypeEl, 'fuelType'],
        [fuelSystemEl, 'ecu'],
        [driveTypeEl, 'driveType'],
        [transTypeEl, 'transType']
    ];

    inputs.forEach(([el, key, parser]) => {
        if(!el) return;
        el.addEventListener(el.type === 'range' ? 'input' : 'change', () => {
            let val = el.value;
            if(parser) val = parser(val);
            window.engineConfig[key] = val;
            if(key === 'displacement' && dispValueLabelEl) dispValueLabelEl.innerText = val.toFixed(1) + " L";
            if(key === 'rpmLimit' && rpmLimitLabelEl) rpmLimitLabelEl.innerText = val + " rpm";
            if(key === 'boost' && boostLabelEl) boostLabelEl.innerText = (val / 14.5).toFixed(1) + " Bar";
            if(key === 'rpmLimit') document.dispatchEvent(new CustomEvent('rpmChange', { detail: { rpm: val } }));
            recalcSpecs();
        });
    });

    if(inductionEl) inductionEl.addEventListener('change', () => {
        window.engineConfig.induction = inductionEl.value;
        const isFI = inductionEl.value !== 'na';
        boostEl.disabled = !isFI;
        boostEl.style.opacity = isFI ? "1" : "0.5";
        document.dispatchEvent(new CustomEvent('inductionChange', { detail: { type: inductionEl.value } }));
        recalcSpecs();
    });

    // --- MAIN CALCULATION ---
    function recalcSpecs() {
      const config = window.engineConfig;
      const layout = ENGINE_LAYOUTS[config.engineType] || ENGINE_LAYOUTS.inline4;
      
      let hp = layout.basePowerPerL * config.displacement;
      let manifoldPressure = 1.0;
      let inductionWeight = 0;
      let inductionHeat = 1.0;

      if (config.induction !== 'na') {
          let boostRatio = 1 + (config.boost / 14.7);
          switch(config.induction) {
              case 'turbo': manifoldPressure = boostRatio * 0.86; inductionWeight = 25; inductionHeat = 1.2; break;
              case 'twin_turbo': manifoldPressure = boostRatio * 0.92; inductionWeight = 45; inductionHeat = 1.0; break;
              case 'quad_turbo': manifoldPressure = boostRatio * 0.96; inductionWeight = 85; inductionHeat = 1.1; break;
              case 'supercharger':
                  let drag = 0.05 + (config.boost * 0.005);
                  manifoldPressure = boostRatio * (1.0 - drag); inductionWeight = 35; inductionHeat = 0.9; break;
          }
      }
      hp *= manifoldPressure;
      
      let rpmBonus = (config.rpmLimit - 6000) / 6000; 
      if (rpmBonus > 0) hp *= (1 + (rpmBonus * 0.8)); 
      else hp *= (1 + rpmBonus);

      let pressureStress = config.boost / 15.0; 
      let rpmStress = Math.pow(config.rpmLimit / 7000, 3); 
      let thermalStress = 0; 
      let fuelConsumptionMult = 1.0;

      if(config.induction !== 'na') {
          if(config.fuelType === '95') thermalStress = pressureStress * 1.6 * inductionHeat;
          if(config.fuelType === '97') thermalStress = pressureStress * 1.1 * inductionHeat;
          if(config.fuelType === '100') { thermalStress = pressureStress * 0.85 * inductionHeat; hp *= 1.02; }
          if(config.fuelType === 'e85') { thermalStress = pressureStress * 0.5 * inductionHeat; fuelConsumptionMult = 1.35; hp *= 1.05; }
      }
      if (config.ecu === 'gdi') { hp *= 1.07; thermalStress -= 0.15; fuelConsumptionMult *= 0.88; }

      let reliability = 100; 
      let failureReason = "";

      if(config.engineMaterial === 'iron') { reliability += 5; } 
      else { if(config.boost > 18) { reliability -= (config.boost - 18) * 1.5; if(reliability < 80) failureReason = "Block Warp (Heat)"; } }

      let pistonLimit = 0.6;
      if(config.pistonType === 'hypereutectic') pistonLimit = 0.9;
      if(config.pistonType === 'forged') pistonLimit = 2.5;
      if (pressureStress > pistonLimit) { reliability -= (pressureStress - pistonLimit) * 50; failureReason = "Piston Crack"; }

      let rodLimitRPM = 1.0; let rodLimitTorque = 0.6;
      if(config.conrodType === 'forged') { rodLimitRPM = 1.8; rodLimitTorque = 2.0; }
      if(config.conrodType === 'titanium') { rodLimitRPM = 2.2; rodLimitTorque = 1.5; hp *= 1.03; }

      if (rpmStress > rodLimitRPM) { reliability -= (rpmStress - rodLimitRPM) * 60; if(!failureReason) failureReason = "Rod Snap (RPM)"; }
      if (pressureStress > rodLimitTorque) { reliability -= (pressureStress - rodLimitTorque) * 40; if(reliability < 50 && (!failureReason || failureReason.includes("Piston"))) failureReason = "Rod Bend"; }
      if (thermalStress > 1.2) { reliability -= (thermalStress - 1.2) * 40; if(!failureReason) failureReason = "Detonation"; }

      let drivetrainWeight = 0;
      let shiftSpeedFactor = 1.0; 
      let drivetrainLoss = 0.85; 
      let rawTorque = hp * 0.95 + (config.displacement * 25);

      switch(config.transType) {
          case 'manual': drivetrainWeight = 40; shiftSpeedFactor = 0.5; drivetrainLoss = 0.88; break;
          case 'auto': drivetrainWeight = 65; shiftSpeedFactor = 0.3; drivetrainLoss = 0.82; break;
          case 'cvt': 
              drivetrainWeight = 50; shiftSpeedFactor = 0.2; drivetrainLoss = 0.80; 
              if(rawTorque > 250) { reliability -= (rawTorque - 250)/4; failureReason = "CVT Belt Slip"; }
              break;
          case 'dct': drivetrainWeight = 85; shiftSpeedFactor = 0.05; drivetrainLoss = 0.86; break;
          case 'seq': drivetrainWeight = 35; shiftSpeedFactor = 0.0; drivetrainLoss = 0.92; reliability -= 15; hp *= 1.02; break;
          default: drivetrainWeight = 40; shiftSpeedFactor = 0.5;
      }

      let grip = 0.0;
      if (config.driveType === 'fwd') { drivetrainWeight += 0; grip = 0.75; } 
      else if (config.driveType === 'rwd') { drivetrainWeight += 35; grip = 0.95; } 
      else if (config.driveType === 'awd') { drivetrainWeight += 85; grip = 1.30; }

      hp = Math.round(clamp(hp, 50, 3000));
      let torque = Math.round(hp * 0.95 + (config.displacement * 25)); 
      reliability = Math.round(clamp(reliability, 0, 100));
      let weight = layout.baseWeight + (config.displacement * 15) + inductionWeight + drivetrainWeight;
      if(config.engineMaterial === 'iron') weight += 45;
      if(config.conrodType === 'titanium') weight -= 5;
      let fuel = ((config.displacement * 3) + (hp / 22)) * fuelConsumptionMult;

      specPowerEl.textContent = hp;
      specTorqueEl.textContent = torque;
      specReliabilityEl.textContent = reliability;
      specFuelEl.textContent = fuel.toFixed(1);
      specWeightEl.textContent = weight;

      // --- [FIX] DYNAMIC COLORS ---
      // 1. Remove conflicting classes
      if(barFuelEl.classList.contains('fuel')) barFuelEl.classList.remove('fuel');
      if(barWeightEl.classList.contains('weight')) barWeightEl.classList.remove('weight');

      // 2. Define Colors
      let relColor = "#28a745"; // Green
      if(reliability < 50) relColor = "#dc3545"; // Red
      else if(reliability < 85) relColor = "#ffc107"; // Orange
      
      let fuelColor = "#2a62ff"; // Blue default
      if(fuel > 25) fuelColor = "#dc3545"; // Red
      else if(fuel > 15) fuelColor = "#ffc107"; // Orange
      
      let weightColor = "#888888"; // Gray default
      if(weight > 250) weightColor = "#dc3545"; // Red

      // 3. Apply Style with Priority
      barPowerEl.style.width = Math.min(100, hp/12) + "%";
      barTorqueEl.style.width = Math.min(100, torque/12) + "%";
      
      barReliabilityEl.style.setProperty('width', reliability + '%');
      barReliabilityEl.style.setProperty('background-color', relColor, 'important');

      barFuelEl.style.setProperty('width', Math.min(100, (fuel / 60) * 100) + '%');
      barFuelEl.style.setProperty('background-color', fuelColor, 'important');

      barWeightEl.style.setProperty('width', Math.min(100, (weight / 600) * 100) + '%');
      barWeightEl.style.setProperty('background-color', weightColor, 'important');

      let usage = "Daily";
      if(hp > 300) usage = "Street Perf.";
      if(hp > 600) usage = "Supercar";
      if(hp > 1000) usage = "Hypercar";
      specUsagePillEl.textContent = usage;
      
      if(reliability < 50) {
          specRiskPillEl.textContent = failureReason || "CRITICAL";
          specRiskPillEl.className = "spec-pill pill-risk-danger";
      } else if (reliability < 85) {
          specRiskPillEl.textContent = "High Stress";
          specRiskPillEl.className = "spec-pill pill-risk-spicy";
      } else {
          specRiskPillEl.textContent = "Stable";
          specRiskPillEl.className = "spec-pill pill-risk-safe";
      }

      function calculateCost() {
          let cost = 0;
          cost += PRICES.base[config.engineType] || 5000;
          cost += PRICES.material[config.engineMaterial] || 0;
          cost += PRICES.pistons[config.pistonType] || 0;
          cost += PRICES.rods[config.conrodType] || 0;
          cost += PRICES.induction[config.induction] || 0;
          cost += PRICES.trans[config.transType] || 0;
          cost += PRICES.fuelSystem[config.ecu] || 0; 
          cost += PRICES.fuelType[config.fuelType] || 0; 
          
          if(config.boost > 0) cost += (config.boost * 150);
          return cost;
      }

      if(btnRunDyno) {
          btnRunDyno.onclick = () => {
              const cc = Math.round(config.displacement * 1000);
              const roadTax = calculateRoadTax(cc);
              $('resultTax').textContent = roadTax.toLocaleString('en-MY', { style: 'currency', currency: 'MYR' });

              const totalWeight = weight + 1300; 
              let wheelHorsepower = hp * drivetrainLoss; 
              let t0100 = (totalWeight / (wheelHorsepower * grip)) * 2.1;
              t0100 += shiftSpeedFactor; 
              if(config.driveType === 'fwd' && t0100 < 4.5) t0100 = 4.5 + ((4.5 - t0100) * 0.5);
              if(t0100 < 1.8) t0100 = 1.8;
              let topSpeed = 160 * Math.pow(hp/100, 0.35);

              $('result0100').textContent = t0100.toFixed(1) + " s";
              $('resultTopSpeed').textContent = Math.round(topSpeed) + " km/h";

              const totalCost = calculateCost();
              const laborCost = Math.round(totalCost * 0.25);
              const grandTotal = totalCost + laborCost;

              if(dynoReportEl) {
                  dynoReportEl.style.display = 'block';
                  dynoReportEl.innerHTML = `
                      <h5 class="text-white mb-2"><i class="bi bi-file-earmark-text"></i> Build Sheet</h5>
                      <div class="table-responsive">
                          <table class="table table-sm table-dark table-borderless small">
                              <tr><td class="text-secondary">Engine Base</td><td class="text-end">RM ${(PRICES.base[config.engineType] || 0).toLocaleString()}</td></tr>
                              <tr><td class="text-secondary">Induction</td><td class="text-end">RM ${(PRICES.induction[config.induction] || 0).toLocaleString()}</td></tr>
                              <tr><td class="text-secondary">Trans.</td><td class="text-end">RM ${(PRICES.trans[config.transType] || 0).toLocaleString()}</td></tr>
                              <tr class="border-top border-secondary"><td class="text-white">Hardware</td><td class="text-end text-white">RM ${totalCost.toLocaleString()}</td></tr>
                              <tr><td class="text-secondary">Labor</td><td class="text-end">RM ${laborCost.toLocaleString()}</td></tr>
                              <tr class="fw-bold"><td class="text-warning">TOTAL</td><td class="text-end text-warning fs-6">RM ${grandTotal.toLocaleString()}</td></tr>
                          </table>
                      </div>
                  `;
              }
          };
      }
    }
    
    updateDisplacementSlider('inline4');
    validateInductionOptions('inline4');
    if(inductionEl && boostEl) {
        const isFI = inductionEl.value !== 'na';
        boostEl.disabled = !isFI;
        boostEl.style.opacity = isFI ? "1" : "0.5";
    }
    recalcSpecs();
  });
})();