<!--==================================
        COOKIE CONSENT
===================================-->

<div id="cookie-banner" class="cookie-banner" role="dialog" aria-label="Cookie consent" hidden>

    <div class="cookie-banner-inner">

        <div class="cookie-banner-text">

            <h4><i class="fas fa-cookie-bite"></i> We value your privacy</h4>

            <p>
                We use cookies to keep the website functioning, maintain security,
                remember your preferences and understand how the site is used.
                You can choose which cookies we may use. See our
                <a href="{{ route('cookies') }}">Cookie Notice</a> and
                <a href="{{ route('privacy') }}">Privacy Notice</a> for details.
            </p>

        </div>

        <div class="cookie-banner-actions">

            <button type="button" class="cookie-btn cookie-btn-primary" onclick="EMCookieConsent.acceptAll()">
                Accept All
            </button>

            <button type="button" class="cookie-btn" onclick="EMCookieConsent.rejectAll()">
                Reject Non-Essential Cookies
            </button>

            <button type="button" class="cookie-btn cookie-btn-link" onclick="EMCookieConsent.openManager()">
                Manage Preferences
            </button>

        </div>

    </div>

</div>

<!-- Cookie preferences modal -->

<div id="cookie-modal" class="cookie-modal" role="dialog" aria-modal="true" aria-label="Cookie preferences" hidden>

    <div class="cookie-modal-card">

        <div class="cookie-modal-head">

            <h4>Manage Cookie Preferences</h4>

            <button type="button" class="cookie-modal-close" onclick="EMCookieConsent.closeManager()" aria-label="Close">&times;</button>

        </div>

        <div class="cookie-modal-body">

            <p>
                Cookies help us make this website work and improve your experience.
                Essential cookies are always active because the site needs them to function.
                You can switch the other categories on or off below.
            </p>

            <div class="cookie-category">
                <div>
                    <strong>Essential cookies</strong>
                    <p>Required for the website to operate, including security and session management.</p>
                </div>
                <span class="cookie-always-on">Always On</span>
            </div>

            <div class="cookie-category">
                <div>
                    <strong>Analytics cookies</strong>
                    <p>Help us understand how visitors use the website so we can improve it.</p>
                </div>
                <label class="cookie-switch">
                    <input type="checkbox" id="cookie-analytics" data-category="analytics">
                    <span class="cookie-slider"></span>
                </label>
            </div>

            <div class="cookie-category">
                <div>
                    <strong>Preference cookies</strong>
                    <p>Remember choices you make, such as language and display settings.</p>
                </div>
                <label class="cookie-switch">
                    <input type="checkbox" id="cookie-preferences" data-category="preferences">
                    <span class="cookie-slider"></span>
                </label>
            </div>

            <div class="cookie-category">
                <div>
                    <strong>Marketing cookies</strong>
                    <p>Used to show relevant promotions and measure campaign performance.</p>
                </div>
                <label class="cookie-switch">
                    <input type="checkbox" id="cookie-marketing" data-category="marketing">
                    <span class="cookie-slider"></span>
                </label>
            </div>

        </div>

        <div class="cookie-modal-foot">

            <button type="button" class="cookie-btn cookie-btn-primary" onclick="EMCookieConsent.savePreferences()">
                Save Preferences
            </button>

            <button type="button" class="cookie-btn" onclick="EMCookieConsent.acceptAll()">
                Accept All
            </button>

            <button type="button" class="cookie-btn" onclick="EMCookieConsent.rejectAll()">
                Reject Non-Essential
            </button>

        </div>

    </div>

</div>
