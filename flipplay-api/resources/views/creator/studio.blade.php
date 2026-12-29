@extends('layouts.app')

@section('title', 'Creator Studio — FlipPlay')

@section('content')
<div id="studioWrapper" class="hidden max-w-7xl mx-auto px-6 py-10 space-y-10">

    <!-- Header Studio -->
    <div class="flex flex-col md:flex-row md:items-end justify-between border-b border-fp-border pb-6 gap-4">
        <div>
            <span class="text-[10px] tracking-widest text-fp-gold uppercase">Role: Creator Only</span>
            <h1 class="font-display text-3xl md:text-4xl italic text-fp-text mt-1">Creator Studio</h1>
            <p class="text-xs text-fp-muted mt-1 font-light">
                Kelola katalog media FlipPlay & unggah cover gambar melalui <code class="text-fp-gold/90 font-mono">/api/creator/media</code>
            </p>
        </div>
        <a href="/" class="btn-ghost px-4 py-2 text-xs rounded self-start md:self-auto">
            ← Lihat Halaman Utama
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form Tambah / Edit Media -->
        <div class="lg:col-span-1 border border-fp-border bg-fp-surface p-6 rounded-sm h-fit space-y-5">
            <div class="border-b border-fp-border pb-3 flex items-center justify-between">
                <h2 id="formTitle" class="font-display text-2xl italic text-fp-text">Tambah Konten Baru</h2>
                <button type="button" id="cancelEditBtn" onclick="resetForm()" class="hidden text-xs text-fp-muted hover:text-fp-gold cursor-pointer">
                    Batal Edit
                </button>
            </div>

            <div id="formAlert" class="hidden p-3 text-xs rounded border"></div>

            <form id="mediaForm" onsubmit="submitMedia(event)" class="space-y-4">
                <input type="hidden" id="edit_id">

                <div>
                    <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Judul Media *</label>
                    <input type="text" id="title" placeholder="Contoh: Spirited Away" class="fp-input">
                    <p id="error-title" class="hidden text-[11px] text-rose-400 mt-1"></p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Tipe *</label>
                        <select id="type" class="bg-fp-bg border border-fp-border text-xs text-fp-text w-full px-2.5 py-2 rounded focus:border-fp-gold focus:outline-none">
                            <option value="Movie">Movie</option>
                            <option value="Series">Series</option>
                            <option value="Anime">Anime</option>
                            <option value="Podcast">Podcast</option>
                            <option value="Music">Music</option>
                            <option value="Book">Book</option>
                        </select>
                        <p id="error-type" class="hidden text-[11px] text-rose-400 mt-1"></p>
                    </div>
                    <div>
                        <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Genre *</label>
                        <input type="text" id="genre" placeholder="Fantasy / Action" class="fp-input">
                        <p id="error-genre" class="hidden text-[11px] text-rose-400 mt-1"></p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Tahun</label>
                        <input type="number" id="release_year" placeholder="2024" class="fp-input">
                        <p id="error-release_year" class="hidden text-[11px] text-rose-400 mt-1"></p>
                    </div>
                    <div>
                        <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Durasi (m)</label>
                        <input type="number" id="duration_minutes" placeholder="120" class="fp-input">
                        <p id="error-duration_minutes" class="hidden text-[11px] text-rose-400 mt-1"></p>
                    </div>
                    <div>
                        <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Rating</label>
                        <input type="number" step="0.1" id="rating" placeholder="8.5" class="fp-input">
                        <p id="error-rating" class="hidden text-[11px] text-rose-400 mt-1"></p>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Deskripsi</label>
                    <textarea id="description" rows="2" placeholder="Sinopsis singkat..." class="fp-input"></textarea>
                    <p id="error-description" class="hidden text-[11px] text-rose-400 mt-1"></p>
                </div>

                <div>
                    <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Upload Cover (JPG/PNG/WEBP, Max 2MB)</label>
                    <input type="file" id="cover" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-fp-muted file:mr-3 file:py-1.5 file:px-3 file:rounded file:border file:border-fp-border file:text-xs file:bg-fp-bg file:text-fp-gold hover:file:border-fp-gold cursor-pointer">
                    <p id="error-cover" class="hidden text-[11px] text-rose-400 mt-1"></p>
                </div>

                <button type="submit" id="submitBtn" class="btn-gold w-full py-2.5 text-xs tracking-wider uppercase font-medium rounded cursor-pointer">
                    <span>Simpan Konten</span>
                </button>
            </form>
        </div>

        <!-- Daftar Konten Creator -->
        <div class="lg:col-span-2 border border-fp-border bg-fp-surface p-6 rounded-sm space-y-5">
            <div class="flex items-center justify-between border-b border-fp-border pb-3">
                <h2 class="font-display text-2xl italic text-fp-text">Daftar Konten Katalog</h2>
                <button onclick="loadCreatorMedia()" class="btn-ghost px-3 py-1.5 text-xs rounded cursor-pointer">Segarkan</button>
            </div>

            <div id="creatorMediaList" class="space-y-4">
                <!-- Diisi oleh JS -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Route Guard: Hanya boleh diakses oleh user yang sudah login dengan role 'creator'
    (function routeGuard() {
        if (!AuthStore.isLoggedIn()) {
            sessionStorage.setItem('fp_auth_alert', 'Silakan login terlebih dahulu untuk mengakses Creator Studio.');
            window.location.href = '/login';
            return;
        }
        if (!AuthStore.isCreator()) {
            sessionStorage.setItem('fp_auth_alert', 'Akses ditolak! Halaman Creator Studio hanya dapat diakses oleh role Creator.');
            window.location.href = '/login';
            return;
        }
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('studioWrapper').classList.remove('hidden');
            loadCreatorMedia();
        });
    })();

    function clearFieldErrors() {
        ['title', 'type', 'genre', 'release_year', 'duration_minutes', 'rating', 'description', 'cover'].forEach(f => {
            const el = document.getElementById(`error-${f}`);
            if (el) {
                el.textContent = '';
                el.classList.add('hidden');
            }
        });
        document.getElementById('formAlert').classList.add('hidden');
    }

    function resetForm() {
        document.getElementById('mediaForm').reset();
        document.getElementById('edit_id').value = '';
        document.getElementById('formTitle').textContent = 'Tambah Konten Baru';
        document.getElementById('submitBtn').querySelector('span').textContent = 'Simpan Konten';
        document.getElementById('cancelEditBtn').classList.add('hidden');
        clearFieldErrors();
    }

    // Ambil daftar media dari endpoint Creator Studio
    async function loadCreatorMedia() {
        const list = document.getElementById('creatorMediaList');
        list.innerHTML = '<div class="py-10 text-center text-fp-muted text-xs">Memuat data konten...</div>';

        try {
            const { ok, data } = await apiFetch('/creator/media');
            if (!ok || !data.data || data.data.length === 0) {
                list.innerHTML = '<div class="py-10 text-center text-fp-subtle text-xs">Belum ada konten media.</div>';
                return;
            }

            list.innerHTML = data.data.map(m => {
                const thumb = m.cover_url
                    ? `<img src="${m.cover_url}" alt="${m.title}" class="w-16 h-20 object-cover rounded-sm border border-fp-border shrink-0">`
                    : `<div class="w-16 h-20 bg-fp-bg border border-fp-border rounded-sm flex items-center justify-center text-[10px] text-fp-subtle shrink-0">No Cover</div>`;

                const safeJson = encodeURIComponent(JSON.stringify(m));

                return `
                    <div class="bg-fp-surface2 border border-fp-border p-4 rounded-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            ${thumb}
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[9px] tracking-widest uppercase px-2 py-0.5 border border-fp-border text-fp-muted rounded-full">${m.type}</span>
                                    <span class="text-xs text-fp-gold">★ ${m.rating}</span>
                                </div>
                                <h3 class="font-display text-xl italic text-fp-text mt-1">${m.title}</h3>
                                <p class="text-xs text-fp-muted font-light">${m.genre} ${m.release_year ? '• ' + m.release_year : ''}</p>
                                ${m.cover_url ? `<a href="${m.cover_url}" target="_blank" class="text-[11px] text-fp-gold hover:underline inline-block mt-1">Lihat File Cover ↗</a>` : ''}
                            </div>
                        </div>
                        <div class="flex items-center gap-2 self-end sm:self-center">
                            <button onclick="startEdit('${safeJson}')" class="btn-ghost px-3 py-1.5 text-xs rounded cursor-pointer">Edit</button>
                            <button onclick="deleteCreatorMedia(${m.id}, '${(m.title || '').replace(/'/g, "\\'")}')" class="border border-fp-border hover:border-fp-red text-rose-400 px-3 py-1.5 text-xs rounded cursor-pointer transition-colors">Hapus</button>
                        </div>
                    </div>
                `;
            }).join('');
        } catch (err) {
            list.innerHTML = `<div class="py-10 text-center text-rose-400 text-xs">${err.message}</div>`;
        }
    }

    function startEdit(encodedMedia) {
        const m = JSON.parse(decodeURIComponent(encodedMedia));
        clearFieldErrors();
        document.getElementById('edit_id').value = m.id;
        document.getElementById('title').value = m.title || '';
        document.getElementById('type').value = m.type || 'Movie';
        document.getElementById('genre').value = m.genre || '';
        document.getElementById('release_year').value = m.release_year || '';
        document.getElementById('duration_minutes').value = m.duration_minutes || '';
        document.getElementById('rating').value = m.rating ?? '';
        document.getElementById('description').value = m.description || '';

        document.getElementById('formTitle').textContent = 'Edit Konten';
        document.getElementById('submitBtn').querySelector('span').textContent = 'Perbarui Konten';
        document.getElementById('cancelEditBtn').classList.remove('hidden');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Submit Tambah / Edit menggunakan FormData
    async function submitMedia(e) {
        e.preventDefault();
        clearFieldErrors();

        const editId = document.getElementById('edit_id').value;
        const btn = document.getElementById('submitBtn');
        const alertBox = document.getElementById('formAlert');

        btn.disabled = true;
        btn.querySelector('span').textContent = 'Mengirim...';

        const formData = new FormData();
        formData.append('title', document.getElementById('title').value);
        formData.append('type', document.getElementById('type').value);
        formData.append('genre', document.getElementById('genre').value);

        const year = document.getElementById('release_year').value;
        const duration = document.getElementById('duration_minutes').value;
        const rating = document.getElementById('rating').value;
        const desc = document.getElementById('description').value;
        const coverFile = document.getElementById('cover').files[0];

        if (year) formData.append('release_year', year);
        if (duration) formData.append('duration_minutes', duration);
        if (rating !== '') formData.append('rating', rating);
        if (desc) formData.append('description', desc);
        if (coverFile) formData.append('cover', coverFile);

        let endpoint = '/creator/media';
        if (editId) {
            endpoint = `/creator/media/${editId}`;
            formData.append('_method', 'PATCH');
        }

        try {
            const { ok, data } = await apiFetch(endpoint, {
                method: 'POST',
                body: formData
            });

            if (!ok) {
                if (data.errors) {
                    Object.entries(data.errors).forEach(([field, msgs]) => {
                        const errEl = document.getElementById(`error-${field}`);
                        if (errEl) {
                            errEl.textContent = msgs[0];
                            errEl.classList.remove('hidden');
                        }
                    });
                }
                alertBox.className = 'p-3 text-xs rounded border bg-[#1C1212] border-fp-red text-rose-200';
                alertBox.textContent = data.message || 'Gagal menyimpan konten.';
                alertBox.classList.remove('hidden');
                return;
            }

            showToast(data.message || 'Konten berhasil disimpan.');
            resetForm();
            loadCreatorMedia();
        } catch (err) {
            showToast('Terjadi kesalahan jaringan.', true);
        } finally {
            btn.disabled = false;
            btn.querySelector('span').textContent = editId ? 'Perbarui Konten' : 'Simpan Konten';
        }
    }

    async function deleteCreatorMedia(id, title) {
        if (!confirm(`Yakin ingin menghapus '${title}' dari FlipPlay?`)) return;

        const { ok, data } = await apiFetch(`/creator/media/${id}`, {
            method: 'DELETE'
        });

        if (ok) {
            showToast(data.message);
            loadCreatorMedia();
        } else {
            showToast(data.message || 'Gagal menghapus konten.', true);
        }
    }
</script>
@endpush
