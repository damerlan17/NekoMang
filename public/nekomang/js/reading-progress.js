(() => {
    const guestLink = document.querySelector('#guest-resume');
    if (guestLink) {
        const refresh = () => {
            try {
                const mark = JSON.parse(localStorage.getItem('nekomang.book.guest.' + guestLink.dataset.book));
                if (!mark || !Number.isSafeInteger(mark.chapter) || !Number.isSafeInteger(mark.page)) return;
                const url = new URL(guestLink.dataset.readerUrl);
                url.pathname = url.pathname.replace(/\/CHAPTER_ID$/, '/' + mark.chapter);
                url.searchParams.set('page', mark.page);
                url.searchParams.set('resume', mark.position);
                guestLink.href = url.href;
                guestLink.hidden = false;
            } catch {}
        };
        refresh();
        window.addEventListener('pageshow', refresh);
        return;
    }

    const image = document.querySelector('#reader-image');
    if (!image) {
        if (document.querySelector('.manga-actions')) {
            window.addEventListener('pageshow', event => { if (event.persisted) location.reload(); });
        }
        return;
    }
    const data = image.dataset;
    const key = 'nekomang.book.guest.' + data.book;
    const clockStart = performance.now();
    const clock = () => Math.round(Number(data.serverTime) + performance.now() - clockStart);
    let active = false;
    let timer;
    let latest;
    let sent;
    let confirmed;

    function capture() {
        if (!active) return;
        const rect = image.getBoundingClientRect();
        if (!rect.height) return;
        const fraction = Math.max(0, Math.min(1, -rect.top / rect.height));
        const position = Math.round(fraction * 10000);
        if (latest?.position === position) return;
        latest = {chapter: Number(data.chapter), page: Number(data.page), position, time: clock()};
        if (!data.progressUrl) {
            try { localStorage.setItem(key, JSON.stringify(latest)); } catch {}
        }
    }

    async function flush() {
        clearTimeout(timer);
        timer = null;
        const mark = latest;
        if (!mark || !data.progressUrl || mark === confirmed || mark === sent) return;
        sent = mark;
        try {
            const response = await fetch(data.progressUrl, {
                method: 'POST', credentials: 'same-origin', keepalive: true,
                headers: {'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': data.csrf},
                body: JSON.stringify({chapter_page_id: Number(data.pageId), scroll_position: mark.position, observed_at: mark.time})
            });
            if (response.ok && latest === mark) confirmed = mark;
        } catch {} finally {
            if (sent === mark) sent = null;
        }
    }

    function start() {
        if (active || !image.naturalWidth) return;
        const resume = new URL(location.href).searchParams.get('resume');
        if (resume !== null && /^\d{1,5}$/.test(resume)) {
            const rect = image.getBoundingClientRect();
            window.scrollTo({top: window.scrollY + rect.top + rect.height * Math.min(10000, Number(resume)) / 10000, behavior: 'instant'});
        }
        active = true;
        capture();
        flush();
    }

    function finish() { capture(); flush(); }
    image.addEventListener('load', start, {once: true});
    if (image.complete) start();
    window.addEventListener('scroll', () => {
        if (document.hidden) return;
        capture();
        if (!timer) timer = setTimeout(flush, 500);
    }, {passive: true});
    window.addEventListener('pagehide', finish);
    document.addEventListener('visibilitychange', () => { if (document.hidden) finish(); });
    window.addEventListener('online', flush);
    window.addEventListener('pageshow', event => {
        if (event.persisted) { latest = null; finish(); }
    });
})();
