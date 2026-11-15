document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('#book-form');
    if (!form) return;
    const rows = document.querySelector('#book-rows');
    const search = document.querySelector('#book-search');
    const notice = document.querySelector('#notice');
    const role = form.dataset.role;
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const fields = ['kode_buku', 'judul', 'penulis', 'kategori', 'stok'];
    let searchTimer;

    function message(text, type = 'success') {
        notice.textContent = text;
        notice.className = 'notice visible ' + (type === 'error' ? 'notice-error' : 'notice-success');
        window.setTimeout(() => notice.classList.remove('visible'), 4200);
    }

    async function request(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': token,
                ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                ...options.headers,
            },
        });
        const payload = await response.json();
        if (!response.ok) {
            const validation = payload.errors ? Object.values(payload.errors).flat().join(' ') : null;
            throw new Error(validation || payload.message || 'Terjadi kesalahan. Silakan coba lagi.');
        }
        return payload;
    }

    function cell(row, value, className = '') {
        const td = document.createElement('td');
        td.textContent = value ?? '—';
        if (className) td.className = className;
        row.append(td);
        return td;
    }

    function render(books) {
        document.querySelector('#book-count').textContent = books.length;
        rows.replaceChildren();
        if (!books.length) {
            const tr = document.createElement('tr');
            const td = cell(tr, 'Buku tidak ditemukan. Coba kata kunci lain.', 'empty-state');
            td.colSpan = 6;
            rows.append(tr);
            return;
        }
        books.forEach((book) => {
            const tr = document.createElement('tr');
            cell(tr, book.kode_buku, 'code-cell');
            cell(tr, book.judul, 'title-cell');
            cell(tr, book.penulis);
            const category = cell(tr, book.kategori);
            category.replaceChildren();
            const badge = document.createElement('span');
            badge.className = 'category-badge';
            badge.textContent = book.kategori;
            category.append(badge);
            const stock = cell(tr, book.stok);
            stock.className = 'stock-cell';
            const action = document.createElement('td');
            action.className = 'action-cell';
            if (role === 'admin') {
                const edit = document.createElement('button');
                edit.type = 'button';
                edit.className = 'icon-action edit-action';
                edit.textContent = 'Edit';
                edit.addEventListener('click', () => beginEdit(book));
                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'icon-action delete-action';
                remove.textContent = 'Hapus';
                remove.addEventListener('click', () => removeBook(book));
                action.append(edit, remove);
            } else {
                action.textContent = '—';
                action.classList.add('muted');
            }
            tr.append(action);
            rows.append(tr);
        });
    }

    async function loadBooks() {
        const url = new URL(form.dataset.storeUrl.replace(/\/$/, '') + '/data', window.location.origin);
        if (search.value.trim()) url.searchParams.set('q', search.value.trim());
        try {
            const payload = await request(url);
            render(payload.data);
        } catch (error) {
            message(error.message, 'error');
        }
    }

    function resetForm() {
        form.reset();
        document.querySelector('#book-id').value = '';
        document.querySelector('#form-title').textContent = 'Tambah buku';
        document.querySelector('#save-book').textContent = 'Simpan Buku';
        document.querySelector('#cancel-edit').classList.add('hidden');
    }

    function beginEdit(book) {
        document.querySelector('#book-id').value = book.id;
        fields.forEach((field) => { form.elements[field].value = book[field]; });
        document.querySelector('#form-title').textContent = 'Ubah data buku';
        document.querySelector('#save-book').textContent = 'Simpan Perubahan';
        document.querySelector('#cancel-edit').classList.remove('hidden');
        document.querySelector('#kode_buku').focus();
        document.querySelector('.form-panel').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const id = document.querySelector('#book-id').value;
        const body = Object.fromEntries(fields.map((field) => [field, form.elements[field].value]));
        const button = document.querySelector('#save-book');
        button.disabled = true;
        try {
            const url = id ? form.dataset.updateBase + '/' + id : form.dataset.storeUrl;
            const payload = await request(url, { method: id ? 'PUT' : 'POST', body: JSON.stringify(body) });
            message(payload.message);
            resetForm();
            await loadBooks();
        } catch (error) {
            message(error.message, 'error');
        } finally {
            button.disabled = false;
        }
    });

    async function removeBook(book) {
        if (!window.confirm('Hapus buku “' + book.judul + '” dari koleksi?')) return;
        try {
            const payload = await request(form.dataset.updateBase + '/' + book.id, { method: 'DELETE' });
            message(payload.message);
            await loadBooks();
        } catch (error) {
            message(error.message, 'error');
        }
    }

    document.querySelector('#cancel-edit').addEventListener('click', resetForm);
    search.addEventListener('input', () => {
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(loadBooks, 240);
    });
    loadBooks();
});
