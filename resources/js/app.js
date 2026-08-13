import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

Alpine.data('mediaPicker', (config = {}) => ({
    open: false,
    items: [],
    loading: false,
    uploading: false,
    query: '',
    id: config.value ? String(config.value) : '',
    url: config.url || '',
    name: config.name || 'media_id',
    listUrl: config.listUrl || '/admin/media/json',
    uploadUrl: config.uploadUrl || '/admin/media',

    async fetchItems() {
        this.loading = true;
        const url = new URL(this.listUrl, window.location.origin);
        if (this.query) {
            url.searchParams.set('q', this.query);
        }
        const response = await fetch(url.toString(), {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const json = await response.json();
        this.items = json.data || [];
        this.loading = false;
    },

    openPicker() {
        this.open = true;
        this.fetchItems();
    },

    select(item) {
        this.id = String(item.id);
        this.url = item.url;
        this.open = false;
    },

    clear() {
        this.id = '';
        this.url = '';
    },

    async upload(event) {
        const file = event.target.files?.[0];
        if (!file) {
            return;
        }

        this.uploading = true;
        const form = new FormData();
        form.append('file', file);

        const response = await fetch(this.uploadUrl, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf(),
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: form,
        });

        this.uploading = false;
        event.target.value = '';

        if (!response.ok) {
            return;
        }

        const json = await response.json();
        if (json.id) {
            this.select(json);
            return;
        }

        await this.fetchItems();
    },
}));

Alpine.data('mediaGallery', (config = {}) => ({
    open: false,
    items: [],
    loading: false,
    uploading: false,
    query: '',
    selected: Array.isArray(config.items) ? config.items : [],
    name: config.name || 'gallery[]',
    listUrl: config.listUrl || '/admin/media/json',
    uploadUrl: config.uploadUrl || '/admin/media',

    async fetchItems() {
        this.loading = true;
        const url = new URL(this.listUrl, window.location.origin);
        if (this.query) {
            url.searchParams.set('q', this.query);
        }
        const response = await fetch(url.toString(), {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const json = await response.json();
        this.items = json.data || [];
        this.loading = false;
    },

    openPicker() {
        this.open = true;
        this.fetchItems();
    },

    add(item) {
        if (this.selected.some((entry) => Number(entry.id) === Number(item.id))) {
            this.open = false;
            return;
        }
        this.selected.push({ id: item.id, url: item.url, name: item.name || item.alt || '' });
        this.open = false;
    },

    remove(index) {
        this.selected.splice(index, 1);
    },

    move(index, direction) {
        const next = index + direction;
        if (next < 0 || next >= this.selected.length) {
            return;
        }
        const [item] = this.selected.splice(index, 1);
        this.selected.splice(next, 0, item);
    },

    async upload(event) {
        const file = event.target.files?.[0];
        if (!file) {
            return;
        }

        this.uploading = true;
        const form = new FormData();
        form.append('file', file);

        const response = await fetch(this.uploadUrl, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf(),
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: form,
        });

        this.uploading = false;
        event.target.value = '';

        if (!response.ok) {
            return;
        }

        const json = await response.json();
        if (json.id) {
            this.add(json);
        }
    },
}));

Alpine.data('richEditor', (initial = '') => ({
    html: initial,

    exec(command, value = null) {
        this.$refs.editor.focus();
        document.execCommand(command, false, value);
        this.sync();
    },

    heading(tag) {
        this.$refs.editor.focus();
        document.execCommand('formatBlock', false, tag);
        this.sync();
    },

    link() {
        const url = window.prompt('URL du lien (https://…)');
        if (!url || !/^https?:\/\//i.test(url)) {
            return;
        }
        this.exec('createLink', url);
    },

    sync() {
        this.html = this.$refs.editor.innerHTML;
    },
}));

Alpine.start();
