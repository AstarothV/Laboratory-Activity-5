<!-- Pattern Overlay -->
<div id="patternOverlay"></div>

<!-- Settings Button -->
<div class="settings-btn" id="settingsBtn">⚙</div>

<!-- Settings Panel -->
<div class="settings-panel" id="settingsPanel">
    <h3>Settings</h3>

    <div class="settings-section">
        <label class="settings-label">Dark Mode</label>
        <div class="toggle-row">
            <span class="toggle-text" id="modeLabel">Dark</span>
            <div class="toggle" id="darkToggle">
                <div class="toggle-thumb"></div>
            </div>
        </div>
    </div>

    <div class="settings-section">
        <label class="settings-label">Background Pattern</label>
        <div class="pattern-grid">
            <div class="pattern-btn active" data-pattern="none">None</div>
            <div class="pattern-btn" data-pattern="cross">✕ Cross</div>
            <div class="pattern-btn" data-pattern="lines">≡ Lines</div>
            <div class="pattern-btn" data-pattern="dots">· Dots</div>
            <div class="pattern-btn pattern-img-btn" data-pattern="image" id="patternImageBtn">
                🖼 Image
                <input type="file" id="bgImageInput" accept="image/*" />
            </div>
        </div>
        <p class="hint-text" id="imageHint" style="display:none;">Image loaded ✓</p>
    </div>


</div>

<style>
body {
    position: relative;
}

#patternOverlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    pointer-events: none;
    z-index: 1;
    opacity: 0;
    transition: opacity 0.4s ease;
    background-size: auto;
    background-position: center;
}

.settings-btn {
    position: fixed;
    bottom: 24px;
    left: 24px;
    width: 44px;
    height: 44px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    cursor: pointer;
    z-index: 1000;
    transition: all 0.3s ease;
    box-shadow: 0 4px 16px rgba(0,0,0,0.3);
    user-select: none;
}

.settings-btn:hover {
    background: rgba(255,255,255,0.15);
    transform: rotate(30deg);
}

/* Glassmorphism panel — same as login card */
.settings-panel {
    position: fixed;
    bottom: 80px;
    left: 24px;
    width: 240px;
    max-height: 80vh;
    overflow-y: auto;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 20px;
    z-index: 1001;
    box-shadow: 0 8px 32px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.1);
    transform: translateY(10px);
    opacity: 0;
    pointer-events: none;
    transition: all 0.3s ease;
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,0.1) transparent;
}

.settings-panel::-webkit-scrollbar { width: 4px; }
.settings-panel::-webkit-scrollbar-track { background: transparent; }
.settings-panel::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }

.settings-panel.open {
    transform: translateY(0);
    opacity: 1;
    pointer-events: all;
}

.settings-panel h3 {
    font-family: 'Fraunces', serif;
    font-size: 1rem;
    color: #fff;
    margin-bottom: 16px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}

.settings-section { margin-bottom: 18px; }

.settings-label {
    display: block;
    color: rgba(255,255,255,0.5);
    font-size: 0.68rem;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 8px;
}

/* Toggle */
.toggle-row { display: flex; align-items: center; justify-content: space-between; }
.toggle-text { color: #fff; font-size: 0.8rem; }

.toggle {
    width: 44px; height: 24px;
    background: #5b3d7a;
    border-radius: 20px;
    position: relative;
    cursor: pointer;
    transition: background 0.3s ease;
    border: 1px solid rgba(255,255,255,0.1);
}

.toggle.off { background: rgba(255,255,255,0.15); }

.toggle-thumb {
    position: absolute;
    top: 2px; left: 2px;
    width: 18px; height: 18px;
    background: #fff;
    border-radius: 50%;
    transition: transform 0.3s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.3);
}

.toggle:not(.off) .toggle-thumb { transform: translateX(20px); }
.toggle.off .toggle-thumb { transform: translateX(0); }

/* Pattern buttons */
.pattern-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6px;
}

.pattern-btn {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 8px;
    padding: 8px;
    text-align: center;
    cursor: pointer;
    font-size: 0.72rem;
    color: rgba(255,255,255,0.5);
    transition: all 0.2s ease;
    font-family: 'DM Mono', monospace;
    position: relative;
    overflow: hidden;
}

.pattern-btn:hover {
    background: rgba(91,61,122,0.15);
    border-color: rgba(91,61,122,0.4);
    color: #fff;
}

.pattern-btn.active {
    background: rgba(91,61,122,0.25);
    border-color: rgba(91,61,122,0.6);
    color: #fff;
}

.pattern-img-btn input[type=file] {
    position: absolute;
    opacity: 0;
    top: 0; left: 0;
    width: 100%; height: 100%;
    cursor: pointer;
}

