import Alpine from 'alpinejs';

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

async function send(method, url) {
    const res = await fetch(url, {
        method,
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin',
    });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    return res.json();
}

/**
 * Beğeni: iyimser arayüz (M28). Tıklamada hemen değişir; hata olursa geri alınır;
 * sunucunun döndürdüğü gerçek durum ve sayı her zaman son sözü söyler.
 * Hızlı ardışık tıklamalarda yalnız son istenen durum gönderilir.
 */
Alpine.data('likeButton', (url, liked, count) => ({
    liked,
    count,
    busy: false,
    wanted: null,
    async toggle() {
        const target = !this.liked;
        this.liked = target;
        this.count += target ? 1 : -1;
        this.wanted = target;
        if (this.busy) return;
        this.busy = true;
        try {
            while (this.wanted !== null) {
                const want = this.wanted;
                this.wanted = null;
                const data = await send(want ? 'PUT' : 'DELETE', url);
                if (this.wanted === null) {
                    this.liked = data.liked;
                    this.count = data.likes_count;
                }
            }
        } catch (e) {
            this.liked = !target;
            this.count += target ? -1 : 1;
            this.$dispatch('toast', { message: 'Beğeni kaydedilemedi, tekrar dene.', tone: 'danger' });
        } finally {
            this.busy = false;
        }
    },
}));

Alpine.data('bookmarkButton', (url, saved) => ({
    saved,
    busy: false,
    async toggle() {
        if (this.busy) return;
        const target = !this.saved;
        this.saved = target;
        this.busy = true;
        try {
            const data = await send(target ? 'PUT' : 'DELETE', url);
            this.saved = data.bookmarked;
            this.$dispatch('toast', { message: data.bookmarked ? 'Defterine eklendi.' : 'Defterinden çıkarıldı.' });
        } catch (e) {
            this.saved = !target;
            this.$dispatch('toast', { message: 'Defter güncellenemedi.', tone: 'danger' });
        } finally {
            this.busy = false;
        }
    },
}));

/** Mesaj ekranındaki kişi seçici. Sonuçlar textContent/x-text ile basılır; innerHTML kullanılmaz (K6). */
Alpine.data('peoplePicker', (url) => ({
    q: '',
    results: [],
    open: false,
    async search() {
        if (this.q.trim().length < 2) {
            this.results = [];
            this.open = false;
            return;
        }
        const res = await fetch(`${url}?q=${encodeURIComponent(this.q)}`, { headers: { Accept: 'application/json' } });
        this.results = res.ok ? await res.json() : [];
        this.open = true;
    },
}));

Alpine.data('theme', () => ({
    dark: document.documentElement.dataset.theme === 'dark',
    toggle() {
        this.dark = !this.dark;
        document.documentElement.dataset.theme = this.dark ? 'dark' : 'light';
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');
    },
}));

/**
 * Global şikâyet penceresi. Butonlar `report` olayıyla { type, id, label } gönderir.
 * Sunucu doğrulaması başarısız olursa sayfa eski değerlerle (reopen) pencereyi yeniden açar.
 */
Alpine.data('reportDialog', (reopen) => ({
    type: reopen?.type ?? '',
    id: reopen?.id ?? 0,
    label: { post: 'gönderi', comment: 'yorum', user: 'kişi', message: 'mesaj' }[reopen?.type] ?? 'içerik',
    reason: reopen?.reason ?? '',
    details: reopen?.details ?? '',
    opener: null,
    init() {
        if (reopen) this.$nextTick(() => this.$refs.dialog.showModal());
    },
    open({ type, id, label }) {
        this.opener = document.activeElement;
        Object.assign(this, { type, id, label, reason: '', details: '' });
        this.$refs.dialog.showModal();
    },
    close() {
        this.$refs.dialog.close();
        this.opener?.focus?.();
    },
}));

Alpine.data('toaster', () => ({
    items: [],
    push({ message, tone = 'ink' }) {
        const id = Date.now() + Math.random();
        this.items.push({ id, message, tone });
        setTimeout(() => (this.items = this.items.filter((i) => i.id !== id)), 3200);
    },
}));

window.Alpine = Alpine;
Alpine.start();
