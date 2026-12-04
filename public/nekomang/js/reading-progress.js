(() => {
    const image = document.getElementById('reader-image');
    if (!image?.dataset.progressUrl) return;
    let pending = false;
    let saved = false;
    async function save() {
        if (pending || saved || !image.complete || !image.naturalWidth) return;
        pending = true;
        try {
            const response = await fetch(image.dataset.progressUrl, {
                method: 'POST', credentials: 'same-origin', keepalive: true,
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': image.dataset.csrf},
                body: JSON.stringify({chapter_page_id: Number(image.dataset.pageId)})
            });
            saved = response.ok;
            if (!saved) console.warn('NekoMang: прогресс не сохранён', response.status);
        } catch (error) {
            console.warn('NekoMang: прогресс не сохранён', error);
        } finally { pending = false; }
    }
    image.addEventListener('load', save);
    window.addEventListener('pageshow', event => { if (event.persisted) saved = false; save(); });
    window.addEventListener('online', save);
    save();
})();
