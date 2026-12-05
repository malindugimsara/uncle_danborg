/* =========================================================
 * Uncle Danborg — Interactive Suit & Outfit Studio
 * Live layered SVG mannequin customization & booking flow
 * ========================================================= */

(function () {
    'use strict';

    var root = document.getElementById('suitStudioRoot');
    if (!root) {
        return;
    }

    var LAPEL_PATHS = {
        single: {
            left: 'M176 98 L149 144 L166 154 L154 166 L210 245 L186 112 Z',
            right: 'M244 98 L271 144 L254 154 L266 166 L210 245 L234 112 Z'
        },
        tuxedo: {
            left: 'M176 98 L142 132 L162 146 L152 158 L210 256 L186 112 Z',
            right: 'M244 98 L278 132 L258 146 L268 158 L210 256 L234 112 Z'
        },
        double: {
            left: 'M176 98 L141 130 L161 146 L150 158 L205 232 L186 112 Z',
            right: 'M244 98 L279 130 L259 146 L270 158 L215 232 L234 112 Z'
        }
    };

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
        randomBtn: document.getElementById('studioRandomBtn'),
        resetBtn: document.getElementById('studioResetBtn'),
        zoomBtn: document.getElementById('studioZoomBtn'),
        copyBtn: document.getElementById('studioCopyBtn'),
        stageCanvas: document.getElementById('studioStageCanvas'),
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
        },
        svg: {
            sleeveL: document.getElementById('svgSleeveLeft'),
            sleeveR: document.getElementById('svgSleeveRight'),
            coatL: document.getElementById('svgCoatLeft'),
            coatR: document.getElementById('svgCoatRight'),
            coatOverlap: document.getElementById('svgCoatOverlap'),
            lapelL: document.getElementById('svgLapelLeft'),
            lapelR: document.getElementById('svgLapelRight'),
            lapelSatin: document.getElementById('svgLapelSatinOverlay'),
            btnsSingle: document.getElementById('svgCoatButtonsSingle'),
            btnsTux: document.getElementById('svgCoatButtonsTux'),
            btnsDouble: document.getElementById('svgCoatButtonsDouble'),
            shirtBody: document.getElementById('svgShirtBody'),
            collarL: document.getElementById('svgShirtCollarL'),
            collarR: document.getElementById('svgShirtCollarR'),
            cuffL: document.getElementById('svgCuffLeft'),
            cuffR: document.getElementById('svgCuffRight'),
            vestGroup: document.getElementById('svgWaistcoatGroup'),
            vestBody: document.getElementById('svgWaistcoatBody'),
            trouserL: document.getElementById('svgTrouserLeft'),
            trouserR: document.getElementById('svgTrouserRight'),
            necktieGroup: document.getElementById('svgNecktieGroup'),
            tieKnot: document.getElementById('svgTieKnot'),
            tieBlade: document.getElementById('svgTieBlade'),
            bowtieGroup: document.getElementById('svgBowtieGroup'),
            bowL: document.getElementById('svgBowLeft'),
            bowR: document.getElementById('svgBowRight'),
            bowKnot: document.getElementById('svgBowKnot'),
            pocketSquare: document.getElementById('svgPocketSquare'),
            shoeL: document.getElementById('svgShoeLeft'),
            shoeR: document.getElementById('svgShoeRight'),
            soleL: document.getElementById('svgShoeSoleLeft'),
            soleR: document.getElementById('svgShoeSoleRight'),
            sheenL: document.getElementById('svgShoeSheenLeft'),
            sheenR: document.getElementById('svgShoeSheenRight'),
            beltStrap: document.getElementById('svgBeltStrap'),
            beltBuckle: document.getElementById('svgBeltBuckle'),
            beltProng: document.getElementById('svgBeltProng'),
            watchGroup: document.getElementById('svgWatchGroup'),
            watchStrap: document.getElementById('svgWatchStrap'),
            watchBezel: document.getElementById('svgWatchBezel'),
            watchDial: document.getElementById('svgWatchDial')
        }
    };

    var state = {
        presetName: 'Uncle Danborg Crimson',
        coatStyle: 'single',
        coatColor: { name: 'Danborg Crimson', hex: '#7c1722', lapel: '#911c29' },
        shirtColor: { name: 'Crisp White', hex: '#f8f9fb' },
        trouserColor: { name: 'Obsidian Black', hex: '#141519' },
        hasVest: true,
        vestColor: { name: 'Obsidian Black', hex: '#17181d' },
        neckStyle: 'tie',
        tieColor: { name: 'Onyx Black', hex: '#16171c' },
        squareColor: { name: 'Crisp White', hex: '#f8f9fb' },
        shoeColor: { name: 'Patent Black', hex: '#131418', sole: '#050507', highlight: '#3b3f4b' },
        watchStyle: { name: 'Rose Gold / Black', bezel: '#d19a78', dial: '#14151a', strap: '#1a1817' }
    };

    function setActiveControl(control, matchAttr, matchValue) {
        var buttons = root.querySelectorAll('[data-control="' + control + '"]');
        for (var i = 0; i < buttons.length; i++) {
            var isMatch = buttons[i].getAttribute(matchAttr) === matchValue;
            buttons[i].classList.toggle('is-active', isMatch);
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
                lapel: btn.getAttribute('data-lapel') || '#1c1d24'
            };
            setActiveControl('coatColor', 'data-name', state.coatColor.name);
        } else if (control === 'shirtColor') {
            state.shirtColor = {
                name: btn.getAttribute('data-name') || 'Crisp White',
                hex: btn.getAttribute('data-hex') || '#f8f9fb'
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

    function renderMannequin() {
        var svg = els.svg;
        var coatHex = state.coatColor.hex;
        var lapelHex = state.coatStyle === 'tuxedo' ? '#14151b' : state.coatColor.lapel;
        var trouserHex = state.trouserColor.hex === 'match' ? coatHex : state.trouserColor.hex;
        var vestHex = state.vestColor.hex === 'match' ? coatHex : state.vestColor.hex;

        if (els.stageCanvas) {
            els.stageCanvas.style.setProperty('--studio-coat-glow', coatHex);
        }

        // Coat fill & lapel silhouette
        svg.sleeveL.setAttribute('fill', coatHex);
        svg.sleeveR.setAttribute('fill', coatHex);
        svg.coatL.setAttribute('fill', coatHex);
        svg.coatR.setAttribute('fill', coatHex);
        svg.coatOverlap.setAttribute('fill', coatHex);

        var paths = LAPEL_PATHS[state.coatStyle] || LAPEL_PATHS.single;
        svg.lapelL.setAttribute('d', paths.left);
        svg.lapelR.setAttribute('d', paths.right);
        svg.lapelL.setAttribute('fill', lapelHex);
        svg.lapelR.setAttribute('fill', lapelHex);

        if (state.coatStyle === 'tuxedo') {
            svg.lapelSatin.setAttribute('d', paths.left + ' ' + paths.right);
            svg.lapelSatin.style.display = 'block';
        } else {
            svg.lapelSatin.style.display = 'none';
        }

        svg.coatOverlap.style.display = state.coatStyle === 'double' ? 'block' : 'none';
        svg.btnsSingle.style.display = state.coatStyle === 'single' ? 'block' : 'none';
        svg.btnsTux.style.display = state.coatStyle === 'tuxedo' ? 'block' : 'none';
        svg.btnsDouble.style.display = state.coatStyle === 'double' ? 'block' : 'none';

        // Shirt & Cuffs
        svg.shirtBody.setAttribute('fill', state.shirtColor.hex);
        svg.collarL.setAttribute('fill', state.shirtColor.hex);
        svg.collarR.setAttribute('fill', state.shirtColor.hex);
        svg.cuffL.setAttribute('fill', state.shirtColor.hex);
        svg.cuffR.setAttribute('fill', state.shirtColor.hex);

        // Waistcoat
        if (state.hasVest && state.coatStyle !== 'double') {
            svg.vestGroup.style.display = 'block';
            svg.vestBody.setAttribute('fill', vestHex);
        } else {
            svg.vestGroup.style.display = 'none';
        }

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

        // Trousers
        svg.trouserL.setAttribute('fill', trouserHex);
        svg.trouserR.setAttribute('fill', trouserHex);

        // Neckwear
        svg.necktieGroup.style.display = state.neckStyle === 'tie' ? 'block' : 'none';
        svg.bowtieGroup.style.display = state.neckStyle === 'bowtie' ? 'block' : 'none';
        svg.tieKnot.setAttribute('fill', state.tieColor.hex);
        svg.tieBlade.setAttribute('fill', state.tieColor.hex);
        svg.bowL.setAttribute('fill', state.tieColor.hex);
        svg.bowR.setAttribute('fill', state.tieColor.hex);
        svg.bowKnot.setAttribute('fill', state.tieColor.hex);

        if (els.tieColorWrap) {
            els.tieColorWrap.style.opacity = state.neckStyle === 'none' ? '0.45' : '1';
            els.tieColorWrap.style.pointerEvents = state.neckStyle === 'none' ? 'none' : 'auto';
        }

        // Pocket square
        if (state.squareColor.hex === 'none') {
            svg.pocketSquare.style.display = 'none';
        } else {
            svg.pocketSquare.style.display = 'block';
            svg.pocketSquare.setAttribute('fill', state.squareColor.hex);
        }

        // Dress shoes & matching belt
        svg.shoeL.setAttribute('fill', state.shoeColor.hex);
        svg.shoeR.setAttribute('fill', state.shoeColor.hex);
        svg.soleL.setAttribute('fill', state.shoeColor.sole);
        svg.soleR.setAttribute('fill', state.shoeColor.sole);
        svg.sheenL.setAttribute('stroke', state.shoeColor.highlight);
        svg.sheenR.setAttribute('stroke', state.shoeColor.highlight);
        svg.beltStrap.setAttribute('fill', state.shoeColor.hex);

        var buckleMetal = state.watchStyle.bezel !== 'none' ? state.watchStyle.bezel : '#c9cdd6';
        svg.beltBuckle.setAttribute('stroke', buckleMetal);
        svg.beltProng.setAttribute('stroke', buckleMetal);

        // Wristwatch
        if (state.watchStyle.bezel === 'none') {
            svg.watchGroup.style.display = 'none';
        } else {
            svg.watchGroup.style.display = 'block';
            svg.watchStrap.setAttribute('fill', state.watchStyle.strap);
            svg.watchBezel.setAttribute('fill', state.watchStyle.bezel);
            svg.watchDial.setAttribute('fill', state.watchStyle.dial);
        }

        updateReadouts();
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

    // Event Bindings: Category Tabs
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

    // Event Bindings: Swatches & Style Choices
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
        }
    });

    if (els.vestToggle) {
        els.vestToggle.addEventListener('change', function () {
            setCustomLookTitle();
            state.hasVest = Boolean(this.checked);
            renderMannequin();
        });
    }

    if (els.randomBtn) {
        els.randomBtn.addEventListener('click', randomizeLook);
    }

    if (els.resetBtn) {
        els.resetBtn.addEventListener('click', function () {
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

    // Initialize default look
    if (presets.length) {
        applyPreset(0);
    } else {
        renderMannequin();
    }
})();