.hint-text {
    color: rgba(255,255,255,0.35);
    font-size: 0.65rem;
    margin-top: 6px;
    text-align: center;
}



/* ===================== */
/*     LIGHT MODE        */
/* ===================== */
body.light-mode {
    color: #1a1a2e !important;
    background: linear-gradient(135deg, #f5f5f5, #e8e8e8, #f0f0f0) !important;
    background-attachment: fixed !important;
}

body.light-mode::before {
    display: none !important;
}

body.light-mode .card,
body.light-mode .login-box,
body.light-mode .stat-card {
    background: rgba(255,255,255,0.75) !important;
    border-color: rgba(0,0,0,0.1) !important;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1), inset 0 1px 0 rgba(255,255,255,0.8) !important;
}

body.light-mode h1,
body.light-mode h2,
body.light-mode .stat-number,
body.light-mode .info-value { color: #1a1a2e !important; }

body.light-mode .subtitle,
body.light-mode .info-label,
body.light-mode .stat-label,
body.light-mode .footer-text { color: rgba(0,0,0,0.5) !important; }

body.light-mode input[type=text],
body.light-mode input[type=password] {
    background: rgba(255,255,255,0.6) !important;
    border-color: rgba(0,0,0,0.15) !important;
    color: #1a1a2e !important;
}

body.light-mode input::placeholder { color: rgba(0,0,0,0.4) !important; }
body.light-mode .notice { background: rgba(14,165,233,0.12) !important; color: rgba(0,0,0,0.6) !important; }
body.light-mode .info-row { border-color: rgba(0,0,0,0.1) !important; }
body.light-mode .divider { background: rgba(0,0,0,0.1) !important; }

/* Settings panel in light mode — solid glass effect */
body.light-mode .settings-panel {
    background: rgba(255,255,255,0.85) !important;
    border-color: rgba(0,0,0,0.15) !important;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15), inset 0 1px 0 rgba(255,255,255,0.6) !important;
}

