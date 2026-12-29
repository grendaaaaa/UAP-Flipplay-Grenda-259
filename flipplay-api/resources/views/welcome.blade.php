@extends('layouts.app')

@section('title', 'FlipPlay — Katalog & Koleksi Media')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 space-y-12">

    <!-- Section 1: Koleksi Pribadi (Hanya jika login) -->
    <section id="collectionSection" class="hidden border border-fp-border bg-fp-surface p-7 rounded-sm">
        <div class="flex flex-col md:flex-row md:items-end justify-between border-b border-fp-border pb-5 mb-6 gap-3">
            <div>
                <span class="text-[10px] tracking-widest text-fp-gold uppercase">Koleksi Pribadi</span>
                <h2 class="font-display text-2xl md:text-3xl italic text-fp-text mt-0.5">
                    Koleksi Media: <span id="collectionUserName" class="text-fp-gold">...</span>
                </h2>
                <p class="text-xs text-fp-muted mt-1 font-light">
                    Protected Route <code class="text-fp-gold/90 font-mono">GET /api/users/{userId}/collection</code>
                </p>
            </div>
            <div class="text-xs tracking-widest uppercase text-fp-muted border border-fp-border px-3 py-1.5 self-start md:self-auto">
                Total: <span id="collectionCount" class="text-fp-gold font-medium">0</span> Tersimpan
            </div>
        </div>

        <div id="collectionGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5"></div>
    </section>

    <!-- Section 2: Katalog Media (Public Route) -->
    <section class="border border-fp-border bg-fp-surface p-7 rounded-sm space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between border-b border-fp-border pb-5 gap-4">
            <div>
                <span class="text-[10px] tracking-widest text-fp-gold uppercase">Katalog FlipPlay</span>
                <h2 class="font-display text-2xl md:text-3xl italic text-fp-text mt-0.5">
                    Daftar Semua Media
                </h2>
                <p class="text-xs text-fp-muted mt-1 font-light">
                    Public Route <code class="text-fp-gold/90 font-mono">GET /api/media</code>
                </p>
            </div>

            <!-- Search and Filters -->
            <div class="flex flex-wrap items-center gap-3">
                <div class="w-56">
                    <input type="text" id="searchInput" placeholder="Cari judul media..." oninput="debouncedFetchMedia()" class="fp-input">
                </div>

                <select id="typeFilter" onchange="fetchMedia()" class="bg-fp-bg border border-fp-border text-xs text-fp-text px-3 py-2 rounded focus:border-fp-gold focus:outline-none cursor-pointer">
                    <option value="">Semua Format</option>
                    <option value="Movie">Movie</option>
                    <option value="Series">Series</option>
                    <option value="Anime">Anime</option>
                    <option value="Podcast">Podcast</option>
                    <option value="Music">Music</option>
                    <option value="Book">Book</option>
                </select>

                <button onclick="fetchMedia()" class="btn-ghost px-3 py-2 text-xs rounded cursor-pointer">
                    Segarkan
                </button>
            </div>
        </div>

        <div id="mediaGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5"></div>
    </section>
</div>

