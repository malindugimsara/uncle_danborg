/* =========================================================
 * Uncle Danborg — Interactive 360° Suit & Outfit Studio
 * Parametric 3D-to-2D SVG turntable engine + controls
 * ========================================================= */

(function () {
    'use strict';

    var root = document.getElementById('suitStudioRoot');
    if (!root) {
        return;
    }

    var SVG_NS = 'http://www.w3.org/2000/svg';
    var CX = 210;

    var STYLE_LABELS = {
        single: 'Single-Breasted',
        tuxedo: 'Peak-Lapel Tux',
        double: 'Double-Breasted'
    };

    var NECK_LABELS = {
        tie: 'Silk Necktie',
        bowtie: 'Bow Tie',
        none: 'Open Collar'
    };

    var presets = [];
    try {
        presets = JSON.parse(root.getAttribute('data-presets') || '[]');
    } catch (e) {
        presets = [];
    }

    var whatsappNumber = (root.getAttribute('data-whatsapp') || '').replace(/[^0-9]/g, '');

    var els = {
        presetLabel: document.getElementById('studioCurrentPresetLabel'),
        presetBtns: root.querySelectorAll('[data-preset-index]'),
        tabs: root.querySelectorAll('.studio-tab'),
        panels: root.querySelectorAll('.studio-panel'),
        vestToggle: document.getElementById('studioVestToggle'),
        vestStateText: document.getElementById('studioVestStateText'),
        vestColorWrap: document.getElementById('studioVestColorWrap'),
        tieColorWrap: document.getElementById('studioTieColorWrap'),
        spinBtn: document.getElementById('studioSpinBtn'),
        zoomBtn: document.getElementById('studioZoomBtn'),
        randomBtn: document.getElementById('studioRandomBtn'),
        resetBtn: document.getElementById('studioResetBtn'),
        copyBtn: document.getElementById('studioCopyBtn'),
        stageCanvas: document.getElementById('studioStageCanvas'),
        angleBadge: document.getElementById('studioAngleBadge'),
        angleRange: document.getElementById('studioAngleRange'),
        angleDeg: document.getElementById('studioAngleDeg'),
        angleBtns: root.querySelectorAll('[data-angle]'),
        turntableGroup: document.getElementById('svgTurntableGroup'),
        sceneGroup: document.getElementById('svgMannequinScene'),
        summaryText: document.getElementById('studioSummaryText'),
        whatsappBtn: document.getElementById('studioWhatsappBtn'),
        contactBtn: document.getElementById('studioContactBtn'),
        labels: {
            coatColor: document.getElementById('labelCoatColor'),
            shirtColor: document.getElementById('labelShirtColor'),
            vestColor: document.getElementById('labelVestColor'),
            trouserColor: document.getElementById('labelTrouserColor'),
            tieColor: document.getElementById('labelTieColor'),
            squareColor: document.getElementById('labelSquareColor'),
            shoeColor: document.getElementById('labelShoeColor'),
            watchStyle: document.getElementById('labelWatchStyle')
        },
        specs: {
            coat: root.querySelector('[data-spec="coat"] strong'),
            shirt: root.querySelector('[data-spec="shirt"] strong'),
            neck: root.querySelector('[data-spec="neck"] strong'),
            shoes: root.querySelector('[data-spec="shoes"] strong'),
            watch: root.querySelector('[data-spec="watch"] strong')
        }
    };

    var state = {
        angleDeg: 0,
        isSpinning: false,
        presetName: 'Uncle Danborg Crimson',
        coatStyle: 'single',
        coatColor: { name: 'Danborg Crimson', hex: '#7c1722', shade: '#520d15', lapel: '#911c29' },
        shirtColor: { name: 'Crisp White', hex: '#f8f9fb', shade: '#dce0e8' },
        trouserColor: { name: 'Obsidian Black', hex: '#141519' },
        hasVest: true,
        vestColor: { name: 'Obsidian Black', hex: '#17181d' },
        neckStyle: 'tie',
        tieColor: { name: 'Onyx Black', hex: '#16171c' },
        squareColor: { name: 'Crisp White', hex: '#f8f9fb' },
        shoeColor: { name: 'Patent Black', hex: '#131418', sole: '#050507', highlight: '#3b3f4b' },
        watchStyle: { name: 'Rose Gold / Black', bezel: '#d19a78', dial: '#14151a', strap: '#1a1817' }
    };

    var spinRaf = null;
    var tweenRaf = null;
    var inertiaRaf = null;

    /* ---------------- 3D Projection & SVG Helpers ---------------- */

    function normAngle(deg) {
        var d = Math.round(deg) % 360;
        return d < 0 ? d + 360 : d;
    }

    function radOf(deg) {
        return (deg * Math.PI) / 180;
    }

    function projX(dx, z, c, s) {
        return CX + dx * c + z * s;
    }

    function projZ(dx, z, c, s) {
        return -dx * s + z * c;
    }

    function cylHalfW(w, d, c, s) {
        return Math.hypot(w * c, d * s);
    }

    function clamp(val, min, max) {
        return Math.max(min, Math.min(max, val));
    }

    function n(val) {
        return Number(val).toFixed(1);
    }

    function shadeColor(hex, factor) {
        if (!hex || hex.charAt(0) !== '#') return hex;
        var clean = hex.slice(1);
        if (clean.length === 3) {
            clean = clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2];
        }
        var r = clamp(Math.round(parseInt(clean.slice(0, 2), 16) * factor), 0, 255);
        var g = clamp(Math.round(parseInt(clean.slice(2, 4), 16) * factor), 0, 255);
        var b = clamp(Math.round(parseInt(clean.slice(4, 6), 16) * factor), 0, 255);
        return '#' + [r, g, b].map(function (v) {
            return ('0' + v.toString(16)).slice(-2);
        }).join('');
    }

    function liftColor(hex, delta) {
        if (!hex || hex.charAt(0) !== '#') return hex;
        var clean = hex.slice(1);
        if (clean.length === 3) {
            clean = clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2];
        }
        var r = clamp(parseInt(clean.slice(0, 2), 16) + delta, 0, 255);
        var g = clamp(parseInt(clean.slice(2, 4), 16) + delta, 0, 255);
        var b = clamp(parseInt(clean.slice(4, 6), 16) + delta, 0, 255);
        return '#' + [r, g, b].map(function (v) {
            return ('0' + v.toString(16)).slice(-2);
        }).join('');
    }

    function el(tag, attrs, parent) {
        var node = document.createElementNS(SVG_NS, tag);
        if (attrs) {
            for (var k in attrs) {
                if (Object.prototype.hasOwnProperty.call(attrs, k) && attrs[k] !== undefined && attrs[k] !== null) {
                    node.setAttribute(k, String(attrs[k]));
                }
            }
        }
        if (parent) parent.appendChild(node);
        return node;
    }

    function polyD(pts) {
        var out = 'M' + n(pts[0][0]) + ' ' + n(pts[0][1]);
        for (var i = 1; i < pts.length; i++) {
            out += ' L' + n(pts[i][0]) + ' ' + n(pts[i][1]);
        }
        return out + ' Z';
    }

    function angleLabel(deg) {
        var d = normAngle(deg);
        if (d <= 22 || d >= 338) return d + '° • Front View';
        if (d < 70) return d + '° • 3/4 Right';
        if (d <= 112) return d + '° • Right Profile';
        if (d < 158) return d + '° • Rear 3/4';
        if (d <= 202) return d + '° • Back Tailoring';
        if (d < 248) return d + '° • Rear 3/4';
        if (d <= 292) return d + '° • Watch Profile';
        return d + '° • 3/4 Left';
    }

    /* ---------------- 360° Turntable & Garment Layers ---------------- */

    function renderTurntable(c, s, rad) {
        var g = els.turntableGroup;
        if (!g) return;
        g.innerHTML = '';

        // Soft floor shadow & metallic turntable ring
        el('ellipse', { cx: CX, cy: 727, rx: 138, ry: 18, fill: 'url(#stageShadowGrad)' }, g);
        el('ellipse', { cx: CX, cy: 716, rx: 92, ry: 13, fill: '#14151a', stroke: '#3a3e48', 'stroke-width': 1.5 }, g);
        el('ellipse', { cx: CX, cy: 713, rx: 82, ry: 10.5, fill: '#191a21', stroke: 'rgba(200,30,43,0.4)', 'stroke-width': 1 }, g);

        // Rotating 12-tick degree markers around the turntable platter
        for (var i = 0; i < 12; i++) {
            var a = rad + (i * Math.PI) / 6;
            var rx1 = 76 * Math.sin(a);
            var ry1 = 9.8 * Math.cos(a);
            var rx2 = 85 * Math.sin(a);
            var ry2 = 11.2 * Math.cos(a);
            var isCardinal = i % 3 === 0;
            el('line', {
                x1: n(CX + rx1), y1: n(714 + ry1),
                x2: n(CX + rx2), y2: n(714 + ry2),
                stroke: isCardinal ? '#c81e2b' : 'rgba(255,255,255,0.28)',
                'stroke-width': isCardinal ? 2.2 : 1.2,
                'stroke-linecap': 'round'
            }, g);
        }

        // Classic brushed steel mannequin stand pole
        el('rect', { x: CX - 4, y: 455, width: 8, height: 254, rx: 3, fill: 'url(#metalStandGrad)', opacity: 0.5 }, g);
    }

    function drawShoeAndLeg(parent, side, c, s, trouserHex) {
        var dx = side * 39;
        var dxShoe = side * 43;
        var legDepth = projZ(dx, 0, c, s);
        var farTint = legDepth < -4 ? 0.86 : 1;
        var legFill = farTint < 1 ? shadeColor(trouserHex, farTint) : trouserHex;

        // Anatomically contoured 3D trouser leg cylinder (seat, thigh, knee, natural calf & ankle)
        function legRow(dxCenter, wFront, zFront, zBack) {
            var zMid = (zFront + zBack) * 0.5;
            var zHalf = (zFront - zBack) * 0.5;
            return {
                cx: projX(dxCenter, zMid, c, s),
                hw: cylHalfW(wFront, zHalf, c, s)
            };
        }

        var rHip   = legRow(dx,     30,  31, -41); // natural seat / glutes curve behind hip
        var rThigh = legRow(dx,     28,  29, -35);
        var rKnee  = legRow(dx,     24,  23, -21);
        var rCalf  = legRow(dxShoe, 23,  19, -27); // subtle anatomical calf curve behind knee
        var rAnkle = legRow(dxShoe, 21,  17, -19);

        var legPath = 'M' + n(rHip.cx - rHip.hw) + ' 360 '
            + 'L' + n(rHip.cx + rHip.hw) + ' 360 '
            + 'Q' + n(rThigh.cx + rThigh.hw) + ' 435 ' + n(rKnee.cx + rKnee.hw) + ' 514 '
            + 'Q' + n(rCalf.cx + rCalf.hw) + ' 572 ' + n(rAnkle.cx + rAnkle.hw) + ' 676 '
            + 'L' + n(rAnkle.cx - rAnkle.hw) + ' 676 '
            + 'Q' + n(rCalf.cx - rCalf.hw) + ' 572 ' + n(rKnee.cx - rKnee.hw) + ' 514 '
            + 'Q' + n(rThigh.cx - rThigh.hw) + ' 435 ' + n(rHip.cx - rHip.hw) + ' 360 Z';

        var legG = el('g', {}, parent);
        el('path', { d: legPath, fill: legFill }, legG);
        el('path', { d: legPath, fill: 'url(#suitDepthGrad)' }, legG);

        // Pressed front & rear trouser creases
        if (c > -0.2) {
            var fx1 = projX(dx, 28, c, s);
            var fx2 = projX(dxShoe, 18, c, s);
            el('line', {
                x1: n(fx1), y1: 396, x2: n(fx2), y2: 672,
                stroke: '#ffffff', 'stroke-opacity': 0.1, 'stroke-width': 1.3
            }, legG);
        }
        if (c < 0.2) {
            var bx1 = projX(dx, -32, c, s);
            var bx2 = projX(dxShoe, -20, c, s);
            el('line', {
                x1: n(bx1), y1: 396, x2: n(bx2), y2: 672,
                stroke: '#000000', 'stroke-opacity': 0.25, 'stroke-width': 1.4
            }, legG);
        }
        // Subtle trouser hem turn-up shadow
        el('line', {
            x1: n(rAnkle.cx - rAnkle.hw), y1: 674,
            x2: n(rAnkle.cx + rAnkle.hw), y2: 674,
            stroke: '#000000', 'stroke-opacity': 0.38, 'stroke-width': 2
        }, legG);

        // Smooth Bespoke Italian Oxford Dress Shoe (Front, 3/4, Side Profile & Rear Heel)
        var shoeFill = farTint < 1 ? shadeColor(state.shoeColor.hex, 0.86) : state.shoeColor.hex;
        var soleFill = state.shoeColor.sole;
        var toeDx = dxShoe + side * 5;
        var outerDx = dxShoe + side * 16;
        var innerDx = dxShoe - side * 13;

        var shoeD;
        var soleD;

        if (Math.abs(s) > 0.35) {
            // Side / 3/4 view: curved instep, sleek almond toe box, stacked heel & arch cutout
            var heelBackX = projX(dxShoe - side * 2, -23, c, s);
            var heelFrontX = projX(dxShoe, -4, c, s);
            var archMidX = projX(dxShoe + side * 1, 10, c, s);
            var instepX = projX(dxShoe + side * 1, 14, c, s);
            var vampX = projX(toeDx, 32, c, s);
            var toeTipX = projX(toeDx + side * 1, 51, c, s);
            var ballX = projX(toeDx, 36, c, s);

            shoeD = 'M' + n(heelBackX) + ' 668 '
                + 'L' + n(instepX) + ' 670 '
                + 'C' + n(vampX) + ' 682 ' + n(toeTipX) + ' 689 ' + n(toeTipX) + ' 698 '
                + 'C' + n(toeTipX) + ' 704 ' + n(ballX) + ' 705 ' + n(archMidX) + ' 705 '
                + 'L' + n(heelFrontX) + ' 704 '
                + 'L' + n(heelBackX) + ' 704 Z';

            soleD = 'M' + n(heelBackX) + ' 703 '
                + 'L' + n(heelFrontX) + ' 703 '
                + 'L' + n(heelFrontX) + ' 710 '
                + 'L' + n(heelBackX) + ' 710 Z '
                + 'M' + n(heelFrontX) + ' 703 '
                + 'Q' + n(archMidX) + ' 704 ' + n(ballX) + ' 704 '
                + 'L' + n(toeTipX) + ' 702 '
                + 'L' + n(toeTipX - (toeTipX > heelBackX ? 1 : -1)) + ' 707 '
                + 'Q' + n(ballX) + ' 709 ' + n(heelFrontX) + ' 707 Z';
        } else if (c >= 0) {
            // Front / subtle 3/4 view: sleek rounded oxford toe box hugging sole flush
            var xInTop  = projX(innerDx, 8, c, s);
            var xOutTop = projX(outerDx, 8, c, s);
            var xOutMid = projX(outerDx + side * 4.5, 34, c, s);
            var xToeTip = projX(toeDx + side * 1.5, 50, c, s);
            var xInMid  = projX(innerDx - side * 2.5, 34, c, s);

            shoeD = 'M' + n(xInTop) + ' 668 '
                + 'L' + n(xOutTop) + ' 668 '
                + 'C' + n(xOutMid) + ' 683 ' + n(xOutMid) + ' 698 ' + n(xToeTip) + ' 705 '
                + 'C' + n(xInMid) + ' 707 ' + n(xInMid) + ' 690 ' + n(xInTop) + ' 668 Z';

            var sLeft = Math.min(xOutMid, xInMid, xToeTip);
            var sRight = Math.max(xOutMid, xInMid, xToeTip);
            soleD = 'M' + n(sLeft + 1) + ' 704 '
                + 'Q' + n((sLeft + sRight) * 0.5) + ' 706 ' + n(sRight - 1) + ' 704 '
                + 'L' + n(sRight - 1.5) + ' 709.5 '
                + 'Q' + n((sLeft + sRight) * 0.5) + ' 711.5 ' + n(sLeft + 1.5) + ' 709.5 Z';
        } else {
            // Back view: rounded sculpted heel counter resting flush on stacked heel
            var xInBack  = projX(innerDx, -21, c, s);
            var xOutBack = projX(outerDx, -21, c, s);
            var bMidX    = (xInBack + xOutBack) * 0.5;
            var bHalf    = Math.abs(xOutBack - xInBack) * 0.5;

            shoeD = 'M' + n(bMidX - bHalf * 0.86) + ' 668 '
                + 'L' + n(bMidX + bHalf * 0.86) + ' 668 '
                + 'C' + n(bMidX + bHalf * 1.06) + ' 684 ' + n(bMidX + bHalf * 1.02) + ' 698 ' + n(bMidX + bHalf * 0.94) + ' 705 '
                + 'Q' + n(bMidX) + ' 707 ' + n(bMidX - bHalf * 0.94) + ' 705 '
                + 'C' + n(bMidX - bHalf * 1.02) + ' 698 ' + n(bMidX - bHalf * 1.06) + ' 684 ' + n(bMidX - bHalf * 0.86) + ' 668 Z';

            soleD = 'M' + n(bMidX - bHalf * 0.95) + ' 704 L' + n(bMidX + bHalf * 0.95) + ' 704 '
                + 'L' + n(bMidX + bHalf * 0.92) + ' 710.5 Q' + n(bMidX) + ' 712 ' + n(bMidX - bHalf * 0.92) + ' 710.5 Z';
        }

        el('path', { d: shoeD, fill: shoeFill }, legG);
        el('path', { d: shoeD, fill: 'url(#suitDepthGrad)', opacity: 0.65 }, legG);
        el('path', { d: soleD, fill: soleFill }, legG);

        // Clean Cap-Toe Seam + Specular Leather Polish Sheen (Front & Side) or Heel Seam (Back)
        if (c > -0.35) {
            var sheenX1 = projX(toeDx - side * 8, 35, c, s);
            var sheenMid = projX(toeDx, 42, c, s);
            var sheenX2 = projX(toeDx + side * 7, 41, c, s);
            el('path', {
                d: 'M' + n(sheenX1) + ' 692 Q' + n(sheenMid) + ' 689 ' + n(sheenX2) + ' 694',
                fill: 'none', stroke: state.shoeColor.highlight,
                'stroke-width': 1.8, 'stroke-linecap': 'round', opacity: 0.62
            }, legG);
        } else {
            el('line', {
                x1: n(projX(dxShoe, -22, c, s)), y1: 670,
                x2: n(projX(dxShoe, -22, c, s)), y2: 704,
                stroke: '#000000', 'stroke-opacity': 0.45, 'stroke-width': 1.4
            }, legG);
        }
    }

    function drawArm(parent, side, c, s) {
        // Side = -1 (Viewer Left / Wearer Right), side = +1 (Viewer Right / Wearer Left w/ Watch)
        var coatHex = state.coatColor.hex;
        var sleeveDepth = projZ(side * 96, 0, c, s);
        var sleeveFill = sleeveDepth < -8 ? shadeColor(coatHex, 0.86) : coatHex;

        var shX = projX(side * 86, -1, c, s);
        var elX = projX(side * 101, -9, c, s);
        var wrX = projX(side * 98, 15, c, s);

        var rSh = cylHalfW(17, 19, c, s);
        var rEl = cylHalfW(16.5, 17.5, c, s);
        var rWr = cylHalfW(14.2, 15, c, s);

        // Symmetrical left/right shoulder cap: inner armpit stays flush along coat shoulder line, outer slopes downward smoothly
        var outDir = c >= 0 ? side : -side;
        var shTopInX = shX - outDir * rSh * 0.76;
        var shTopOutX = shX + outDir * rSh * 0.94;
        var elInX = elX - outDir * rEl * 0.92;
        var elOutX = elX + outDir * rEl;
        var wrInX = wrX - outDir * rWr;
        var wrOutX = wrX + outDir * rWr;

        var armD;
        if (Math.abs(s) > 0.6) {
            // Side profile sleeve: rounded sleeve head cap draping smoothly down from shoulder (no corners)
            armD = 'M' + n(shX - rSh * 0.72) + ' 126 '
                + 'C' + n(shX - rSh * 0.45) + ' 111 ' + n(shX + rSh * 0.55) + ' 111 ' + n(shX + rSh * 0.86) + ' 128 '
                + 'Q' + n(elX + rEl) + ' 248 ' + n(wrX + rWr) + ' 374 '
                + 'L' + n(wrX - rWr) + ' 374 '
                + 'Q' + n(elX - rEl) + ' 250 ' + n(shX - rSh * 0.72) + ' 126 Z';
        } else {
            // Front / 3/4 / Back view: seamless slope from coat shoulder down outer sleeve (zero detached bump or horn)
            armD = 'M' + n(shTopInX) + ' 123 '
                + 'Q' + n(shX + outDir * rSh * 0.3) + ' 122 ' + n(shTopOutX) + ' 132 '
                + 'Q' + n(elOutX) + ' 248 ' + n(wrOutX) + ' 374 '
                + 'L' + n(wrInX) + ' 374 '
                + 'Q' + n(elInX) + ' 250 ' + n(shTopInX) + ' 202 Z';
        }

        var armG = el('g', {}, parent);

        // Shirt Cuff peeking cleanly from sleeve end (no hands)
        var cuffL = wrX - rWr * 0.86;
        var cuffR = wrX + rWr * 0.86;
        el('path', {
            d: 'M' + n(cuffL) + ' 372 L' + n(cuffR) + ' 372 L' + n(cuffR - 1) + ' 392 L' + n(cuffL + 1) + ' 392 Z',
            fill: state.shirtColor.hex, stroke: '#000000', 'stroke-opacity': 0.16, 'stroke-width': 0.8
        }, armG);

        // Wristwatch on wearer's left wrist (side === +1)
        if (side === 1 && state.watchStyle.bezel !== 'none' && projZ(99, 13, c, s) > -34) {
            var wCenter = projX(99, 13, c, s);
            var dialFacing = clamp(0.32 + Math.abs(s) * 0.68 + Math.max(0, c) * 0.35, 0.25, 1);
            var watchFaceX = wCenter + (-s > 0 ? 1 : (c >= 0 ? side * 0.45 : -side * 0.45)) * rWr * 0.48;
            el('rect', {
                x: n(cuffL - 1), y: 379,
                width: n(Math.max(10, cuffR - cuffL + 2)), height: 8.5, rx: 2,
                fill: state.watchStyle.strap
            }, armG);
            el('ellipse', {
                cx: n(watchFaceX), cy: 383,
                rx: n(9.8 * dialFacing), ry: 10.2,
                fill: state.watchStyle.bezel, stroke: '#000000', 'stroke-opacity': 0.35, 'stroke-width': 1
            }, armG);
            el('ellipse', {
                cx: n(watchFaceX), cy: 383,
                rx: n(7 * dialFacing), ry: 7.4,
                fill: state.watchStyle.dial
            }, armG);
            el('line', {
                x1: n(watchFaceX), y1: 383, x2: n(watchFaceX), y2: 378,
                stroke: '#ffffff', 'stroke-opacity': 0.85, 'stroke-width': 1.1, 'stroke-linecap': 'round'
            }, armG);
            el('line', {
                x1: n(watchFaceX), y1: 383, x2: n(watchFaceX + 3.5 * dialFacing), y2: 384,
                stroke: '#ffffff', 'stroke-opacity': 0.85, 'stroke-width': 1.1, 'stroke-linecap': 'round'
            }, armG);
        }

        // Main sleeve fabric + wool texture + gentle shading so armhole blends naturally into coat
        el('path', { d: armD, fill: sleeveFill }, armG);
        el('path', { d: armD, fill: 'url(#suitFabricWeave)' }, armG);
        el('path', { d: armD, fill: 'url(#suitDepthGrad)', opacity: Math.abs(s) > 0.5 ? 0.85 : 0.42 }, armG);
        if (Math.abs(s) <= 0.55) {
            el('path', {
                d: 'M' + n(shTopInX) + ' 125 Q' + n(shTopInX + outDir * 2.5) + ' 164 ' + n(elInX) + ' 204',
                fill: 'none', stroke: '#000000', 'stroke-opacity': 0.2, 'stroke-width': 1.2, 'stroke-linecap': 'round'
            }, armG);
        }

        // Sleeve crease & 3 kissing cuff buttons on outer facing arm
        if (projZ(side * 102, 0, c, s) > -35) {
            var btnX = wrX + (side * c * 0.68 - s * 0.62) * (rWr * 0.55);
            for (var b = 0; b < 3; b++) {
                el('circle', {
                    cx: n(btnX), cy: 344 + b * 9, r: 2,
                    fill: '#18191e', stroke: '#ffffff', 'stroke-opacity': 0.25, 'stroke-width': 0.7
                }, armG);
            }
        }
    }

    function drawTorsoAndTailoring(parent, c, s, clipUid) {
        var g = el('g', {}, parent);

        var coatHex = state.coatColor.hex;
        var lapelHex = state.coatStyle === 'tuxedo' ? '#14151b' : state.coatColor.lapel;
        var vestHex = state.vestColor.hex === 'match' ? coatHex : state.vestColor.hex;
        var trouserHex = state.trouserColor.hex === 'match' ? coatHex : state.trouserColor.hex;

        // Shifted anatomical torso slices (allows front chest curve + inward lumbar back + natural glutes/seat contour)
        function torsoRow(wFront, zFront, zBack) {
            var zMid = (zFront + zBack) * 0.5;
            var zHalf = (zFront - zBack) * 0.5;
            return {
                cx: CX + zMid * s,
                hw: cylHalfW(wFront, zHalf, c, s)
            };
        }

        var tCollar = torsoRow(35,  28, -24);
        var tSh     = torsoRow(92,  33, -36); // upper shoulders & shoulder blades
        var tCh     = torsoRow(82,  38, -36); // pectoral chest & upper back
        var tWa     = torsoRow(67,  30, -21); // natural waist suppression & lumbar inward hollow
        var tSeat   = torsoRow(79,  32, -41); // natural seat / glutes outward curve
        var tHem    = torsoRow(85,  33, -38); // tailored coat hem drape

        var hwBelt = tSeat.hw * 0.88;

        // Bridge upper trousers / hip section behind coat vent & below waist
        var hipD = 'M' + n(tWa.cx - tWa.hw) + ' 348 '
            + 'L' + n(tWa.cx + tWa.hw) + ' 348 '
            + 'L' + n(tSeat.cx + tSeat.hw * 0.96) + ' 422 '
            + 'L' + n(tSeat.cx - tSeat.hw * 0.96) + ' 422 Z';
        el('path', { d: hipD, fill: trouserHex }, g);
        el('path', { d: hipD, fill: 'url(#suitDepthGrad)' }, g);

        // Belt strap & buckle following contoured waist
        el('rect', {
            x: n(tWa.cx - hwBelt), y: 346,
            width: n(hwBelt * 2), height: 15.5, rx: 2,
            fill: state.shoeColor.hex, stroke: '#000000', 'stroke-opacity': 0.35
        }, g);

        var buckleMetal = state.watchStyle.bezel !== 'none' ? state.watchStyle.bezel : '#c9cdd6';
        if (c > -0.15) {
            var bkX = projX(0, 31, c, s);
            var bkW = Math.max(4, 24 * Math.max(0.18, c));
            el('rect', {
                x: n(bkX - bkW / 2), y: 344, width: n(bkW), height: 19, rx: 3,
                fill: 'none', stroke: buckleMetal, 'stroke-width': 2.8
            }, g);
        }

        // Clean Minimalist Linen Tailor's Mannequin Neck (no finial cap)
        var neckCxTop = CX + 3 * s;
        var neckCxBot = CX + 1.5 * s;
        var hwNeck = cylHalfW(29, 26, c, s);
        var neckG = el('g', {}, g);
        el('path', {
            d: 'M' + n(neckCxTop - hwNeck * 0.92) + ' 54 L' + n(neckCxTop + hwNeck * 0.92) + ' 54 '
                + 'L' + n(neckCxBot + hwNeck * 1.1) + ' 108 L' + n(neckCxBot - hwNeck * 1.1) + ' 108 Z',
            fill: '#c9bfa9'
        }, neckG);
        el('path', {
            d: 'M' + n(neckCxTop - hwNeck * 0.92) + ' 54 L' + n(neckCxTop + hwNeck * 0.92) + ' 54 '
                + 'L' + n(neckCxBot + hwNeck * 1.1) + ' 108 L' + n(neckCxBot - hwNeck * 1.1) + ' 108 Z',
            fill: 'url(#suitDepthGrad)'
        }, neckG);
        el('ellipse', {
            cx: n(neckCxTop), cy: 54, rx: n(hwNeck * 0.92), ry: 5.5,
            fill: '#dfd7c5', stroke: 'rgba(0,0,0,0.14)', 'stroke-width': 0.8
        }, neckG);

        // Coat Silhouette Body Envelope with smooth chest -> waist lumbar hollow -> natural seat curve
        var coatOuterD = 'M' + n(tSh.cx - tSh.hw) + ' 126 '
            + 'C' + n(tSh.cx - tSh.hw * 0.78) + ' 104 ' + n(tCollar.cx - tCollar.hw) + ' 94 ' + n(tCollar.cx) + ' 96 '
            + 'C' + n(tCollar.cx + tCollar.hw) + ' 94 ' + n(tSh.cx + tSh.hw * 0.78) + ' 104 ' + n(tSh.cx + tSh.hw) + ' 126 '
            + 'Q' + n(tCh.cx + tCh.hw) + ' 206 ' + n(tWa.cx + tWa.hw) + ' 306 '
            + 'Q' + n(tSeat.cx + tSeat.hw) + ' 372 ' + n(tHem.cx + tHem.hw) + ' 428 '
            + 'L' + n(tHem.cx) + ' 435 '
            + 'L' + n(tHem.cx - tHem.hw) + ' 428 '
            + 'Q' + n(tSeat.cx - tSeat.hw) + ' 372 ' + n(tWa.cx - tWa.hw) + ' 306 '
            + 'Q' + n(tCh.cx - tCh.hw) + ' 206 ' + n(tSh.cx - tSh.hw) + ' 126 Z';

        // Clip path inside SVG defs for crisp torso wrap at steep angles
        var defs = root.querySelector('#suitMannequinSvg defs');
        var clip = document.getElementById(clipUid);
        if (defs) {
            if (!clip) {
                clip = el('clipPath', { id: clipUid }, defs);
                el('path', { d: coatOuterD }, clip);
            } else {
                clip.firstChild.setAttribute('d', coatOuterD);
            }
        }

        // Coat Base Fill (covers back torso & shoulders seamlessly at all angles)
        el('path', { d: coatOuterD, fill: coatHex }, g);
        el('path', { d: coatOuterD, fill: 'url(#suitFabricWeave)' }, g);

        var clippedBody = el('g', { 'clip-path': 'url(#' + clipUid + ')' }, g);

        if (c >= 0) {
            /* -------- FRONT HEMISPHERE: Shirt, Neckwear, Vest, Lapels, Buttons & Pocket Square -------- */

            // Inner shirt chest triangle (visible inside V-opening)
            var sTopL = projX(-34, 24, c, s);
            var sTopR = projX(34, 24, c, s);
            var sBot = projX(0, 34, c, s);
            el('path', {
                d: polyD([[sTopL, 96], [sTopR, 96], [projX(30, 31, c, s), 270], [sBot, 345], [projX(-30, 31, c, s), 270]]),
                fill: state.shirtColor.hex
            }, clippedBody);

            // Shirt Collar Leaves
            el('path', {
                d: polyD([[projX(-28, 22, c, s), 94], [projX(0, 32, c, s), 115], [projX(-22, 29, c, s), 133], [projX(-38, 19, c, s), 111]]),
                fill: state.shirtColor.hex, stroke: '#000000', 'stroke-opacity': 0.16, 'stroke-width': 0.9
            }, clippedBody);
            el('path', {
                d: polyD([[projX(28, 22, c, s), 94], [projX(0, 32, c, s), 115], [projX(22, 29, c, s), 133], [projX(38, 19, c, s), 111]]),
                fill: state.shirtColor.hex, stroke: '#000000', 'stroke-opacity': 0.16, 'stroke-width': 0.9
            }, clippedBody);

            // Shirt placket line when collar is open or low
            el('line', {
                x1: n(projX(0, 32.5, c, s)), y1: 118,
                x2: n(projX(0, 33.5, c, s)), y2: 245,
                stroke: '#000000', 'stroke-opacity': 0.12, 'stroke-width': 1.2
            }, clippedBody);

            // Neckwear (Necktie or Bow Tie)
            if (state.neckStyle === 'tie') {
                el('path', {
                    d: polyD([
                        [projX(-8, 32, c, s), 113],
                        [projX(8, 32, c, s), 113],
                        [projX(5, 33, c, s), 129],
                        [projX(-5, 33, c, s), 129]
                    ]),
                    fill: state.tieColor.hex
                }, clippedBody);
                el('path', {
                    d: polyD([
                        [projX(-5, 33, c, s), 129],
                        [projX(5, 33, c, s), 129],
                        [projX(10, 34, c, s), 280],
                        [projX(0, 34.5, c, s), 295],
                        [projX(-10, 34, c, s), 280]
                    ]),
                    fill: state.tieColor.hex
                }, clippedBody);
            } else if (state.neckStyle === 'bowtie') {
                el('path', {
                    d: polyD([[projX(-4, 32.5, c, s), 116], [projX(-27, 29, c, s), 107], [projX(-27, 29, c, s), 127], [projX(-4, 32.5, c, s), 121]]),
                    fill: state.tieColor.hex
                }, clippedBody);
                el('path', {
                    d: polyD([[projX(4, 32.5, c, s), 116], [projX(27, 29, c, s), 107], [projX(27, 29, c, s), 127], [projX(4, 32.5, c, s), 121]]),
                    fill: state.tieColor.hex
                }, clippedBody);
                el('rect', {
                    x: n(projX(0, 33, c, s) - 5.5 * Math.max(0.35, c)), y: 112,
                    width: n(11 * Math.max(0.35, c)), height: 11.5, rx: 2.5,
                    fill: state.tieColor.hex, stroke: '#ffffff', 'stroke-opacity': 0.2, 'stroke-width': 0.8
                }, clippedBody);
            }

            // 3-Piece Waistcoat
            if (state.hasVest && state.coatStyle !== 'double') {
                el('path', {
                    d: polyD([
                        [projX(-44, 24, c, s), 128],
                        [projX(-27, 26, c, s), 116],
                        [projX(0, 34, c, s), 196],
                        [projX(27, 26, c, s), 116],
                        [projX(44, 24, c, s), 128],
                        [projX(49, 28, c, s), 348],
                        [projX(10, 34, c, s), 348],
                        [projX(0, 34.5, c, s), 334],
                        [projX(-10, 34, c, s), 348],
                        [projX(-49, 28, c, s), 348]
                    ]),
                    fill: vestHex
                }, clippedBody);
                for (var vb = 0; vb < 4; vb++) {
                    el('circle', {
                        cx: n(projX(0, 34.5, c, s)), cy: 215 + vb * 26, r: 2.8,
                        fill: '#2b2e37', stroke: '#ffffff', 'stroke-opacity': 0.22, 'stroke-width': 0.7
                    }, clippedBody);
                }
            }

            // Outer Coat Front Panels (overlay shirt/vest leaving bespoke V)
            var btnAnchorY = state.coatStyle === 'tuxedo' ? 256 : (state.coatStyle === 'double' ? 228 : 244);

            // Left Coat Panel (Wearer Right)
            el('path', {
                d: 'M' + n(tSh.cx - tSh.hw - 8) + ' 96 '
                    + 'L' + n(projX(-33, 25, c, s)) + ' 96 '
                    + 'L' + n(projX(0, 34.5, c, s)) + ' ' + btnAnchorY + ' '
                    + 'L' + n(projX(0, 34.5, c, s)) + ' 396 '
                    + 'L' + n(projX(-20, 33, c, s)) + ' 438 '
                    + 'L' + n(tHem.cx - tHem.hw - 10) + ' 438 Z',
                fill: coatHex
            }, clippedBody);

            // Right Coat Panel (Wearer Left)
            el('path', {
                d: 'M' + n(tSh.cx + tSh.hw + 8) + ' 96 '
                    + 'L' + n(projX(33, 25, c, s)) + ' 96 '
                    + 'L' + n(projX(0, 34.5, c, s)) + ' ' + btnAnchorY + ' '
                    + 'L' + n(projX(0, 34.5, c, s)) + ' 396 '
                    + 'L' + n(projX(20, 33, c, s)) + ' 438 '
                    + 'L' + n(tHem.cx + tHem.hw + 10) + ' 438 Z',
                fill: coatHex
            }, clippedBody);

            // Double-Breasted Center Overlap Panel
            if (state.coatStyle === 'double') {
                el('path', {
                    d: polyD([
                        [projX(-22, 33, c, s), 205],
                        [projX(28, 32, c, s), 205],
                        [projX(30, 34, c, s), 436],
                        [projX(-22, 34, c, s), 436]
                    ]),
                    fill: coatHex
                }, clippedBody);
            }

            // Projected Coat Lapels (Notch vs Satin Peak vs Double Peak)
            var lOuterX = state.coatStyle === 'single' ? -59 : -68;
            var lStepX = state.coatStyle === 'single' ? -43 : -48;
            var lInnerX = -56;
            var lLapD = polyD([
                [projX(-33, 25, c, s), 96],
                [projX(lOuterX, 23, c, s), state.coatStyle === 'single' ? 142 : 129],
                [projX(lStepX, 27, c, s), state.coatStyle === 'single' ? 152 : 144],
                [projX(lInnerX, 25, c, s), state.coatStyle === 'single' ? 164 : 156],
                [projX(0, 34.5, c, s), btnAnchorY],
                [projX(-24, 28, c, s), 112]
            ]);
            var rLapD = polyD([
                [projX(33, 25, c, s), 96],
                [projX(-lOuterX, 23, c, s), state.coatStyle === 'single' ? 142 : 129],
                [projX(-lStepX, 27, c, s), state.coatStyle === 'single' ? 152 : 144],
                [projX(-lInnerX, 25, c, s), state.coatStyle === 'single' ? 164 : 156],
                [projX(0, 34.5, c, s), btnAnchorY],
                [projX(24, 28, c, s), 112]
            ]);
            el('path', { d: lLapD, fill: lapelHex }, clippedBody);
            el('path', { d: rLapD, fill: lapelHex }, clippedBody);
            if (state.coatStyle === 'tuxedo') {
                el('path', { d: lLapD + ' ' + rLapD, fill: 'url(#satinLapelSheen)' }, clippedBody);
            }

            // Center front coat edge stitch line
            el('line', {
                x1: n(projX(0, 34.5, c, s)), y1: btnAnchorY,
                x2: n(projX(0, 34.5, c, s)), y2: 396,
                stroke: '#000000', 'stroke-opacity': 0.28, 'stroke-width': 1.5
            }, clippedBody);

            // Coat Front Buttons
            if (state.coatStyle === 'single') {
                [256, 306].forEach(function (by) {
                    el('circle', {
                        cx: n(projX(-5, 34.5, c, s)), cy: by, r: 4.3,
                        fill: '#18191e', stroke: '#ffffff', 'stroke-opacity': 0.28, 'stroke-width': 0.8
                    }, clippedBody);
                });
            } else if (state.coatStyle === 'tuxedo') {
                el('circle', {
                    cx: n(projX(-5, 34.5, c, s)), cy: 266, r: 4.8,
                    fill: '#111216', stroke: '#ffffff', 'stroke-opacity': 0.34, 'stroke-width': 0.8
                }, clippedBody);
            } else {
                [232, 276, 320].forEach(function (by) {
                    el('circle', {
                        cx: n(projX(-20, 33.5, c, s)), cy: by, r: 4,
                        fill: '#18191e', stroke: '#ffffff', 'stroke-opacity': 0.28, 'stroke-width': 0.8
                    }, clippedBody);
                    el('circle', {
                        cx: n(projX(20, 33.5, c, s)), cy: by, r: 4,
                        fill: '#18191e', stroke: '#ffffff', 'stroke-opacity': 0.28, 'stroke-width': 0.8
                    }, clippedBody);
                });
            }

            // Breast Welt Pocket & Pocket Square on Wearer's Left Chest (dx=+36..+68)
            if (projZ(52, 27, c, s) > -10) {
                var pLeft = projX(34, 30, c, s);
                var pRight = projX(68, 22, c, s);
                if (state.squareColor.hex !== 'none') {
                    el('path', {
                        d: polyD([
                            [projX(37, 29, c, s), 196],
                            [projX(44, 28, c, s), 178],
                            [projX(54, 26, c, s), 186],
                            [projX(62, 24, c, s), 179],
                            [projX(66, 23, c, s), 201]
                        ]),
                        fill: state.squareColor.hex, stroke: '#000000', 'stroke-opacity': 0.16, 'stroke-width': 0.8
                    }, clippedBody);
                }
                el('path', {
                    d: polyD([[pLeft, 196], [pRight, 202], [pRight - 1, 208], [pLeft - 1, 202]]),
                    fill: '#000000', 'fill-opacity': 0.28
                }, clippedBody);
            }

            // Lower Hip Flap Pockets wrapping both sides
            [-1, 1].forEach(function (pSide) {
                if (projZ(pSide * 52, 22, c, s) > -12) {
                    el('path', {
                        d: polyD([
                            [projX(pSide * 30, 29, c, s), 322],
                            [projX(pSide * 66, 17, c, s), 317],
                            [projX(pSide * 67, 17, c, s), 324],
                            [projX(pSide * 31, 29, c, s), 329]
                        ]),
                        fill: '#000000', 'fill-opacity': 0.24
                    }, clippedBody);
                }
            });
        } else {
            /* -------- BACK HEMISPHERE (91° .. 269°): Coat Back, Collar Stand, Princess Seams & Vents -------- */
            var backCenter = projX(0, -34, c, s);

            // Back Shirt Collar tip + Coat Collar Stand wrapping around neck
            el('path', {
                d: polyD([
                    [projX(-30, -23, c, s), 92],
                    [backCenter, 89],
                    [projX(30, -23, c, s), 92],
                    [projX(34, -24, c, s), 102],
                    [backCenter, 99],
                    [projX(-34, -24, c, s), 102]
                ]),
                fill: state.shirtColor.hex, stroke: '#000000', 'stroke-opacity': 0.15, 'stroke-width': 0.8
            }, clippedBody);

            el('path', {
                d: polyD([
                    [projX(-36, -24, c, s), 99],
                    [backCenter, 96],
                    [projX(36, -24, c, s), 99],
                    [projX(40, -26, c, s), 116],
                    [backCenter, 114],
                    [projX(-40, -26, c, s), 116]
                ]),
                fill: lapelHex, stroke: '#000000', 'stroke-opacity': 0.22, 'stroke-width': 0.9
            }, clippedBody);

            // Satin back collar edge highlight if Tuxedo
            if (state.coatStyle === 'tuxedo') {
                el('path', {
                    d: polyD([
                        [projX(-36, -24, c, s), 99],
                        [backCenter, 96],
                        [projX(36, -24, c, s), 99],
                        [projX(40, -26, c, s), 116],
                        [backCenter, 114],
                        [projX(-40, -26, c, s), 116]
                    ]),
                    fill: 'url(#satinLapelSheen)'
                }, clippedBody);
            }

            // Center Back Tailoring Seam + Vent Split
            el('line', {
                x1: n(backCenter), y1: 114,
                x2: n(backCenter), y2: 358,
                stroke: '#000000', 'stroke-opacity': 0.34, 'stroke-width': 1.5
            }, clippedBody);

            // Bespoke Curved Princess Side-Body Seams
            [-1, 1].forEach(function (bSide) {
                var sx1 = projX(bSide * 66, -18, c, s);
                var sx2 = projX(bSide * 38, -28, c, s);
                var sx3 = projX(bSide * 54, -24, c, s);
                el('path', {
                    d: 'M' + n(sx1) + ' 132 Q' + n(sx2) + ' 260 ' + n(sx3) + ' 428',
                    fill: 'none', stroke: '#000000', 'stroke-opacity': 0.26, 'stroke-width': 1.3
                }, clippedBody);
            });

            // Twin / Center Vent Detail (Double-Breasted uses twin vents; Single uses center vent)
            if (state.coatStyle === 'double') {
                [-1, 1].forEach(function (vSide) {
                    var vx = projX(vSide * 54, -24, c, s);
                    el('path', {
                        d: polyD([[vx, 362], [vx + vSide * 5, 434], [vx - vSide * 1, 434]]),
                        fill: '#000000', 'fill-opacity': 0.38
                    }, clippedBody);
                });
            } else {
                el('path', {
                    d: polyD([[backCenter, 356], [backCenter + 6, 435], [backCenter - 3, 435]]),
                    fill: '#000000', 'fill-opacity': 0.36
                }, clippedBody);
            }
        }

        // Coat cylindrical studio shading overlay across entire jacket envelope
        el('path', { d: coatOuterD, fill: 'url(#suitDepthGrad)', 'pointer-events': 'none' }, g);

        // Coat subtle shoulder top seam at steep side profiles
        if (Math.abs(s) > 0.35) {
            el('line', {
                x1: n(projX(0, -34, c, s)), y1: 98,
                x2: n(projX(0, 32, c, s)), y2: 98,
                stroke: '#ffffff', 'stroke-opacity': 0.08, 'stroke-width': 1
            }, g);
        }
    }

    function renderMannequin() {
        var angle = normAngle(state.angleDeg);
        var rad = radOf(angle);
        var c = Math.cos(rad);
        var s = Math.sin(rad);

        var coatHex = state.coatColor.hex;
        var trouserHex = state.trouserColor.hex === 'match' ? coatHex : state.trouserColor.hex;

        if (els.stageCanvas) {
            els.stageCanvas.style.setProperty('--studio-coat-glow', coatHex);
        }

        // Draw Turntable Platter & Stand
        renderTurntable(c, s, rad);

        // Build Z-sorted 3D Draw List: Legs/Shoes, Arms, Torso
        var scene = els.sceneGroup;
        if (scene) {
            scene.innerHTML = '';

            var renderQueue = [
                {
                    // Trousers & shoes stay tucked inside coat skirt at all angles while preserving left/right leg depth sort
                    depth: -60 + projZ(-39, 0, c, s) * 0.1,
                    draw: function (p) { drawShoeAndLeg(p, -1, c, s, trouserHex); }
                },
                {
                    depth: -60 + projZ(39, 0, c, s) * 0.1,
                    draw: function (p) { drawShoeAndLeg(p, 1, c, s, trouserHex); }
                },
                {
                    depth: projZ(-96, 2, c, s),
                    draw: function (p) { drawArm(p, -1, c, s); }
                },
                {
                    depth: projZ(96, 2, c, s),
                    draw: function (p) { drawArm(p, 1, c, s); }
                },
                {
                    depth: 0,
                    draw: function (p) { drawTorsoAndTailoring(p, c, s, 'studioTorsoClip'); }
                }
            ];

            renderQueue.sort(function (a, b) {
                return a.depth - b.depth;
            });

            for (var i = 0; i < renderQueue.length; i++) {
                renderQueue[i].draw(scene);
            }
        }

        // Waistcoat & Tie UI control disabled state sync
        if (els.vestColorWrap) {
            els.vestColorWrap.style.opacity = state.hasVest ? '1' : '0.45';
            els.vestColorWrap.style.pointerEvents = state.hasVest ? 'auto' : 'none';
        }
        if (els.vestStateText) {
            els.vestStateText.textContent = state.hasVest ? 'Included' : '2-Piece Only';
        }
        if (els.vestToggle) {
            els.vestToggle.checked = state.hasVest;
        }
        if (els.tieColorWrap) {
            els.tieColorWrap.style.opacity = state.neckStyle === 'none' ? '0.45' : '1';
            els.tieColorWrap.style.pointerEvents = state.neckStyle === 'none' ? 'none' : 'auto';
        }

        updateAngleUI(angle);
        updateReadouts();
    }

    function updateAngleUI(angle) {
        if (els.angleRange) els.angleRange.value = String(angle);
        if (els.angleDeg) els.angleDeg.innerHTML = angle + '&deg;';
        if (els.angleBadge) els.angleBadge.textContent = angleLabel(angle);

        for (var i = 0; i < els.angleBtns.length; i++) {
            var target = Number(els.angleBtns[i].getAttribute('data-angle'));
            var diff = Math.abs(angle - target);
            var wrapDiff = Math.min(diff, 360 - diff);
            els.angleBtns[i].classList.toggle('is-active', wrapDiff <= 14);
        }
    }

    /* ---------------- Rotation Animation & Drag Controls ---------------- */

    function stopSpin() {
        state.isSpinning = false;
        if (spinRaf) {
            window.cancelAnimationFrame(spinRaf);
            spinRaf = null;
        }
        if (els.spinBtn) {
            els.spinBtn.classList.remove('is-active');
            var span = els.spinBtn.querySelector('span');
            if (span) span.textContent = '360° Spin';
        }
    }

    function startSpin() {
        stopTween();
        stopInertia();
        state.isSpinning = true;
        if (els.spinBtn) {
            els.spinBtn.classList.add('is-active');
            var span = els.spinBtn.querySelector('span');
            if (span) span.textContent = 'Pause Spin';
        }
        var lastTs = null;
        function tick(ts) {
            if (!state.isSpinning) return;
            if (lastTs !== null) {
                var dt = Math.min(48, ts - lastTs);
                state.angleDeg = (state.angleDeg + dt * 0.055) % 360;
                renderMannequin();
            }
            lastTs = ts;
            spinRaf = window.requestAnimationFrame(tick);
        }
        spinRaf = window.requestAnimationFrame(tick);
    }

    function stopTween() {
        if (tweenRaf) {
            window.cancelAnimationFrame(tweenRaf);
            tweenRaf = null;
        }
    }

    function stopInertia() {
        if (inertiaRaf) {
            window.cancelAnimationFrame(inertiaRaf);
            inertiaRaf = null;
        }
    }

    function animateToAngle(targetDeg) {
        stopSpin();
        stopInertia();
        stopTween();

        var start = normAngle(state.angleDeg);
        var delta = ((targetDeg - start + 540) % 360) - 180;
        if (Math.abs(delta) < 1) {
            state.angleDeg = targetDeg;
            renderMannequin();
            return;
        }

        var duration = 360;
        var t0 = null;
        function step(ts) {
            if (t0 === null) t0 = ts;
            var p = clamp((ts - t0) / duration, 0, 1);
            var ease = 1 - Math.pow(1 - p, 3);
            state.angleDeg = normAngle(start + delta * ease);
            renderMannequin();
            if (p < 1) {
                tweenRaf = window.requestAnimationFrame(step);
            } else {
                state.angleDeg = targetDeg;
                renderMannequin();
                tweenRaf = null;
            }
        }
        tweenRaf = window.requestAnimationFrame(step);
    }

    function bindDragRotation() {
        var canvas = els.stageCanvas;
        if (!canvas) return;

        var dragging = false;
        var lastX = 0;
        var velocity = 0;
        var lastMoveTs = 0;

        canvas.addEventListener('pointerdown', function (e) {
            if (e.button && e.button !== 0) return;
            stopSpin();
            stopTween();
            stopInertia();
            dragging = true;
            lastX = e.clientX;
            velocity = 0;
            lastMoveTs = performance.now();
            canvas.classList.add('is-dragging');
            if (canvas.setPointerCapture) {
                try { canvas.setPointerCapture(e.pointerId); } catch (err) { }
            }
        });

        canvas.addEventListener('pointermove', function (e) {
            if (!dragging) return;
            var dx = e.clientX - lastX;
            var now = performance.now();
            var dt = Math.max(8, now - lastMoveTs);
            lastX = e.clientX;
            lastMoveTs = now;

            // Drag right rotates view cleanly around mannequin
            var stepDeg = -dx * 0.85;
            state.angleDeg = (state.angleDeg + stepDeg + 360) % 360;
            velocity = (stepDeg / dt) * 16;
            renderMannequin();
        });

        function endDrag() {
            if (!dragging) return;
            dragging = false;
            canvas.classList.remove('is-dragging');

            if (Math.abs(velocity) > 0.6) {
                function glide() {
                    velocity *= 0.92;
                    if (Math.abs(velocity) < 0.18) {
                        inertiaRaf = null;
                        return;
                    }
                    state.angleDeg = (state.angleDeg + velocity + 360) % 360;
                    renderMannequin();
                    inertiaRaf = window.requestAnimationFrame(glide);
                }
                inertiaRaf = window.requestAnimationFrame(glide);
            }
        }

        canvas.addEventListener('pointerup', endDrag);
        canvas.addEventListener('pointercancel', endDrag);
    }

    /* ---------------- Control Selection & Readouts ---------------- */

    function setActiveControl(control, matchAttr, matchValue) {
        var buttons = root.querySelectorAll('[data-control="' + control + '"]');
        for (var i = 0; i < buttons.length; i++) {
            var isMatch = buttons[i].getAttribute(matchAttr) === matchValue;
            buttons[i].classList.toggle('is-active', isMatch);
        }
        var wheel = root.querySelector('[data-color-wheel="' + control + '"]');
        if (wheel) {
            var wrap = wheel.closest('.studio-wheel-swatch');
            if (wrap) wrap.classList.remove('is-active');
        }
    }

    function applyWheelSelection(input) {
        var control = input.getAttribute('data-color-wheel');
        var hex = (input.value || '#7c1722').toLowerCase();
        if (!control) return;

        setCustomLookTitle();

        var label = 'Custom (' + hex.toUpperCase() + ')';
        var buttons = root.querySelectorAll('[data-control="' + control + '"]');
        for (var i = 0; i < buttons.length; i++) {
            buttons[i].classList.remove('is-active');
        }
        var wrap = input.closest('.studio-wheel-swatch');
        if (wrap) {
            wrap.classList.add('is-active');
            wrap.style.setProperty('--wheel-picked', hex);
        }

        if (control === 'coatColor') {
            state.coatColor = {
                name: label,
                hex: hex,
                shade: shadeColor(hex, 0.72),
                lapel: liftColor(hex, 18)
            };
        } else if (control === 'shirtColor') {
            state.shirtColor = {
                name: label,
                hex: hex,
                shade: shadeColor(hex, 0.85)
            };
        } else if (control === 'vestColor') {
            state.vestColor = { name: label, hex: hex };
        } else if (control === 'trouserColor') {
            state.trouserColor = { name: label, hex: hex };
        } else if (control === 'tieColor') {
            state.tieColor = { name: label, hex: hex };
        } else if (control === 'squareColor') {
            state.squareColor = { name: label, hex: hex };
        } else if (control === 'shoeColor') {
            state.shoeColor = {
                name: label,
                hex: hex,
                sole: shadeColor(hex, 0.55),
                highlight: liftColor(hex, 42)
            };
        }
    }

    function selectControlByName(control, name) {
        var btn = root.querySelector('[data-control="' + control + '"][data-name="' + name + '"]');
        if (!btn) {
            return false;
        }
        applyButtonSelection(btn, false);
        return true;
    }

    function applyButtonSelection(btn, markCustom) {
        var control = btn.getAttribute('data-control');
        if (!control) {
            return;
        }

        if (markCustom !== false) {
            setCustomLookTitle();
        }

        if (control === 'coatStyle') {
            state.coatStyle = btn.getAttribute('data-value') || 'single';
            setActiveControl('coatStyle', 'data-value', state.coatStyle);
        } else if (control === 'neckStyle') {
            state.neckStyle = btn.getAttribute('data-value') || 'tie';
            setActiveControl('neckStyle', 'data-value', state.neckStyle);
        } else if (control === 'coatColor') {
            state.coatColor = {
                name: btn.getAttribute('data-name') || 'Obsidian Black',
                hex: btn.getAttribute('data-hex') || '#141519',
                shade: btn.getAttribute('data-shade') || '#0a0b0e',
                lapel: btn.getAttribute('data-lapel') || '#1c1d24'
            };
            setActiveControl('coatColor', 'data-name', state.coatColor.name);
        } else if (control === 'shirtColor') {
            state.shirtColor = {
                name: btn.getAttribute('data-name') || 'Crisp White',
                hex: btn.getAttribute('data-hex') || '#f8f9fb',
                shade: btn.getAttribute('data-shade') || '#dce0e8'
            };
            setActiveControl('shirtColor', 'data-name', state.shirtColor.name);
        } else if (control === 'vestColor') {
            state.vestColor = {
                name: btn.getAttribute('data-name') || 'Matching Coat',
                hex: btn.getAttribute('data-hex') || 'match'
            };
            setActiveControl('vestColor', 'data-name', state.vestColor.name);
        } else if (control === 'trouserColor') {
            state.trouserColor = {
                name: btn.getAttribute('data-name') || 'Matching Coat',
                hex: btn.getAttribute('data-hex') || 'match'
            };
            setActiveControl('trouserColor', 'data-name', state.trouserColor.name);
        } else if (control === 'tieColor') {
            state.tieColor = {
                name: btn.getAttribute('data-name') || 'Onyx Black',
                hex: btn.getAttribute('data-hex') || '#16171c'
            };
            setActiveControl('tieColor', 'data-name', state.tieColor.name);
        } else if (control === 'squareColor') {
            state.squareColor = {
                name: btn.getAttribute('data-name') || 'Crisp White',
                hex: btn.getAttribute('data-hex') || '#f8f9fb'
            };
            setActiveControl('squareColor', 'data-name', state.squareColor.name);
        } else if (control === 'shoeColor') {
            state.shoeColor = {
                name: btn.getAttribute('data-name') || 'Patent Black',
                hex: btn.getAttribute('data-hex') || '#131418',
                sole: btn.getAttribute('data-sole') || '#050507',
                highlight: btn.getAttribute('data-highlight') || '#3b3f4b'
            };
            setActiveControl('shoeColor', 'data-name', state.shoeColor.name);
        } else if (control === 'watchStyle') {
            state.watchStyle = {
                name: btn.getAttribute('data-name') || 'Rose Gold / Black',
                bezel: btn.getAttribute('data-bezel') || '#d19a78',
                dial: btn.getAttribute('data-dial') || '#14151a',
                strap: btn.getAttribute('data-strap') || '#1a1817'
            };
            setActiveControl('watchStyle', 'data-name', state.watchStyle.name);
        }
    }

    function setCustomLookTitle() {
        state.presetName = 'Custom Bespoke Look';
        for (var i = 0; i < els.presetBtns.length; i++) {
            els.presetBtns[i].classList.remove('is-active');
        }
    }

    function updateReadouts() {
        if (els.presetLabel) {
            els.presetLabel.textContent = state.presetName;
        }

        if (els.labels.coatColor) els.labels.coatColor.textContent = state.coatColor.name;
        if (els.labels.shirtColor) els.labels.shirtColor.textContent = state.shirtColor.name;
        if (els.labels.vestColor) els.labels.vestColor.textContent = state.vestColor.name;
        if (els.labels.trouserColor) els.labels.trouserColor.textContent = state.trouserColor.name;
        if (els.labels.tieColor) els.labels.tieColor.textContent = state.tieColor.name;
        if (els.labels.squareColor) els.labels.squareColor.textContent = state.squareColor.name;
        if (els.labels.shoeColor) els.labels.shoeColor.textContent = state.shoeColor.name;
        if (els.labels.watchStyle) els.labels.watchStyle.textContent = state.watchStyle.name;

        var neckDesc = state.neckStyle === 'none'
            ? 'Open Collar'
            : (state.tieColor.name + ' ' + NECK_LABELS[state.neckStyle].toLowerCase());

        if (els.specs.coat) els.specs.coat.textContent = state.coatColor.name;
        if (els.specs.shirt) els.specs.shirt.textContent = state.shirtColor.name;
        if (els.specs.neck) {
            els.specs.neck.textContent = state.neckStyle === 'none' ? 'Open Collar' : state.tieColor.name;
        }
        if (els.specs.shoes) els.specs.shoes.textContent = state.shoeColor.name;
        if (els.specs.watch) els.specs.watch.textContent = state.watchStyle.name.split('/')[0].trim();

        var trouserLabel = state.trouserColor.hex === 'match'
            ? (state.coatColor.name + ' (matching coat)')
            : state.trouserColor.name;

        var vestPart = (state.hasVest && state.coatStyle !== 'double')
            ? ((state.vestColor.hex === 'match' ? state.coatColor.name : state.vestColor.name) + ' waistcoat, ')
            : 'No waistcoat (2-piece), ';

        var squarePart = state.squareColor.hex === 'none'
            ? 'No pocket square'
            : (state.squareColor.name + ' pocket square');

        var watchPart = state.watchStyle.bezel === 'none'
            ? 'No wristwatch'
            : (state.watchStyle.name + ' wristwatch');

        var summary = (STYLE_LABELS[state.coatStyle] || 'Single-Breasted') + ' ' + state.coatColor.name + ' coat, '
            + state.shirtColor.name + ' shirt, '
            + vestPart
            + trouserLabel + ' trousers, '
            + neckDesc + ', '
            + squarePart + ', '
            + state.shoeColor.name + ' shoes & belt, '
            + watchPart + '.';

        if (els.summaryText) {
            els.summaryText.textContent = summary;
        }

        if (els.contactBtn) {
            els.contactBtn.setAttribute('href', 'contact.php?look=' + encodeURIComponent(summary));
        }

        if (els.whatsappBtn && whatsappNumber) {
            var waText = 'Hello Uncle Danborg! I designed this look in your Suit Studio and would like to book a fitting / inquire about pricing:\n\n' + summary;
            els.whatsappBtn.setAttribute(
                'href',
                'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(waText)
            );
        }
    }

    function applyPreset(index) {
        var preset = presets[index];
        if (!preset) {
            return;
        }

        state.presetName = preset.label;
        state.coatStyle = preset.coatStyle;
        setActiveControl('coatStyle', 'data-value', state.coatStyle);

        state.hasVest = Boolean(preset.hasVest);
        state.neckStyle = preset.neckStyle;
        setActiveControl('neckStyle', 'data-value', state.neckStyle);

        selectControlByName('coatColor', preset.coatColor);
        selectControlByName('shirtColor', preset.shirtColor);
        selectControlByName('trouserColor', preset.trouserColor);
        selectControlByName('vestColor', preset.vestColor);
        selectControlByName('tieColor', preset.tieColor);
        selectControlByName('squareColor', preset.squareColor);
        selectControlByName('shoeColor', preset.shoeColor);
        selectControlByName('watchStyle', preset.watchStyle);

        for (var i = 0; i < els.presetBtns.length; i++) {
            var idx = Number(els.presetBtns[i].getAttribute('data-preset-index'));
            els.presetBtns[i].classList.toggle('is-active', idx === index);
        }

        renderMannequin();
    }

    function pickRandom(control) {
        var list = root.querySelectorAll('[data-control="' + control + '"]');
        if (!list.length) {
            return;
        }
        var picked = list[Math.floor(Math.random() * list.length)];
        applyButtonSelection(picked, true);
    }

    function randomizeLook() {
        setCustomLookTitle();
        pickRandom('coatStyle');
        pickRandom('coatColor');
        pickRandom('shirtColor');
        pickRandom('trouserColor');
        pickRandom('vestColor');
        pickRandom('neckStyle');
        pickRandom('tieColor');
        pickRandom('squareColor');
        pickRandom('shoeColor');
        pickRandom('watchStyle');
        state.hasVest = Math.random() > 0.35;
        renderMannequin();
    }

    /* ---------------- Event Bindings ---------------- */

    for (var t = 0; t < els.tabs.length; t++) {
        els.tabs[t].addEventListener('click', function () {
            var target = this.getAttribute('data-tab');
            for (var i = 0; i < els.tabs.length; i++) {
                var active = els.tabs[i] === this;
                els.tabs[i].classList.toggle('is-active', active);
                els.tabs[i].setAttribute('aria-selected', active ? 'true' : 'false');
            }
            for (var p = 0; p < els.panels.length; p++) {
                els.panels[p].classList.toggle('is-active', els.panels[p].getAttribute('data-panel') === target);
            }
        });
    }

    root.addEventListener('click', function (evt) {
        var btn = evt.target.closest('[data-control]');
        if (btn && root.contains(btn)) {
            applyButtonSelection(btn, true);
            renderMannequin();
            return;
        }

        var presetBtn = evt.target.closest('[data-preset-index]');
        if (presetBtn && root.contains(presetBtn)) {
            applyPreset(Number(presetBtn.getAttribute('data-preset-index')));
            return;
        }

        var angleBtn = evt.target.closest('[data-angle]');
        if (angleBtn && root.contains(angleBtn)) {
            animateToAngle(Number(angleBtn.getAttribute('data-angle')));
        }
    });

    function onWheelEvent(evt) {
        var wheel = evt.target && evt.target.closest ? evt.target.closest('[data-color-wheel]') : null;
        if (wheel && root.contains(wheel)) {
            applyWheelSelection(wheel);
            renderMannequin();
        }
    }
    root.addEventListener('input', onWheelEvent);
    root.addEventListener('change', onWheelEvent);

    if (els.vestToggle) {
        els.vestToggle.addEventListener('change', function () {
            setCustomLookTitle();
            state.hasVest = Boolean(this.checked);
            renderMannequin();
        });
    }

    if (els.angleRange) {
        els.angleRange.addEventListener('input', function () {
            stopSpin();
            stopTween();
            stopInertia();
            state.angleDeg = Number(this.value) || 0;
            renderMannequin();
        });
    }

    if (els.spinBtn) {
        els.spinBtn.addEventListener('click', function () {
            if (state.isSpinning) {
                stopSpin();
            } else {
                startSpin();
            }
        });
    }

    if (els.randomBtn) {
        els.randomBtn.addEventListener('click', randomizeLook);
    }

    if (els.resetBtn) {
        els.resetBtn.addEventListener('click', function () {
            animateToAngle(0);
            applyPreset(0);
        });
    }

    if (els.zoomBtn && els.stageCanvas) {
        els.zoomBtn.addEventListener('click', function () {
            var zoomed = els.stageCanvas.classList.toggle('is-zoomed');
            els.zoomBtn.classList.toggle('is-active', zoomed);
            var span = els.zoomBtn.querySelector('span');
            if (span) {
                span.textContent = zoomed ? 'Full Look' : 'Close-Up';
            }
        });
    }

    if (els.copyBtn && els.summaryText) {
        els.copyBtn.addEventListener('click', function () {
            var text = els.summaryText.textContent.trim();
            if (!text) return;
            var btn = els.copyBtn;
            var setDone = function () {
                btn.textContent = 'Copied!';
                btn.classList.add('is-copied');
                window.setTimeout(function () {
                    btn.textContent = 'Copy Look';
                    btn.classList.remove('is-copied');
                }, 1600);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(setDone).catch(setDone);
            } else {
                setDone();
            }
        });
    }

    bindDragRotation();

    // Initialize default look & turntable
    if (presets.length) {
        applyPreset(0);
    } else {
        renderMannequin();
    }
})();
