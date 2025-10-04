 //LOADING PAGE
    function onDomReady() {
        if (document.readyState === 'loading') {
            return new Promise(resolve =>
                document.addEventListener('DOMContentLoaded', resolve, {
                    once: true
                })
            );
        }
        return Promise.resolve();
    }

    function onStylesReady() {
        const links = Array.from(document.querySelectorAll('link[rel="stylesheet"]'));
        if (links.length === 0) return Promise.resolve();

        return Promise.all(links.map(link => {
            // If already loaded, resolve quickly by probing cssRules (CORS-safe try/catch)
            try {
                if (link.sheet && typeof link.sheet.cssRules !== 'undefined') return Promise.resolve();
            } catch (_) {
                /* cross-origin: ignore */
            }

            return new Promise((resolve, reject) => {
                link.addEventListener('load', resolve, {
                    once: true
                });
                link.addEventListener('error', () => reject(new Error(`Stylesheet failed: ${link.href}`)), {
                    once: true
                });
            });
        }));
    }

    function onFontsReadyOptional() {
        return (document.fonts && document.fonts.ready) ? document.fonts.ready : Promise.resolve();
    }


    function loadPage(elementName) {
        // Usage: wait for DOM + CSS (and fonts if you want)
        Promise.all([onDomReady(), onStylesReady(), onFontsReadyOptional()]).then(() => {
            // Safe to reveal UI
            document.getElementById(elementName)?.removeAttribute('hidden');
        });
    }
        //END OF LOADING