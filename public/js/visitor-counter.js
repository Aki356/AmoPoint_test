(function () {
    const currentScript = document.currentScript;
    const API_URL = currentScript?.dataset?.apiUrl || '/api/visits';

    function getDeviceType() {
        const userAgent = navigator.userAgent.toLowerCase();

        if (/mobile|android|iphone|ipod/.test(userAgent)) {
            return 'mobile';
        }

        if (/ipad|tablet/.test(userAgent)) {
            return 'tablet';
        }

        return 'desktop';
    }

    async function sendVisit() {
        const payload = {
            device_type: getDeviceType(),
            user_agent: navigator.userAgent,
            page_url: window.location.href,
        };

        console.log('Visit payload:', payload);

        try {
            await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload),
            });
        } catch (error) {
            console.warn('Visit send error:', error);
        }
    }

    sendVisit();
})();