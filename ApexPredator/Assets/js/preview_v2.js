window.addEventListener('load', function() {
    console.log("Engine Preview: Starting 'Ultimate 3D Detail' Mode...");

    const container = document.getElementById('enginePreview') || document.getElementById('engineStage') || document.getElementById('preview2d');
    if (!container) return;

    // --- 0. INJECT CSS ---
    const style = document.createElement('style');
    style.innerHTML = `
        #engineSvg { 
            width: 100%; height: 100%; 
            transition: opacity 0.3s ease;
            overflow: visible;
        }
        
        .engine-part { transition: transform 0.5s cubic-bezier(0.2, 0.8, 0.2, 1); }
        
        /* EXPLODE ANIMATIONS */
        .exploded .layer-head { transform: translateY(-160px); opacity: 0.9; }
        .exploded .layer-block { transform: translateY(-40px) opacity: 0.8; }
        .exploded .layer-crank { transform: translateY(120px); }
        
        /* FADE EFFECT FOR ROTATION */
        .fading-out { opacity: 0; transform: scale(0.9); }
        .fading-in { opacity: 1; transform: scale(1); }
    `;
    document.head.appendChild(style);

    // --- 1. STATE ---
    window.EngineSim = { 
        animID: null, 
        parts: [], 
        viewAngle: 0, 
        isExploded: false,
        angle: 0 
    };
    if (window.engineAnimID) cancelAnimationFrame(window.engineAnimID);

    // --- 2. BUTTONS ---
    const setupButton = (id, actionType) => { 
        const btn = document.getElementById(id); 
        if(btn) { 
            const n = btn.cloneNode(true); 
            btn.parentNode.replaceChild(n, btn); 
            n.addEventListener('click', () => handleButton(actionType)); 
        }
    };

    const handleButton = (action) => {
        const svg = document.getElementById('engineSvg');
        if (action === 'explode') {
            window.EngineSim.isExploded = !window.EngineSim.isExploded;
            if (window.EngineSim.isExploded) svg.classList.add('exploded');
            else svg.classList.remove('exploded');
        }
        else if (action === 'rotate') {
            svg.classList.add('fading-out'); 
            setTimeout(() => {
                window.EngineSim.viewAngle = (window.EngineSim.viewAngle + 1) % 4; 
                drawEngine(); 
                svg.classList.remove('fading-out');
            }, 300);
        }
        else if (action === 'reset') {
            window.EngineSim.isExploded = false;
            window.EngineSim.viewAngle = 0; 
            svg.classList.remove('exploded', 'fading-out');
            
            // PARTIAL RESET: Reset parts to stock, but KEEP Engine Layout (V12/W16/etc)
            const setVal = (id, val) => { const el = document.getElementById(id); if(el) el.value = val; };
            setVal('engineMaterial', 'aluminium');
            setVal('pistonType', 'stock');
            setVal('conrodType', 'stock');
            setVal('inductionType', 'na');
            setVal('fuelSystem', 'stock');
            
            drawEngine();
        }
    };
    
    setupButton('btnExplode', 'explode');
    setupButton('btnRotate', 'rotate');
    setupButton('btnReset', 'reset');

    // --- 3. INPUTS ---
    ['engineType', 'engineMaterial', 'pistonType', 'conrodType', 'inductionType', 'fuelSystem', 'rpmLimit'].forEach(id => {
        const el = document.getElementById(id);
        if(el) el.addEventListener('change', drawEngine);
    });

    const CONFIG = {
        inline4: { rows: 1, cols: 4, angles: [0] },
        boxer6:  { rows: 2, cols: 3, angles: [-90, 90] },
        v8:      { rows: 2, cols: 4, angles: [-45, 45] },
        v12:     { rows: 2, cols: 6, angles: [-30, 30] },
        w16:     { rows: 4, cols: 4, angles: [-52.5, -37.5, 37.5, 52.5] } 
    };

    function drawEngine() {
        if (window.EngineSim.animID) cancelAnimationFrame(window.EngineSim.animID);

        const get = (id, def) => { const el = document.getElementById(id); return el ? el.value : def; };
        const cfg = {
            type: get('engineType', 'inline4'),
            mat: get('engineMaterial', 'aluminium'),
            piston: get('pistonType', 'stock'),
            rod: get('conrodType', 'stock'),
            ind: get('inductionType', 'na'),
            fuel: get('fuelSystem', 'stock')
        };

        const spec = CONFIG[cfg.type] || CONFIG.inline4;
        container.innerHTML = '';
        window.EngineSim.parts = [];

        const vW = 1000; const vH = 900;
        const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
        svg.setAttribute("id", "engineSvg");
        if(window.EngineSim.isExploded) svg.classList.add('exploded');
        svg.setAttribute("viewBox", `0 0 ${vW} ${vH}`);
        svg.style.width = "100%"; svg.style.height = "100%";

        const defs = document.createElementNS("http://www.w3.org/2000/svg", "defs");
        setupTextures(defs, cfg);
        svg.appendChild(defs);

        // --- CALIBRATED CENTER POINTS ---
        const cx = vW/2; 
        let cy = 300; 
        if(cfg.type === 'boxer6') cy = 250; 
        else if(cfg.type === 'v12' || cfg.type === 'w16') cy = 320; 

        // Draw based on View Angle
        const angle = window.EngineSim.viewAngle;
        if(angle === 0) drawFrontView(svg, spec, cfg, cx, cy);       
        else if(angle === 1) drawSideView(svg, spec, cfg, cx, cy, false); 
        else if(angle === 2) drawBackView(svg, spec, cfg, cx, cy);        
        else if(angle === 3) drawSideView(svg, spec, cfg, cx, cy, true);  

        container.appendChild(svg);
        if(angle === 0 || angle === 2) animate(); 
    }

    // --- HELPER: Anchor System ---
    function createLayer(parent, cls, x, y) {
        const anchor = document.createElementNS("http://www.w3.org/2000/svg", "g");
        anchor.setAttribute("transform", `translate(${x}, ${y})`); 
        const inner = document.createElementNS("http://www.w3.org/2000/svg", "g");
        inner.setAttribute("class", cls); 
        anchor.appendChild(inner);
        parent.appendChild(anchor);
        return inner; 
    }

    // ==========================================
    // 1. FRONT VIEW (The Main View)
    // ==========================================
    function drawFrontView(svg, spec, cfg, cx, cy) {
        const spacing = 75;
        const bankW = (spec.cols * spacing) + 10; // Ultra compact width
        const blockHeight = 110; 
        const crankRadius = 38; const rodLength = 120;
        const pistonH = 45; const pistonW = 52;
        const getBankX = (rowIdx, totalRows) => (totalRows===4 && rowIdx<2) ? -25 : (totalRows===4 ? 25 : 0);

        // A. CRANKSHAFT
        const gCrank = createLayer(svg, "engine-part layer-crank", cx, cy);
        createCircle(gCrank, 0, 0, 48, "#222", "#000"); 

        // B. BLOCK REAR
        const gBlockRear = createLayer(svg, "engine-part layer-block", cx, cy);
        spec.angles.forEach((deg, r) => {
            const g = createGroup(null, getBankX(r, spec.rows), 0, deg);
            createPath(g, `M ${-bankW/2} ${-blockHeight} L ${bankW/2} ${-blockHeight} L ${bankW/2-8} 20 L ${-bankW/2+8} 20 Z`, "url(#gBlockCasting)", "none");
            gBlockRear.appendChild(g);
        });

        // C. PISTONS
        const gPistons = createLayer(svg, "engine-part layer-block", cx, cy);
        const totalCyls = spec.rows * spec.cols;
        const fireInterval = 720 / totalCyls;

        spec.angles.forEach((deg, r) => {
            const bankG = createGroup(null, getBankX(r, spec.rows), 0, deg);
            for(let c=0; c<spec.cols; c++) {
                const idx = (r*spec.cols)+c;
                let phaseDeg = idx * fireInterval;
                if(spec.rows > 1 && r%2!==0) phaseDeg += 360/spec.rows;
                const phase = phaseDeg * (Math.PI/180);

                const zOffset = (c - (spec.cols-1)/2) * 10;
                const cylG = createGroup(null, zOffset, zOffset*-0.2);

                createRect(cylG, -pistonW/2-2, -blockHeight, pistonW+4, blockHeight+20, "url(#gSleeve)", 0, "#444");
                const rod = createPath(cylG, `M -9 0 L 9 0 L 6 -${rodLength} L -6 -${rodLength} Z`, "url(#gRod)", "#000");
                
                const pG = createGroup(null, 0, 0);
                createCircle(pG, 0, 0, 7, "#111", "#555");
                createRect(pG, -pistonW/2, -pistonH/2-15, pistonW, pistonH, "url(#gPiston)", 3, "#111");
                cylG.appendChild(pG);
                createPath(pG, `M ${-pistonW/2} -12 L ${pistonW/2} -12`, "none", "rgba(0,0,0,0.5)", 1);
                createPath(pG, `M ${-pistonW/2} -22 L ${pistonW/2} -22`, "none", "rgba(0,0,0,0.5)", 1);
                
                const pin = createCircle(cylG, 0, 0, 14, "#444", "#000"); 
                bankG.appendChild(cylG);

                window.EngineSim.parts.push({
                    rod: rod, piston: pG, pin: pin,
                    bankRad: (deg - 90) * (Math.PI/180), phase: phase,
                    crankR: crankRadius, rodL: rodLength
                });
            }
            gPistons.appendChild(bankG);
        });

        // D. BLOCK FRONT
        const gBlockFront = createLayer(svg, "engine-part layer-block", cx, cy);
        spec.angles.forEach((deg, r) => {
            const g = createGroup(null, getBankX(r, spec.rows), 0, deg);
            for(let i=0; i<=spec.cols; i++) {
                const ox = (i*spacing)-(bankW/2)+5;
                if(ox < bankW/2-5) createPath(g, `M ${ox-3} ${-blockHeight} L ${ox+3} ${-blockHeight} L ${ox+6} 20 L ${ox-6} 20 Z`, "url(#gBlockCasting)", "#111");
            }
            createRect(g, -bankW/2, -blockHeight, bankW, blockHeight+20, "url(#gCutaway)", 0, "rgba(255,255,255,0.3)");
            createRect(g, -bankW/2-2, -blockHeight-8, bankW+4, 16, "#ccc", 1, "#111");
            gBlockFront.appendChild(g);
        });

        // E. HEAD & INJECTION
        const gHead = createLayer(svg, "engine-part layer-head", cx, cy);
        spec.angles.forEach((deg, r) => {
            const hg = createGroup(null, getBankX(r, spec.rows), 0, deg);
            const hy = -blockHeight - 10;
            hg.setAttribute("transform", `translate(${getBankX(r, spec.rows)},0) rotate(${deg}) translate(0, ${hy})`);
            
            // Head
            createRect(hg, -bankW/2, -40, bankW, 40, cfg.mat==='iron'?"#2c3e50":"#e0e0e0", 0, "#222");
            createRect(hg, -bankW/2+5, -55, bankW-10, 15, "#111", 4);

            // --- INJECTION VISUALS ---
            const railY = cfg.fuel === 'direct' ? -35 : -55;
            const railColor = cfg.fuel === 'stock' ? '#555' : (cfg.fuel === 'direct' ? '#b7950b' : '#c0392b'); 
            
            // Fuel Rail
            createRect(hg, -bankW/2 + 20, railY, bankW - 40, 8, "url(#gRod)", 2, railColor);
            // Injectors
            const injCount = spec.cols;
            const injW = (bankW - 40) / injCount;
            for(let i=0; i<injCount; i++) {
                const ix = (-bankW/2 + 20) + (i * injW) + (injW/2);
                createRect(hg, ix-3, railY+5, 6, 12, "#111"); 
            }

            gHead.appendChild(hg);
        });

        // F. INDUCTION (BIGGER & REALISTIC)
        const gInduction = createLayer(svg, "engine-part layer-head", cx, cy);
        const indY = -blockHeight - 90;

        // --- SUPERCHARGER (Labeled + Bigger) ---
        if(cfg.ind === 'supercharger') {
            const scW = bankW - 10;
            createPath(gInduction, `M 0 0 L 25 ${indY+20} L -25 ${indY+20} Z`, "url(#gBelt)", "none");
            
            // Bigger Body
            createRect(gInduction, -scW/2, indY-50, scW, 75, "url(#gAluRadial)", 4, "#fff");
            
            // Fins
            const fins = document.createElementNS("http://www.w3.org/2000/svg", "g");
            for(let i=0; i<7; i++) createRect(fins, -scW/2 + 10, indY-45+(i*9), scW-20, 3, "rgba(0,0,0,0.15)");
            gInduction.appendChild(fins);
            
            // Snout & Label
            createRect(gInduction, -20, indY-10, 40, 30, "#888");
            createCircle(gInduction, 0, indY+10, 24, "#222", "#555");
            // ** LABEL **
            createText(gInduction, 0, indY-55, "SUPERCHARGED", 14, "#000");
        }

        // --- TURBOCHARGERS (Quad Aligned + Bigger) ---
        if(cfg.ind.includes('turbo')) {
            let num = 1;
            if(cfg.ind === 'twin_turbo') num = 2;
            if(cfg.ind === 'quad_turbo') num = 4;
            
            const spread = bankW/2 + 70; // Wider spread for big turbos
            let pos = [];

            // Quad Alignment Logic: 2 Left, 2 Right
            if(num === 4) {
                pos = [-spread-60, -spread, spread, spread+60];
            } else if (num === 2) {
                pos = [-spread-20, spread+20];
            } else {
                pos = [-spread-20];
            }

            pos.forEach(tx => {
                const tG = document.createElementNS("http://www.w3.org/2000/svg", "g");
                // Scale 1.5x for "Big Turbo" look
                tG.setAttribute("transform", `translate(${tx}, ${indY+10}) scale(1.5)`); 
                const dir = tx < 0 ? 1 : -1;
                
                // Manifold
                createPath(tG, `M ${40*dir} 60 Q ${20*dir} 60 0 10`, "none", "#5d4037", 10);

                // Turbine (Hot)
                const hotPath = dir===1 ? "M 0 0 C 25 0, 35 25, 10 35 C -15 45, -35 20, -10 -5 Z" : "M 0 0 C -25 0, -35 25, -10 35 C 15 45, 35 20, 10 -5 Z";
                createPath(tG, hotPath, "url(#gRust)", "#222");
                
                // Actuator (Gold)
                createRect(tG, dir===1?15:-25, -15, 10, 15, "#f1c40f", 2, "#b7950b");

                // Compressor (Cold)
                const coldPath = dir===1 ? "M -15 -10 C -40 -10, -50 20, -25 40 C -5 50, 20 25, -5 -15 Z" : "M 15 -10 C 40 -10, 50 20, 25 40 C 5 50, -20 25, 5 -15 Z";
                createPath(tG, coldPath, "url(#gAluRadial)", "#888");

                // Inlet & Blades
                const inletX = dir===1 ? -28 : 28;
                createCircle(tG, inletX, 15, 16, "#222", "#fff"); 
                createCircle(tG, inletX, 15, 4, "#ccc");
                
                const blades = document.createElementNS("http://www.w3.org/2000/svg", "g");
                blades.setAttribute("transform", `translate(${inletX},15)`);
                for(let b=0; b<8; b++) createPath(blades, `M 0 0 L ${Math.cos(b)*14} ${Math.sin(b)*14}`, "none", "#ccc", 1);
                tG.appendChild(blades);

                gInduction.appendChild(tG);
            });
        }
    }

    // ==========================================
    // 2. SIDE VIEW
    // ==========================================
    function drawSideView(svg, spec, cfg, cx, cy, isLeft) {
        const cylWidth = 75;
        const length = (spec.cols * cylWidth) + 20; 
        const height = 125; 

        const gPan = createLayer(svg, "engine-part layer-crank", cx, cy);
        createPath(gPan, `M ${-length/2} 20 L ${length/2} 20 L ${length/2-10} 50 L ${-length/2+10} 50 Z`, "#111", "none");

        const gBlock = createLayer(svg, "engine-part layer-block", cx, cy);
        createRect(gBlock, -length/2, -height, length, height+20, "url(#gBlockCasting)", 2, "#222");
        for(let i=0; i<spec.cols; i++) {
            const x = (i * cylWidth) - ((spec.cols-1)*cylWidth/2);
            createCircle(gBlock, x, -height/2, 25, "#333", "#111");
            if(i < spec.cols-1) createRect(gBlock, x + (cylWidth/2) - 3, -height, 6, height, "#222", 0);
        }

        const gHead = createLayer(svg, "engine-part layer-head", cx, cy);
        const hY = -height;
        createRect(gHead, -length/2, hY-40, length, 40, cfg.mat==='iron'?"#2c3e50":"#e0e0e0", 0, "#111");
        createRect(gHead, -length/2, hY-55, length, 15, "#111", 4); 
        
        // Side Fuel Rail
        const railColor = cfg.fuel === 'stock' ? '#555' : (cfg.fuel === 'direct' ? '#b7950b' : '#c0392b');
        createRect(gHead, -length/2, hY-20, length, 5, railColor);

        if(isLeft) {
            const pX = -length/2 - 10;
            createCircle(gHead, pX, 20, 35, "#222", "#555"); 
            createCircle(gHead, pX, -height+20, 25, "#222", "#555"); 
            createPath(gHead, `M ${pX} 20 L ${pX} ${-height+20}`, "none", "#111", 10); 
        } else {
            const fX = length/2;
            createRect(gHead, fX, -20, 15, 80, "#444", 2); 
            createRect(gHead, fX+15, -60, 10, 160, "#333", 2); 
        }
    }

    // ==========================================
    // 3. BACK VIEW
    // ==========================================
    function drawBackView(svg, spec, cfg, cx, cy) {
        drawFrontView(svg, spec, cfg, cx, cy);
        svg.style.transform = "scaleX(-1)"; 
        const gFly = createLayer(svg, "engine-part layer-crank", cx, cy);
        createCircle(gFly, 0, 0, 80, "#333", "#111");
        createCircle(gFly, 0, 0, 10, "#555", "#000"); 
        for(let i=0; i<6; i++) {
            const a = i * (Math.PI/3);
            createCircle(gFly, Math.cos(a)*20, Math.sin(a)*20, 4, "#888");
        }
    }

    // --- UTILS ---
    function setupTextures(defs, cfg) {
        const noise = document.createElementNS("http://www.w3.org/2000/svg", "filter");
        noise.setAttribute("id", "castNoise");
        noise.innerHTML = `<feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="3"/><feColorMatrix type="saturate" values="0"/><feComponentTransfer><feFuncA type="linear" slope="0.3"/></feComponentTransfer><feComposite operator="in" in2="SourceGraphic"/>`;
        defs.appendChild(noise);

        // Pistons (Forged / Hypereutectic / Stock)
        let pistonStops = cfg.piston === 'forged' ? [['0%','#333'],['45%','#fff'],['55%','#fff'],['100%','#333']] : (cfg.piston === 'hypereutectic' ? [['0%','#95a5a6'],['50%','#bdc3c7'],['100%','#95a5a6']] : [['0%','#555'],['50%','#777'],['100%','#555']]);
        createGrad(defs, "gPiston", pistonStops);

        // Rods (Titanium / Forged Steel / Stock)
        let rodStops = cfg.rod === 'titanium' ? [['0%','#9a7d0a'],['50%','#f1c40f'],['100%','#9a7d0a']] : (cfg.rod === 'forged_h_beam' ? [['0%','#2c3e50'],['50%','#ecf0f1'],['100%','#2c3e50']] : [['0%','#111'],['50%','#444'],['100%','#111']]);
        createGrad(defs, "gRod", rodStops);

        // Block (Iron / Aluminum)
        const blockStops = cfg.mat === 'iron' ? [['0%','#1a1a1a'],['50%','#333'],['100%','#1a1a1a']] : [['0%','#bdc3c7'],['50%','#ecf0f1'],['100%','#bdc3c7']];
        createGrad(defs, "gBlockCasting", blockStops);

        createGrad(defs, "gSleeve", [['0%','#111'],['20%','#333'],['80%','#333'],['100%','#111']]);
        createGrad(defs, "gCutaway", [['0%','rgba(200,200,200,0.1)'], ['50%','rgba(255,255,255,0.05)'], ['100%','rgba(200,200,200,0.1)']]);
        createGrad(defs, "gBelt", [['0%','#111'],['50%','#222'],['100%','#111']]);
        
        createGrad(defs, "gRust", [['0%','#3e2723'],['50%','#5d4037'],['100%','#3e2723']]);
        createGrad(defs, "gAluRadial", [['0%','#fff'],['70%','#ccc'],['100%','#888']], true);
    }

    function createGroup(cls, x, y, rot=0) {
        const g = document.createElementNS("http://www.w3.org/2000/svg", "g");
        if(cls) g.setAttribute("class", cls);
        g.setAttribute("transform", `translate(${x}, ${y}) rotate(${rot})`);
        return g;
    }

    function createGrad(defs, id, stops, radial=false) {
        const g = document.createElementNS("http://www.w3.org/2000/svg", radial?"radialGradient":"linearGradient");
        g.setAttribute("id", id);
        if(!radial) { g.setAttribute("x1", "0%"); g.setAttribute("x2", "100%"); }
        stops.forEach(([off, col]) => {
            const s = document.createElementNS("http://www.w3.org/2000/svg", "stop");
            s.setAttribute("offset", off); s.setAttribute("stop-color", col);
            g.appendChild(s);
        });
        defs.appendChild(g);
    }

    function createRect(p, x, y, w, h, fill, rx=0, str="none") {
        const r = document.createElementNS("http://www.w3.org/2000/svg", "rect");
        r.setAttribute("x", x); r.setAttribute("y", y); r.setAttribute("width", w); r.setAttribute("height", h);
        r.setAttribute("fill", fill); if(rx) r.setAttribute("rx", rx);
        if(str!=="none") { r.setAttribute("stroke", str); r.setAttribute("stroke-width", 1); }
        p.appendChild(r);
        return r;
    }
    function createCircle(p, cx, cy, r, fill, str="none") {
        const c = document.createElementNS("http://www.w3.org/2000/svg", "circle");
        c.setAttribute("cx", cx); c.setAttribute("cy", cy); c.setAttribute("r", r);
        c.setAttribute("fill", fill);
        if(str!=="none") { c.setAttribute("stroke", str); c.setAttribute("stroke-width", 2); }
        p.appendChild(c);
        return c;
    }
    function createPath(p, d, fill, str, w=1) {
        const el = document.createElementNS("http://www.w3.org/2000/svg", "path");
        el.setAttribute("d", d); el.setAttribute("fill", fill); el.setAttribute("stroke", str); el.setAttribute("stroke-width", w);
        p.appendChild(el);
        return el;
    }
    function createText(p, x, y, txt, sz, col="#000") {
        const t = document.createElementNS("http://www.w3.org/2000/svg", "text");
        t.setAttribute("x", x); t.setAttribute("y", y); t.setAttribute("font-size", sz);
        t.setAttribute("fill", col); t.setAttribute("text-anchor", "middle"); t.setAttribute("font-family", "Arial"); t.setAttribute("font-weight", "bold");
        t.textContent = txt;
        p.appendChild(t);
    }

    // --- ANIMATION ---
    function animate() {
        let rpm = 1000;
        const rpmEl = document.getElementById('rpmLimit');
        if(rpmEl && rpmEl.value) rpm = parseInt(rpmEl.value);
        
        if (!window.EngineSim.lastTime) window.EngineSim.lastTime = Date.now();
        const now = Date.now();
        const dt = (now - window.EngineSim.lastTime) * 0.001;
        window.EngineSim.lastTime = now;
        
        const speed = (rpm / 60) * (Math.PI * 2);
        if (!window.EngineSim.angle) window.EngineSim.angle = 0;
        window.EngineSim.angle += speed * dt;

        const crankAngle = window.EngineSim.angle;

        window.EngineSim.parts.forEach(p => {
            const theta = crankAngle + p.phase;
            const pinX = p.crankR * Math.cos(theta);
            const pinY = p.crankR * Math.sin(theta);
            p.pin.setAttribute("cx", pinX); p.pin.setAttribute("cy", pinY);

            const term1 = p.crankR * Math.cos(theta);
            const term2 = Math.sqrt(Math.pow(p.rodL, 2) - Math.pow(p.crankR * Math.sin(theta), 2));
            const pistonY = -(term1 + term2);

            p.piston.setAttribute("transform", `translate(0, ${pistonY})`);
            p.rod.setAttribute("d", `M ${pinX-6} ${pinY} L ${pinX+6} ${pinY} L 5 ${pistonY} L -5 ${pistonY} Z`);
        });

        window.EngineSim.animID = requestAnimationFrame(animate);
    }

    drawEngine();
});