body.light-mode .settings-panel h3 { color: #1a1a2e !important; border-color: rgba(0,0,0,0.1) !important; }
body.light-mode .settings-label { color: rgba(0,0,0,0.6) !important; }
body.light-mode .toggle-text { color: #1a1a2e !important; }
body.light-mode .hint-text { color: rgba(0,0,0,0.5) !important; }

body.light-mode .pattern-btn {
    color: rgba(0,0,0,0.6) !important;
    background: rgba(91,61,122,0.08) !important;
    border-color: rgba(91,61,122,0.25) !important;
}

body.light-mode .pattern-btn:hover {
    background: rgba(91,61,122,0.15) !important;
    border-color: rgba(91,61,122,0.4) !important;
    color: #1a1a2e !important;
}

body.light-mode .pattern-btn.active {
    background: rgba(91,61,122,0.25) !important;
    border-color: rgba(91,61,122,0.6) !important;
    color: #1a1a2e !important;
}

body.light-mode .settings-btn {
    background: rgba(255,255,255,0.75) !important;
    border-color: rgba(0,0,0,0.1) !important;
}

/* Pattern overlay in light mode — use dark lines so they show */
body.light-mode #patternOverlay {
    filter: brightness(0) opacity(0.08) !important;
}

body.light-mode input:focus {
    border-color: rgba(91,61,122,0.6) !important;
    background: rgba(255,255,255,0.7) !important;
    box-shadow: 0 0 0 3px rgba(91,61,122,0.1) !important;
}
</style>

<script>
    const settingsBtn    = document.getElementById('settingsBtn');
    const settingsPanel  = document.getElementById('settingsPanel');
    const darkToggle     = document.getElementById('darkToggle');
    const modeLabel      = document.getElementById('modeLabel');
    const overlay        = document.getElementById('patternOverlay');
    const bgImageInput   = document.getElementById('bgImageInput');
    const imageHint      = document.getElementById('imageHint');

    let isDark = localStorage.getItem('isDark') === null ? true : localStorage.getItem('isDark') === 'true';
    let currentImageUrl = null; // Store image background URL

    // Initialize theme on page load
    function initializeTheme() {
        if (!isDark) {
            document.body.classList.add('light-mode');
            darkToggle.classList.add('off');
            modeLabel.textContent = 'Light';
        } else {
            document.body.classList.remove('light-mode');
        }
    }

    // Load saved image on page load
    function loadSavedImage() {
        const savedImage = localStorage.getItem('bgImage');
        if (savedImage) {
            currentImageUrl = savedImage;
            document.body.style.background = `url(${currentImageUrl}) center/cover no-repeat fixed`;
            document.querySelectorAll('.pattern-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('patternImageBtn').classList.add('active');
            overlay.style.opacity = '0';
            imageHint.style.display = 'block';
        }
    }

    initializeTheme();
    loadSavedImage();

    // Open/close
    settingsBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        settingsPanel.classList.toggle('open');
    });

    document.addEventListener('click', (e) => {
        if (!settingsPanel.contains(e.target) && e.target !== settingsBtn)
            settingsPanel.classList.remove('open');
    });

    // Dark mode toggle
    darkToggle.addEventListener('click', () => {
        isDark = !isDark;
        localStorage.setItem('isDark', isDark);
        if (isDark) {
            document.body.classList.remove('light-mode');
            darkToggle.classList.remove('off');
        } else {
            document.body.classList.add('light-mode');
            darkToggle.classList.add('off');
        }
        modeLabel.textContent = isDark ? 'Dark' : 'Light';
        
        // Only override background if image is uploaded
        const activePattern = document.querySelector('.pattern-btn.active');
        if (activePattern && activePattern.dataset.pattern === 'image' && currentImageUrl) {
            document.body.style.background = `url(${currentImageUrl}) center/cover no-repeat fixed`;
        }
        
        // Re-apply pattern with adjusted opacity
        if (activePattern && activePattern.dataset.pattern !== 'none' && activePattern.dataset.pattern !== 'image') {
            applyPattern(activePattern.dataset.pattern);
        }
    });



    // Pattern apply - use neutral gray that works in both modes
    function applyPattern(pattern) {
        overlay.style.backgroundSize = 'auto';
        overlay.style.backgroundImage = '';
        if (pattern === 'none') { 
            overlay.style.opacity = '0';
            document.body.style.background = '';
            if (isDark) {
                document.body.style.background = 'linear-gradient(135deg, #0f0c29, #302b63, #24243e)';
                document.body.style.backgroundAttachment = 'fixed';
            }
            return; 
        }
        overlay.style.opacity = isDark ? '0.4' : '0.25';
        if (pattern === 'cross') {
            overlay.style.backgroundImage = `
                repeating-linear-gradient(0deg, transparent, transparent 29px, rgba(100,100,100,0.15) 29px, rgba(100,100,100,0.15) 30px),
                repeating-linear-gradient(90deg, transparent, transparent 29px, rgba(100,100,100,0.15) 29px, rgba(100,100,100,0.15) 30px)
            `;
        } else if (pattern === 'lines') {
            overlay.style.backgroundImage = `
                repeating-linear-gradient(0deg, transparent, transparent 29px, rgba(100,100,100,0.15) 29px, rgba(100,100,100,0.15) 30px)
            `;
        } else if (pattern === 'dots') {
            overlay.style.backgroundImage = `radial-gradient(rgba(100,100,100,0.2) 1.5px, transparent 1.5px)`;
            overlay.style.backgroundSize = '24px 24px';
        } else if (pattern === 'image' && currentImageUrl) {
            document.body.style.background = `url(${currentImageUrl}) center/cover no-repeat fixed`;
            overlay.style.opacity = '0';
        }
    }

    document.querySelectorAll('.pattern-btn:not(.pattern-img-btn)').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.pattern-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            applyPattern(btn.dataset.pattern);
            localStorage.setItem('activePattern', btn.dataset.pattern);
            imageHint.style.display = 'none';
        });
    });

    // Image pattern button handler
    document.getElementById('patternImageBtn').addEventListener('click', () => {
        if (currentImageUrl) {
            document.querySelectorAll('.pattern-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('patternImageBtn').classList.add('active');
            applyPattern('image');
            localStorage.setItem('activePattern', 'image');
            imageHint.style.display = 'block';
        }
    });

    // Load saved pattern on page load
    const savedPattern = localStorage.getItem('activePattern') || 'none';
    if (savedPattern !== 'none') {
        document.querySelectorAll('.pattern-btn').forEach(b => b.classList.remove('active'));
        if (savedPattern === 'image' && currentImageUrl) {
            document.getElementById('patternImageBtn').classList.add('active');
            applyPattern('image');
            imageHint.style.display = 'block';
        } else if (savedPattern !== 'image') {
            document.querySelector(`[data-pattern="${savedPattern}"]`).classList.add('active');
            applyPattern(savedPattern);
        } else {
            document.querySelector('[data-pattern="none"]').classList.add('active');
            applyPattern('none');
        }
    } else {
        document.querySelector('[data-pattern="none"]').classList.add('active');
    }

    // Image background
    bgImageInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        
        const reader = new FileReader();
        reader.onload = (event) => {
            const base64Url = event.target.result;
            currentImageUrl = base64Url;
            localStorage.setItem('bgImage', base64Url);
            document.body.style.background = `url(${base64Url}) center/cover no-repeat fixed`;
            document.querySelectorAll('.pattern-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('patternImageBtn').classList.add('active');
            overlay.style.opacity = '0';
            imageHint.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });
</script>