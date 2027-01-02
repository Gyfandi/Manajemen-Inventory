// CRUD asinkron: semua data diambil dan dikirim ke /api memakai Fetch API.

function cookie(nama) {
    const cocok = document.cookie.match(new RegExp('(?:^|; )' + nama + '=([^;]*)'));
    return cocok ? decodeURIComponent(cocok[1]) : '';
}

async function api(url, { method = 'GET', body } = {}) {
    let respons;
    try {
        respons = await fetch(url, {
            method,
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-XSRF-TOKEN': cookie('XSRF-TOKEN'),
                ...(body ? { 'Content-Type': 'application/json' } : {}),
            },
            body: body ? JSON.stringify(body) : undefined,
        });
    } catch {
        throw { message: 'Tidak bisa terhubung ke server. Periksa koneksi lalu coba lagi.' };
    }

    // Sesi habis: kembali ke halaman login.
    if (respons.status === 401 || respons.status === 419) {
        window.location.assign('/login');
        throw { message: 'Sesi berakhir, silakan login lagi.' };
    }

    const data = await respons.json().catch(() => null);

    if (!respons.ok) {
        const pesan = respons.status >= 500 ? 'Terjadi kesalahan di server.' : data?.message;
        throw { message: pesan || 'Permintaan gagal.', errors: data?.errors || {} };
    }

    return data;
}

// Ambil semua halaman, untuk pilihan dropdown.
async function semua(url) {
    let hasil = [];
    let halaman = 1;
    let terakhir = 1;
    do {
        const data = await api(`${url}?per_page=100&page=${halaman}`);
        hasil = hasil.concat(data.data);
        terakhir = data.last_page || 1;
        halaman += 1;
    } while (halaman <= terakhir);
    return hasil;
}

const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 2, minimumFractionDigits: 0 });

function hariIni() {
    const d = new Date();
    return [d.getFullYear(), d.getMonth() + 1, d.getDate()].map((n) => String(n).padStart(2, '0')).join('-');
}

document.addEventListener('alpine:init', () => {
    window.Alpine.data('crud', (config) => ({
        config,
        items: [],
        meta: { current_page: 1, last_page: 1, total: 0 },
        search: '',
        memuat: true,
        gagal: '',
        opsi: {},
        formTerbuka: false,
        editId: null,
        form: {},
        errors: {},
        pesanForm: '',
        menyimpan: false,
        hapusItem: null,
        menghapus: false,
        notif: null,
        urutan: 0,

        async init() {
            await this.muat(1);
            if (this.config.baru) this.buka();
        },

        async muat(halaman = this.meta.current_page) {
            const urutan = ++this.urutan; // abaikan respons lama saat mengetik cepat
            this.memuat = true;
            this.gagal = '';
            try {
                const query = new URLSearchParams({ page: halaman, per_page: 10, search: this.search.trim() });
                const data = await api(`${this.config.url}?${query}`);
                if (urutan !== this.urutan) return;
                if (data.data.length === 0 && data.current_page > 1) return this.muat(data.current_page - 1);
                this.items = data.data;
                this.meta = data;
            } catch (e) {
                if (urutan === this.urutan) this.gagal = e.message;
            } finally {
                if (urutan === this.urutan) this.memuat = false;
            }
        },

        async muatOpsi() {
            for (const f of this.config.fields) {
                if (!f.source) continue;
                const rows = f.source.paginated ? await semua(f.source.url) : (await api(f.source.url)).data;
                this.opsi[f.name] = rows.map((r) => ({
                    value: String(r.id),
                    text: f.source.label.map((k) => r[k]).join(' - ') + (f.source.stok ? ` (stok ${r.stok} ${r.satuan})` : ''),
                }));
            }
        },

        daftarOpsi(f) {
            if (f.source) return this.opsi[f.name] || [];
            const daftar = f.options.map((o) => ({ value: o, text: o }));
            const nilai = this.form[f.name];
            if (nilai && !f.options.includes(nilai)) daftar.unshift({ value: nilai, text: nilai });
            return daftar;
        },

        tampilField(f) {
            return !(f.createOnly && this.editId);
        },

        async buka(item = null) {
            this.errors = {};
            this.pesanForm = '';
            this.editId = item?.id ?? null;
            this.form = {};
            for (const f of this.config.fields) {
                let nilai = item ? item[f.name] : (f.type === 'date' ? hariIni() : (f.name === 'stok' ? 0 : ''));
                if (f.type === 'date' && nilai) nilai = String(nilai).slice(0, 10);
                this.form[f.name] = nilai === null || nilai === undefined ? '' : String(nilai);
            }
            this.formTerbuka = true;
            try {
                await this.muatOpsi();
                // Pasang ulang nilai setelah opsi dropdown tersedia.
                await this.$nextTick();
                this.$root.querySelectorAll('select[data-field]').forEach((el) => { el.value = this.form[el.dataset.field]; });
            } catch (e) {
                this.pesanForm = e.message;
            }
        },

        async simpan() {
            if (this.menyimpan) return;
            this.menyimpan = true;
            this.errors = {};
            this.pesanForm = '';
            const body = {};
            for (const f of this.config.fields) {
                if (this.tampilField(f)) body[f.name] = this.form[f.name] === '' ? null : this.form[f.name];
            }
            try {
                const data = await api(this.editId ? `${this.config.url}/${this.editId}` : this.config.url, {
                    method: this.editId ? 'PUT' : 'POST',
                    body,
                });
                this.formTerbuka = false;
                this.beriTahu('success', data.message);
                await this.muat(this.editId ? this.meta.current_page : 1);
            } catch (e) {
                this.errors = e.errors || {};
                this.pesanForm = e.message;
            } finally {
                this.menyimpan = false;
            }
        },

        async hapus() {
            if (this.menghapus) return;
            this.menghapus = true;
            try {
                const data = await api(`${this.config.url}/${this.hapusItem.id}`, { method: 'DELETE' });
                this.beriTahu('success', data.message);
                await this.muat();
            } catch (e) {
                this.beriTahu('error', e.errors?.jumlah?.[0] || e.message);
            } finally {
                this.menghapus = false;
                this.hapusItem = null;
            }
        },

        beriTahu(jenis, pesan) {
            this.notif = { jenis, pesan };
            clearTimeout(this.timer);
            this.timer = setTimeout(() => { this.notif = null; }, 5000);
        },

        nilai(item, kolom) {
            const v = kolom.key.split('.').reduce((o, k) => o?.[k], item);
            if (v === null || v === undefined || v === '') return '-';
            if (kolom.format === 'rupiah') return rupiah.format(Number(v));
            if (kolom.format === 'tanggal') {
                return new Date(`${String(v).slice(0, 10)}T00:00:00`).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
            }
            return v;
        },
    }));
});
