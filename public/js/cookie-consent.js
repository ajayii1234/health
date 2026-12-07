/* Ebukamgor MedTech cookie consent — sets real cookies based on user choice. */
(function () {
    "use strict";

    var CONSENT_KEY = "em_consent";
    var YEAR = 60 * 60 * 24 * 365; // one year in seconds

    function setCookie(name, value, days) {
        var maxAge = days ? days * 24 * 60 * 60 : YEAR;
        document.cookie =
            name + "=" + encodeURIComponent(value) +
            "; path=/; max-age=" + maxAge +
            "; SameSite=Lax";
    }

    function deleteCookie(name) {
        document.cookie = name + "=; path=/; max-age=0; SameSite=Lax";
    }

    function getConsent() {
        var raw = localStorage.getItem(CONSENT_KEY);
        if (!raw) return null;
        try { return JSON.parse(raw); } catch (e) { return null; }
    }

    function storeConsent(level, categories) {
        var data = {
            level: level,
            categories: categories || {},
            updated_at: new Date().toISOString(),
        };
        localStorage.setItem(CONSENT_KEY, JSON.stringify(data));

        // Essential cookies are always set — the site needs them to function.
        setCookie("em_essential", "1", 365);

        var map = {
            analytics: "em_analytics",
            preferences: "em_preferences",
            marketing: "em_marketing",
        };

        Object.keys(map).forEach(function (key) {
            if (data.categories[key]) {
                setCookie(map[key], "1", 365);
            } else {
                deleteCookie(map[key]);
            }
        });

        setCookie("em_consent", data.level, 365);
    }

    function hideBanner() {
        var banner = document.getElementById("cookie-banner");
        if (banner) banner.hidden = true;
    }

    function showBanner() {
        var banner = document.getElementById("cookie-banner");
        if (banner) banner.hidden = false;
    }

    function openManager() {
        var modal = document.getElementById("cookie-modal");
        if (!modal) return;
        var current = getConsent() || { categories: {} };
        ["analytics", "preferences", "marketing"].forEach(function (key) {
            var el = document.getElementById("cookie-" + key);
            if (el) el.checked = !!current.categories[key];
        });
        modal.hidden = false;
        document.body.style.overflow = "hidden";
    }

    function closeManager() {
        var modal = document.getElementById("cookie-modal");
        if (modal) modal.hidden = true;
        document.body.style.overflow = "";
    }

    function readModalCategories() {
        var categories = {};
        ["analytics", "preferences", "marketing"].forEach(function (key) {
            var el = document.getElementById("cookie-" + key);
            categories[key] = el ? el.checked : false;
        });
        return categories;
    }

    window.EMCookieConsent = {
        acceptAll: function () {
            storeConsent("all", { analytics: true, preferences: true, marketing: true });
            hideBanner();
            closeManager();
        },
        rejectAll: function () {
            storeConsent("essential", { analytics: false, preferences: false, marketing: false });
            hideBanner();
            closeManager();
        },
        openManager: openManager,
        closeManager: closeManager,
        savePreferences: function () {
            storeConsent("custom", readModalCategories());
            hideBanner();
            closeManager();
        },
        getConsent: getConsent,
    };

    // Show the banner on first visit (no saved choice yet).
    document.addEventListener("DOMContentLoaded", function () {
        if (!getConsent()) {
            setTimeout(showBanner, 800);
        }

        // Clicking the overlay closes the modal.
        var modal = document.getElementById("cookie-modal");
        if (modal) {
            modal.addEventListener("click", function (e) {
                if (e.target === modal) closeManager();
            });
        }

        // Escape closes the modal.
        document.addEventListener("keydown", function (e) {
            if (e.key === "Escape") closeManager();
        });
    });
})();
