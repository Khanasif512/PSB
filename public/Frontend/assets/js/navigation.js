(() => {
    const root = document.documentElement;
    const lifecycle = window.psbPageLifecycle;
    const nativeAddEventListener = EventTarget.prototype.addEventListener;
    const nativeSetTimeout = window.setTimeout.bind(window);
    const nativeClearTimeout = window.clearTimeout.bind(window);
    let activeRequest = null;
    let transitionTimer = 0;
    let navigationId = 0;

    lifecycle.pause();

    const announceNavigation = (url) => {
        document.dispatchEvent(new CustomEvent('psb:navigation-complete', {
            detail: { url }
        }));
    };

    const waitForStylesheet = (element) => new Promise((resolve) => {
        element.addEventListener('load', resolve, { once: true });
        element.addEventListener('error', () => {
            console.error(`Page stylesheet failed to load: ${element.href}`);
            resolve();
        }, { once: true });
    });

    const insertPageStyle = (style) => {
        const motionStylesheet = document.head.querySelector(
            'link[data-psb-shell-style][href*="motion-rhythm.css"]'
        );
        document.head.insertBefore(style, motionStylesheet);
    };

    const updatePageStyles = async (nextDocument, pageUrl) => {
        const oldStyles = Array.from(document.head.querySelectorAll('[data-psb-page-style]'));
        const nextStyles = [];
        const pendingLoads = [];

        Array.from(nextDocument.head.querySelectorAll('[data-psb-page-style]')).forEach((source) => {
            if (source.tagName === 'LINK') {
                const href = new URL(source.getAttribute('href'), pageUrl).href;
                const existing = oldStyles.find((style) =>
                    style.tagName === 'LINK'
                    && new URL(style.getAttribute('href'), document.baseURI).href === href
                );

                if (existing) {
                    nextStyles.push(existing);
                    return;
                }

                const style = source.cloneNode(true);
                style.href = href;
                style.dataset.psbPageStyle = '';
                nextStyles.push(style);
                pendingLoads.push(waitForStylesheet(style));
                insertPageStyle(style);
                return;
            }

            const style = source.cloneNode(true);
            style.dataset.psbPageStyle = '';
            nextStyles.push(style);
            insertPageStyle(style);
        });

        await Promise.all(pendingLoads);
        oldStyles.forEach((style) => {
            if (!nextStyles.includes(style)) style.remove();
        });
    };

    const loadScript = (source, executedScripts, pageUrl) => new Promise((resolve) => {
        const script = document.createElement('script');
        script.dataset.psbExecutedPageScript = '';

        Array.from(source.attributes).forEach(({ name, value }) => {
            if (name !== 'async' && name !== 'defer') script.setAttribute(name, value);
        });

        const sourceUrl = source.getAttribute('src');
        if (sourceUrl) {
            const scriptUrl = new URL(sourceUrl, pageUrl).href;
            if (executedScripts.has(scriptUrl)) {
                resolve();
                return;
            }
            if (/jquery(?:\.min)?\.js/i.test(scriptUrl) && window.jQuery) {
                resolve();
                return;
            }
            if (/bootstrap(?:\.bundle)?(?:\.min)?\.js/i.test(scriptUrl) && window.bootstrap) {
                resolve();
                return;
            }
            if (/select2(?:\.min)?\.js/i.test(scriptUrl) && window.jQuery?.fn?.select2) {
                resolve();
                return;
            }

            executedScripts.add(scriptUrl);
            script.async = false;
            script.src = scriptUrl;
            script.dataset.psbExecutedPageScript = '';
            script.addEventListener('load', resolve, { once: true });
            script.addEventListener('error', () => {
                console.error(`Page script failed to load: ${scriptUrl}`);
                resolve();
            }, { once: true });
            document.body.append(script);
            return;
        }

        const globalNames = (source.dataset.psbGlobals || '')
            .split(',')
            .map((name) => name.trim())
            .filter(Boolean);
        const exportGlobals = globalNames
            .map((name) => `window[${JSON.stringify(name)}] = ${name};`)
            .join('\n');

        script.textContent = `(function () {\n${source.textContent}\n${exportGlobals}\n}).call(window);`;
        document.body.append(script);
        resolve();
    });

    const refreshHeader = (nextDocument) => {
        const currentHeader = document.querySelector('#header');
        const nextHeader = nextDocument.querySelector('#header');
        if (!currentHeader || !nextHeader) return;

        currentHeader.className = nextHeader.className;
        const currentLinks = currentHeader.querySelectorAll('#navmenu a[href]');
        currentLinks.forEach((link) => {
            const nextLink = Array.from(nextHeader.querySelectorAll('#navmenu a[href]')).find((candidate) =>
                new URL(candidate.href, document.baseURI).href === new URL(link.href, document.baseURI).href
            );
            link.classList.toggle('active', Boolean(nextLink?.classList.contains('active')));
        });

        const currentAction = currentHeader.querySelector('.site-header-cta');
        const nextAction = nextHeader.querySelector('.site-header-cta');
        if (currentAction && nextAction) currentAction.replaceWith(nextAction.cloneNode(true));
    };

    const executePageScripts = async (nextScripts, mainScriptUrl, pageUrl) => {
        const currentScripts = document.querySelector('#psb-page-scripts');
        const nextScriptContainer = nextScripts.cloneNode(false);
        const sources = Array.from(nextScripts.querySelectorAll('script'), (script) => script.cloneNode(true));
        const executedScripts = new Set(
            Array.from(document.querySelectorAll('[data-psb-shell-script][src], head script[src]'))
                .map((script) => new URL(script.src, document.baseURI).href)
        );
        executedScripts.add(mainScriptUrl);

        document.querySelectorAll('[data-psb-executed-page-script]').forEach((script) => script.remove());
        currentScripts.replaceWith(nextScriptContainer);

        window.psbMainCleanup?.();
        document.querySelector('#psb-main-js')?.remove();
        const mainScript = document.createElement('script');
        mainScript.id = 'psb-main-js';
        mainScript.src = mainScriptUrl;
        await new Promise((resolve) => {
            mainScript.addEventListener('load', resolve, { once: true });
            mainScript.addEventListener('error', () => {
                console.error(`Main frontend script failed to load: ${mainScriptUrl}`);
                resolve();
            }, { once: true });
            document.body.append(mainScript);
        });

        const orderedSources = [
            ...sources.filter((source) => source.getAttribute('src')),
            ...sources.filter((source) => !source.getAttribute('src'))
        ];
        for (const source of orderedSources) {
            await loadScript(source, executedScripts, pageUrl);
        }
    };

    const completeTransition = () => {
        root.classList.remove('psb-navigation-leaving');
        root.classList.add('psb-navigation-enter');
        window.requestAnimationFrame(() => root.classList.add('psb-navigation-revealing'));
        nativeClearTimeout(transitionTimer);
        transitionTimer = nativeSetTimeout(() => {
            root.classList.remove('psb-navigation-enter', 'psb-navigation-revealing');
        }, 500);
    };

    const visit = async (destination, options) => {
        const settings = { addHistory: true, scrollY: 0, ...options };
        const requestId = ++navigationId;
        activeRequest?.abort();
        activeRequest = new AbortController();
        nativeClearTimeout(transitionTimer);
        root.classList.remove('psb-navigation-enter', 'psb-navigation-revealing');
        if (settings.addHistory) {
            history.replaceState({ ...(history.state || {}), psbScrollY: window.scrollY }, '');
        }
        root.classList.add('psb-navigation-leaving');

        try {
            const response = await fetch(destination.href, {
                signal: activeRequest.signal,
                headers: {
                    Accept: 'text/html',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!response.ok || !response.headers.get('content-type')?.includes('text/html')) {
                throw new Error(`AJAX navigation returned HTTP ${response.status}.`);
            }

            const nextUrl = new URL(response.url);
            if (nextUrl.origin !== window.location.origin) {
                window.location.assign(nextUrl.href);
                return;
            }

            const nextDocument = new DOMParser().parseFromString(await response.text(), 'text/html');
            const nextContent = nextDocument.querySelector('#psb-page-content');
            const currentContent = document.querySelector('#psb-page-content');
            const nextScripts = nextDocument.querySelector('#psb-page-scripts');
            const mainScript = nextDocument.querySelector('#psb-main-js');

            if (!nextContent || !currentContent || !nextScripts || !mainScript) {
                throw new Error('The requested page does not support AJAX navigation.');
            }

            if (requestId !== navigationId) return;
            await updatePageStyles(nextDocument, nextUrl);
            if (requestId !== navigationId) return;

            window.psbMainCleanup?.();
            lifecycle.reset();
            refreshHeader(nextDocument);
            document.body.className = nextDocument.body.className;
            document.title = nextDocument.title;
            currentContent.replaceWith(nextContent);

            if (settings.addHistory) {
                history.pushState({ psbScrollY: settings.scrollY }, '', nextUrl.href);
            }

            const priorScrollBehavior = root.style.scrollBehavior;
            root.style.scrollBehavior = 'auto';
            const hashTarget = nextUrl.hash
                ? document.getElementById(decodeURIComponent(nextUrl.hash.slice(1)))
                : null;
            const targetScrollY = hashTarget && settings.scrollY === 0
                ? hashTarget.getBoundingClientRect().top + window.scrollY
                    - (parseFloat(getComputedStyle(hashTarget).scrollMarginTop) || 0)
                : settings.scrollY;
            window.scrollTo(0, targetScrollY);
            root.style.scrollBehavior = priorScrollBehavior;

            const pageMainScriptUrl = new URL(mainScript.getAttribute('src'), nextUrl).href;
            await executePageScripts(nextScripts, pageMainScriptUrl, nextUrl);
            if (requestId !== navigationId) return;

            window.psbRefreshPageReveals?.();
            announceNavigation(nextUrl.href);
            completeTransition();

            const heading = hashTarget || document.querySelector('#psb-page-content h1');
            if (heading) {
                if (!heading.hasAttribute('tabindex')) heading.setAttribute('tabindex', '-1');
                heading.focus({ preventScroll: true });
            }
        } catch (error) {
            if (error.name === 'AbortError') return;
            console.error('AJAX navigation failed; falling back to a normal page load.', error);
            window.location.assign(destination.href);
        }
    };

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey
            || event.shiftKey || event.altKey || !(event.target instanceof Element)) return;

        const link = event.target.closest('a[href]');
        if (!link || link.hasAttribute('download') || link.hasAttribute('data-no-spa')
            || (link.target && link.target !== '_self')
            || link.closest('[data-no-spa]')
            || link.getAttribute('rel')?.split(/\s+/).includes('external')) return;

        const destination = new URL(link.href, window.location.href);
        if (destination.origin !== window.location.origin
            || (destination.pathname === window.location.pathname
                && destination.search === window.location.search)) return;

        event.preventDefault();
        visit(destination);
    });

    window.addEventListener('popstate', (event) => {
        visit(new URL(window.location.href), {
            addHistory: false,
            scrollY: event.state?.psbScrollY || 0
        });
    });

    history.replaceState({ ...(history.state || {}), psbScrollY: window.scrollY }, '');
    window.psbPageLifecycle.resume();
})();