<!-- Modal: Simpan ke Koleksi -->
<div id="collectModal" class="hidden fixed inset-0 bg-[#0C0C0C]/85 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-fp-surface border border-fp-border max-w-md w-full p-8 rounded-sm shadow-2xl space-y-5">
        <div class="flex items-center justify-between border-b border-fp-border pb-3">
            <div>
                <span class="text-[9px] tracking-widest text-fp-gold uppercase">Simpan Koleksi</span>
                <h3 class="font-display text-2xl italic text-fp-text">Koleksi Pengguna</h3>
            </div>
            <button onclick="closeModal('collectModal')" class="text-fp-muted hover:text-fp-gold text-2xl cursor-pointer leading-none">&times;</button>
        </div>

        <form id="collectForm" onsubmit="submitAddToCollection(event)" class="space-y-4">
            <input type="hidden" id="collect_media_id">

            <div class="bg-fp-bg p-3 border border-fp-border rounded">
                <span class="text-[10px] text-fp-muted uppercase tracking-wider block">Media Terpilih</span>
                <span id="collect_media_title" class="font-display text-lg italic text-fp-gold block mt-0.5"></span>
            </div>

            <div>
                <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Status Progres</label>
                <select id="collect_status" class="bg-fp-bg border border-fp-border text-xs text-fp-text w-full px-3 py-2 rounded focus:border-fp-gold focus:outline-none">
                    <option value="watching">Watching (Sedang Menikmati)</option>
                    <option value="completed">Completed (Selesai)</option>
                    <option value="plan_to_watch">Plan to Watch (Direncanakan)</option>
                    <option value="on_hold">On Hold (Ditunda)</option>
                    <option value="dropped">Dropped (Berhenti)</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Skor Rating Pribadi (1 - 10)</label>
                <input type="number" min="1" max="10" id="collect_rating" placeholder="Contoh: 9" class="fp-input">
            </div>

            <div>
                <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Catatan / Review</label>
                <textarea id="collect_notes" rows="2" placeholder="Bagikan impresi..." class="fp-input"></textarea>
            </div>

            <div class="flex justify-end items-center gap-3 pt-4 border-t border-fp-border">
                <button type="button" onclick="closeModal('collectModal')" class="text-xs text-fp-muted hover:text-fp-text px-3 py-2 cursor-pointer">Batal</button>
                <button type="submit" id="collectSubmitBtn" class="btn-gold px-5 py-2 text-xs tracking-wider uppercase font-medium rounded cursor-pointer">
                    <span>Konfirmasi Koleksi</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let searchTimer = null;

    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    function debouncedFetchMedia() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(fetchMedia, 300);
    }

    function escapeQuote(str) {
        return (str || '').replace(/'/g, "\\'");
    }

    // 1. Ambil Katalog Media (Public)
    async function fetchMedia() {
        const search = document.getElementById('searchInput').value;
        const type = document.getElementById('typeFilter').value;
        const grid = document.getElementById('mediaGrid');

        grid.innerHTML = '<div class="col-span-full py-12 text-center text-fp-muted text-xs font-light tracking-wider">Memuat katalog media...</div>';

        try {
            const params = new URLSearchParams();
            if (search) params.append('search', search);
            if (type) params.append('type', type);

            const { ok, data } = await apiFetch(`/media?${params.toString()}`);

            if (!ok || !data.data || data.data.length === 0) {
                grid.innerHTML = '<div class="col-span-full py-12 text-center text-fp-subtle text-xs font-light">Tidak ada media yang ditemukan.</div>';
                return;
            }

            grid.innerHTML = data.data.map(m => {
                const coverHtml = m.cover_url
                    ? `<img src="${m.cover_url}" alt="${m.title}" class="w-full h-44 object-cover rounded-sm mb-3 border border-fp-border">`
                    : `<div class="w-full h-44 bg-fp-bg border border-fp-border rounded-sm mb-3 flex items-center justify-center text-fp-subtle text-xs italic font-display">No Cover</div>`;

                return `
                    <div class="bg-fp-surface2 border border-fp-border p-4 rounded-sm flex flex-col justify-between hover:border-fp-gold/40 transition-all">
                        <div>
                            ${coverHtml}
                            <div class="flex items-center justify-between text-xs mb-2">
                                <span class="text-[9px] tracking-widest uppercase px-2 py-0.5 border border-fp-border text-fp-muted rounded-full">${m.type}</span>
                                <span class="text-xs font-medium text-fp-gold">★ ${m.rating}</span>
                            </div>
                            <h3 class="font-display text-xl italic text-fp-text line-clamp-1">${m.title}</h3>
                            <p class="text-xs text-fp-muted font-light mt-0.5">${m.genre} ${m.release_year ? '• ' + m.release_year : ''}</p>
                            <p class="text-[11px] text-fp-subtle leading-relaxed line-clamp-2 mt-2">${m.description || 'Tidak ada deskripsi.'}</p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-fp-border">
                            <button onclick="promptCollect(${m.id}, '${escapeQuote(m.title)}')" class="btn-ghost w-full py-1.5 text-xs tracking-wider uppercase rounded cursor-pointer">
                                + Koleksi
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        } catch (err) {
            grid.innerHTML = `<div class="col-span-full py-12 text-center text-rose-400 text-xs">Gagal memuat katalog: ${err.message}</div>`;
        }
    }

    // 2. Ambil Koleksi Pengguna yang Sedang Login (Protected)
    async function loadUserCollection() {
        const user = AuthStore.getUser();
        const section = document.getElementById('collectionSection');
        if (!AuthStore.isLoggedIn() || !user) {
            section.classList.add('hidden');
            return;
        }

        section.classList.remove('hidden');
        const grid = document.getElementById('collectionGrid');
        grid.innerHTML = '<div class="col-span-full py-8 text-center text-fp-muted text-xs font-light">Memuat koleksi...</div>';

        try {
            const { ok, data } = await apiFetch(`/users/${user.id}/collection`);
            if (!ok) {
                grid.innerHTML = `<div class="col-span-full py-8 text-center text-rose-400 text-xs">${data.message || 'Gagal memuat koleksi.'}</div>`;
                return;
            }

            document.getElementById('collectionUserName').textContent = data.data.user.name;
            document.getElementById('collectionCount').textContent = data.data.collection_count;

            if (data.data.collection.length === 0) {
                grid.innerHTML = '<div class="col-span-full py-8 text-center text-fp-subtle text-xs font-light">Belum ada media di koleksi Anda.</div>';
                return;
            }

            grid.innerHTML = data.data.collection.map(item => `
                <div class="bg-fp-surface2 border border-fp-border p-5 rounded-sm flex flex-col justify-between hover:border-fp-gold/40 transition-all">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[9px] tracking-widest uppercase px-2 py-0.5 border border-fp-gold/50 text-fp-gold rounded-full">${item.pivot_data?.status || 'saved'}</span>
                            <span class="text-xs text-fp-gold">Skor: <strong>${item.pivot_data?.personal_rating || item.rating}</strong>/10</span>
                        </div>
                        <h4 class="font-display text-xl italic text-fp-text">${item.title}</h4>
                        <p class="text-xs text-fp-muted font-light">${item.type} • ${item.genre}</p>
                        ${item.pivot_data?.notes ? `<div class="bg-fp-bg p-2.5 border border-fp-border text-xs text-fp-muted italic rounded-sm">"${item.pivot_data.notes}"</div>` : ''}
                    </div>
                    <div class="mt-4 pt-3 border-t border-fp-border flex justify-end">
                        <button onclick="removeFromCollection(${user.id}, ${item.id}, '${escapeQuote(item.title)}')" class="text-[11px] tracking-wider uppercase text-fp-muted hover:text-rose-400 transition-colors cursor-pointer">
                            Lepas dari Koleksi →
                        </button>
                    </div>
                </div>
            `).join('');
        } catch (err) {
            grid.innerHTML = `<div class="col-span-full py-8 text-center text-rose-400 text-xs">${err.message}</div>`;
        }
    }

    function promptCollect(mediaId, title) {
        if (!AuthStore.isLoggedIn()) {
            sessionStorage.setItem('fp_auth_alert', 'Silakan login terlebih dahulu untuk menambahkan media ke koleksi.');
            window.location.href = '/login';
            return;
        }
        document.getElementById('collect_media_id').value = mediaId;
        document.getElementById('collect_media_title').textContent = title;
        document.getElementById('collect_notes').value = '';
        document.getElementById('collect_rating').value = '';
        openModal('collectModal');
    }

    async function submitAddToCollection(e) {
        e.preventDefault();
        const user = AuthStore.getUser();
        const btn = document.getElementById('collectSubmitBtn');
        btn.disabled = true;
        btn.querySelector('span').textContent = 'Menyimpan...';

        try {
            const { ok, data } = await apiFetch(`/users/${user.id}/collection`, {
                method: 'POST',
                body: JSON.stringify({
                    media_id: parseInt(document.getElementById('collect_media_id').value),
                    status: document.getElementById('collect_status').value,
                    personal_rating: document.getElementById('collect_rating').value ? parseInt(document.getElementById('collect_rating').value) : null,
                    notes: document.getElementById('collect_notes').value || null
                })
            });

            if (!ok) {
                showToast(data.message || 'Gagal menyimpan ke koleksi.', true);
                return;
            }

            showToast(data.message);
            closeModal('collectModal');
            loadUserCollection();
        } catch (err) {
            showToast('Terjadi kesalahan jaringan.', true);
        } finally {
            btn.disabled = false;
            btn.querySelector('span').textContent = 'Konfirmasi Koleksi';
        }
    }

    async function removeFromCollection(userId, mediaId, title) {
        if (!confirm(`Hapus '${title}' dari koleksi Anda?`)) return;

        const { ok, data } = await apiFetch(`/users/${userId}/collection/${mediaId}`, {
            method: 'DELETE'
        });

        if (ok) {
            showToast(data.message);
            loadUserCollection();
        } else {
            showToast(data.message || 'Gagal menghapus dari koleksi.', true);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        fetchMedia();
        loadUserCollection();
    });
</script>
@endpush
