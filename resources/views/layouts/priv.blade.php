<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Cookie Consent | Accept, Decline & Close</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: #f4f7fc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* demo page content */
        .demo-content {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 32px;
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.08);
            text-align: center;
        }

        .demo-content h1 {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #1e2b6e, #2a4b9e);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 1rem;
        }

        .demo-content p {
            color: #2c3e50;
            line-height: 1.5;
            max-width: 700px;
            margin: 0 auto;
            font-size: 1.1rem;
        }

        .card-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 2.5rem;
        }

        .card {
            background: #ffffff;
            padding: 1.5rem;
            border-radius: 28px;
            width: 260px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.03);
            border: 1px solid #e9edf2;
            transition: all 0.2s;
        }

        .card i {
            font-size: 2.2rem;
            color: #2a6f97;
            margin-bottom: 0.75rem;
            display: inline-block;
        }

        .card h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        /* ===== MODERN COOKIE BANNER ===== */
        .cookie-banner {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(18, 25, 45, 0.96);
            backdrop-filter: blur(12px);
            background: linear-gradient(105deg, #0f172ad9 0%, #1e293bd9 100%);
            border-top: 1px solid rgba(255,255,255,0.2);
            z-index: 9999;
            transform: translateY(0);
            transition: transform 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            box-shadow: 0 -10px 30px rgba(0,0,0,0.2);
        }

        .cookie-banner.hidden-banner {
            transform: translateY(100%);
            pointer-events: none;
        }

        .cookie-container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 1.2rem 2rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1.2rem;
        }

        .cookie-text {
            flex: 3;
            min-width: 240px;
            color: #f1f5f9;
            font-size: 0.95rem;
            line-height: 1.45;
        }

        .cookie-text a {
            color: #ffd966;
            text-decoration: underline;
            font-weight: 500;
            transition: opacity 0.2s;
        }

        .cookie-text a:hover {
            opacity: 0.85;
            text-decoration: none;
        }

        .cookie-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.9rem;
            align-items: center;
        }

        .btn-cookie {
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 60px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: transparent;
        }

        .btn-accept {
            background: #2b7e3a;
            color: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        .btn-accept:hover {
            background: #1f6630;
            transform: scale(1.02);
        }

        .btn-decline {
            background: rgba(255,255,255,0.12);
            color: #f8fafc;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .btn-decline:hover {
            background: rgba(255,255,255,0.25);
        }

        .btn-close-banner {
            background: rgba(0,0,0,0.4);
            color: #cbd5e1;
            padding: 0.6rem 1rem;
            border-radius: 40px;
            font-size: 1rem;
        }

        .btn-close-banner:hover {
            background: rgba(0,0,0,0.6);
            color: white;
        }

        /* toast / reset button */
        .reset-consent {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: #1e293b;
            color: white;
            border: none;
            border-radius: 40px;
            padding: 12px 20px;
            font-weight: 500;
            cursor: pointer;
            z-index: 10000;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
            backdrop-filter: blur(4px);
        }

        .reset-consent:hover {
            background: #0f172a;
            transform: scale(1.02);
        }

        .status-badge {
            margin-top: 2rem;
            background: #eef2ff;
            padding: 0.8rem 1.5rem;
            border-radius: 60px;
            display: inline-block;
            font-size: 0.85rem;
            font-weight: 500;
        }

        footer {
            margin-top: auto;
            text-align: center;
            padding: 2rem;
            color: #5a6874;
            font-size: 0.8rem;
        }

        @media (max-width: 760px) {
            .cookie-container {
                flex-direction: column;
                align-items: stretch;
                padding: 1rem 1.2rem;
            }
            .cookie-actions {
                justify-content: flex-end;
                align-self: flex-end;
            }
            .btn-cookie {
                padding: 0.5rem 1.2rem;
            }
            .reset-consent {
                bottom: 15px;
                right: 15px;
                padding: 8px 16px;
                font-size: 0.75rem;
            }
        }
    </style>
    <!-- simple icons (font awesome free) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<div class="demo-content">
    <h1><i class="fas fa-cookie-bite" style="color: #c0842b;"></i> Cookie Consent Demo</h1>
    <p>This page demonstrates a cookie consent banner with <strong>Accept, Decline, and Close (X)</strong> buttons.  
    Your preference is stored in localStorage. Refresh to see persistent choice.</p>
    
    <div class="card-grid">
        <div class="card">
            <i class="fas fa-chart-line"></i>
            <h3>Analytics</h3>
            <p>Anonymous usage data</p>
        </div>
        <div class="card">
            <i class="fas fa-user-lock"></i>
            <h3>Privacy First</h3>
            <p>Full control over tracking</p>
        </div>
        <div class="card">
            <i class="fas fa-gavel"></i>
            <h3>GDPR Ready</h3>
            <p>Explicit consent required</p>
        </div>
    </div>
    <div id="consentStatus" class="status-badge">
        <i class="fas fa-info-circle"></i> Checking consent status...
    </div>
</div>

<footer>
    <p>🍪 Cookie management demo — mimics real-world banner with Accept, Decline & Close (dismiss temporarily).<br>
    <strong>Decline</strong> means no tracking consent (simulated). <strong>Close</strong> hides banner until next session/page reload (without storing consent).</p>
</footer>

<!-- COOKIE BANNER (modern design) -->
<div id="cookieBanner" class="cookie-banner">
    <div class="cookie-container">
        <div class="cookie-text">
            <i class="fas fa-shield-alt" style="margin-right: 8px;"></i> 
            We use cookies to enhance your experience, analyze traffic, and personalize content. By clicking "Accept", you consent to our use of cookies. 
            <a href="#" id="policyLinkMock" aria-label="Privacy policy">Privacy Policy</a>
        </div>
        <div class="cookie-actions">
            <button id="acceptCookiesBtn" class="btn-cookie btn-accept"><i class="fas fa-check-circle"></i> Accept</button>
            <button id="declineCookiesBtn" class="btn-cookie btn-decline"><i class="fas fa-times-circle"></i> Decline</button>
            <button id="closeBannerBtn" class="btn-cookie btn-close-banner" aria-label="Close banner"><i class="fas fa-xmark"></i> Close</button>
        </div>
    </div>
</div>

<!-- floating reset button (optional, to reset consent for testing) -->
<button id="resetConsentBtn" class="reset-consent"><i class="fas fa-undo-alt"></i> Reset Cookie Consent</button>

<script>
    (function() {
        // ---------- Constants ----------
        const STORAGE_KEY = 'cookie_consent_preference';   // stores 'accepted', 'declined', or null (no choice)
        const BANNER_HIDDEN_SESSION_KEY = 'cookie_banner_dismissed_temp'; // for close button (session only)
        
        // DOM elements
        const banner = document.getElementById('cookieBanner');
        const acceptBtn = document.getElementById('acceptCookiesBtn');
        const declineBtn = document.getElementById('declineCookiesBtn');
        const closeBtn = document.getElementById('closeBannerBtn');
        const resetBtn = document.getElementById('resetConsentBtn');
        const statusSpan = document.getElementById('consentStatus');
        
        // Helper: update UI status text based on stored consent
        function updateStatusDisplay() {
            const consent = localStorage.getItem(STORAGE_KEY);
            if (consent === 'accepted') {
                statusSpan.innerHTML = '<i class="fas fa-check-circle" style="color:#2b7e3a;"></i> ✅ Cookie consent: <strong>ACCEPTED</strong> (tracking enabled)';
                statusSpan.style.background = "#e0f2e9";
            } else if (consent === 'declined') {
                statusSpan.innerHTML = '<i class="fas fa-ban" style="color:#b91c1c;"></i> 🚫 Cookie consent: <strong>DECLINED</strong> (no tracking, non-essential cookies disabled)';
                statusSpan.style.background = "#ffe6e5";
            } else {
                // no consent given yet
                statusSpan.innerHTML = '<i class="fas fa-hourglass-half"></i> ⚠️ No cookie preference set — banner will appear if not temporarily closed.';
                statusSpan.style.background = "#fff3e0";
            }
        }
        
        // Hide banner permanently based on final decision (accept/decline) or temporarily via close button
        // closeBannerOnlySession: if true -> hide banner but do NOT store persistent consent; just use session flag.
        function hideBanner(persistentConsentValue = null, isTemporaryClose = false) {
            if (persistentConsentValue === 'accepted') {
                localStorage.setItem(STORAGE_KEY, 'accepted');
                // remove any session temp flag if exists
                sessionStorage.removeItem(BANNER_HIDDEN_SESSION_KEY);
                banner.classList.add('hidden-banner');
                updateStatusDisplay();
                // optional: simulate enabling analytics (just for demo)
                console.log('[Cookie] Consent accepted — analytics & personalization enabled');
            } 
            else if (persistentConsentValue === 'declined') {
                localStorage.setItem(STORAGE_KEY, 'declined');
                sessionStorage.removeItem(BANNER_HIDDEN_SESSION_KEY);
                banner.classList.add('hidden-banner');
                updateStatusDisplay();
                console.log('[Cookie] Consent declined — non-essential cookies blocked');
            }
            else if (isTemporaryClose === true) {
                // "Close" button: hide banner only for this session (no persistent choice stored)
                // we use sessionStorage so that after closing tab or new session, banner reappears (unless user later accepts/declines)
                sessionStorage.setItem(BANNER_HIDDEN_SESSION_KEY, 'true');
                banner.classList.add('hidden-banner');
                // status display remains unchanged because no permanent decision was made
                console.log('[Cookie] Banner temporarily closed (session only). Reload page or new session will show banner again.');
            }
        }
        
        // Show banner only if no persistent consent exists AND no temporary session close flag is active
        function evaluateBannerVisibility() {
            const persistentConsent = localStorage.getItem(STORAGE_KEY);
            const sessionDismissed = sessionStorage.getItem(BANNER_HIDDEN_SESSION_KEY);
            
            // If user already gave persistent consent (accepted/declined) -> banner must stay hidden
            if (persistentConsent === 'accepted' || persistentConsent === 'declined') {
                banner.classList.add('hidden-banner');
                updateStatusDisplay();
                return;
            }
            
            // No persistent decision. Check if user clicked "Close" in current session
            if (sessionDismissed === 'true') {
                banner.classList.add('hidden-banner');
                updateStatusDisplay();   // still shows 'no preference'
                return;
            }
            
            // Otherwise show banner
            banner.classList.remove('hidden-banner');
            updateStatusDisplay();
        }
        
        // ---- Event Handlers ----
        function onAccept() {
            hideBanner('accepted', false);
        }
        
        function onDecline() {
            hideBanner('declined', false);
        }
        
        function onCloseTemporary() {
            // close only for this session, without storing accept/decline in localStorage
            hideBanner(null, true);
        }
        
        // Reset everything: clear localStorage consent + sessionStorage temp flag, then show banner again
        function resetConsent() {
            localStorage.removeItem(STORAGE_KEY);
            sessionStorage.removeItem(BANNER_HIDDEN_SESSION_KEY);
            // also remove any possible lingering values
            banner.classList.remove('hidden-banner');
            // make sure banner is visible
            evaluateBannerVisibility();
            console.log('[Cookie] Consent reset: banner shown again');
            // optional: small effect
        }
        
        // mock policy link (prevent page jump)
        const policyLink = document.getElementById('policyLinkMock');
        if (policyLink) {
            policyLink.addEventListener('click', (e) => {
                e.preventDefault();
                alert('[Demo] Privacy Policy: We respect your privacy. This is a demonstration of cookie consent with Accept/Decline/Close.');
            });
        }
        
        // Attach listeners
        acceptBtn.addEventListener('click', onAccept);
        declineBtn.addEventListener('click', onDecline);
        closeBtn.addEventListener('click', onCloseTemporary);
        resetBtn.addEventListener('click', resetConsent);
        
        // Initial visibility check on page load
        evaluateBannerVisibility();
        
        // Also watch for changes if needed? But only on load + reset actions.
        // Ensure that after reset the status updates accordingly.
        window.addEventListener('storage', (e) => {
            if (e.key === STORAGE_KEY) {
                evaluateBannerVisibility();
            }
        });
        
        // For demo completeness: if user clicks reset, also update status immediately.
        // (resetConsent already calls evaluateBannerVisibility)
        
        // Edge: if page loaded and user previously accepted, we also want to simulate non-essential cookies are off/on? Not needed.
        // For better UX, show that decline/accept are persistent across reloads.
        // Additional note: The "close" button only hides banner for current browsing session.
        // If user accepts later, it overrides.
        
        // Preload status for demo
        console.log('Cookie banner ready — actions: Accept (stores consent), Decline (stores consent), Close (temporary hide)');
        
        // small extra: If the user previously accepted but wants to change, they can use Reset button.
        // style improvement: banner exit animation
        // initial load with class hidden-banner if consent exists already
    })();
</script>

<!-- optional additional style to improve interaction and user understanding -->
<style>
    /* banner smooth entrance */
    .cookie-banner {
        transition: transform 0.35s ease-out, opacity 0.25s;
    }
    .cookie-banner.hidden-banner {
        transform: translateY(100%);
        opacity: 0;
        visibility: visible; /* to allow transition, but pointer-events: none already */
    }
    .reset-consent i {
        font-size: 1rem;
    }
    .btn-cookie i {
        font-size: 0.9rem;
    }
    .cookie-text i {
        font-size: 1rem;
    }
    .status-badge i {
        margin-right: 6px;
    }
</style>

<!-- Explanation: The implementation includes three distinct actions:
     1. ACCEPT: stores 'accepted' in localStorage, hides banner permanently, and reflects in status.
     2. DECLINE: stores 'declined' in localStorage, hides banner permanently, blocks tracking simulation.
     3. CLOSE (X button): hides banner for current session only (sessionStorage), no permanent choice stored.
     All user choices survive page reload (except close button preference resets after tab close). 
     A reset button allows testing / revoking consent.
     The banner reappears automatically if no persistent consent exists and the session flag is absent.
     Fully compliant with typical cookie law patterns: explicit accept/decline, and separate dismissal option. -->
</body>
</html>