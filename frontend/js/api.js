// Client API terpusat & Manajemen Sesi JWT FlipPlay
const API_BASE_URL = window.FLIPPLAY_CONFIG?.apiBaseUrl || 'http://127.0.0.1:8000/api';

const AuthStore = {
    getToken: () => localStorage.getItem('fp_token'),
    getRole: () => localStorage.getItem('fp_role') || AuthStore.getUser()?.role || null,
    getUser: () => {
        try {
            return JSON.parse(localStorage.getItem('fp_user') || 'null');
        } catch {
            return null;
        }
    },
    setSession: (token, user) => {
        localStorage.setItem('fp_token', token);
        localStorage.setItem('fp_role', user?.role || 'user');
        localStorage.setItem('fp_user', JSON.stringify(user));
    },
    clearSession: () => {
        localStorage.removeItem('fp_token');
        localStorage.removeItem('fp_role');
        localStorage.removeItem('fp_user');
    },
    isLoggedIn: () => Boolean(localStorage.getItem('fp_token')),
    isCreator: () => AuthStore.getRole() === 'creator'
};

// Escape HTML untuk mencegah XSS saat render data API
function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// Notifikasi Toast global tanpa emoji dekoratif
let toastTimer = null;
function showToast(msg, type = 'success') {
    const toast = document.getElementById('toast');
    if (!toast) return;

    const isError = type === 'error' || type === true;
    toast.className = `fixed bottom-6 right-6 z-50 max-w-sm border text-xs px-5 py-3.5 rounded-lg shadow-2xl flex items-center justify-between gap-4 transition-all ${
        isError
            ? 'bg-[#1D1113] border-[#EF4444]/80 text-[#FEE2E2]'
            : 'bg-[#191919] border-[#D4AF65]/60 text-[#F5F5F5]'
    }`;
    toast.setAttribute('role', 'status');
    toast.setAttribute('aria-live', 'polite');
    toast.innerHTML = `
        <span class="leading-relaxed">${escapeHtml(msg)}</span>
        <button type="button" onclick="this.parentElement.classList.add('hidden')" class="text-[#A3A3A3] hover:text-[#F5F5F5] text-base leading-none px-1" aria-label="Tutup notifikasi">&times;</button>
    `;
    toast.classList.remove('hidden');

    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.add('hidden'), 4500);
}

// Helper Fetch terpusat: otomatis lampirkan Bearer Token, tangani 401 & 403
async function apiFetch(endpoint, options = {}) {
    const token = AuthStore.getToken();
    const isFormData = options.body instanceof FormData;

    const headers = {
        'Accept': 'application/json',
        ...(isFormData ? {} : { 'Content-Type': 'application/json' }),
        ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
        ...(options.headers || {})
    };

    let response;
    try {
        response = await fetch(`${API_BASE_URL}${endpoint}`, {
            ...options,
            headers
        });
    } catch {
        return {
            ok: false,
            status: 0,
            data: { message: 'Tidak dapat terhubung ke server API. Pastikan backend Laravel sedang berjalan.' }
        };
    }

    let data = {};
    try {
        data = await response.json();
    } catch {
        data = { message: 'Respons server tidak valid.' };
    }

    // Penanganan 401 Unauthorized (token hilang / kedaluwarsa / tidak valid)
    if (response.status === 401 && !options.skipAuthRedirect && !endpoint.includes('/auth/login')) {
        AuthStore.clearSession();
        sessionStorage.setItem(
            'fp_auth_alert',
            'Sesi Anda telah berakhir atau token tidak valid. Silakan login kembali.'
        );
        window.location.href = 'login.html';
        return { ok: false, status: 401, data };
    }

    // Penanganan 403 Forbidden (role tidak berhak)
    if (response.status === 403) {
        showToast(data.message || 'Akses ditolak (403). Role Anda tidak memiliki izin untuk aksi ini.', 'error');
    }

    return { ok: response.ok, status: response.status, data };
}

// Render Navbar Desktop + Mobile Menu berdasarkan status login & role
function renderNavbar() {
    const desktopNav = document.getElementById('nav-actions');
    const mobileNav = document.getElementById('mobile-nav-actions');
    const currentPage = window.location.pathname.split('/').pop() || 'index.html';

    const user = AuthStore.getUser();
    const loggedIn = AuthStore.isLoggedIn() && user;

    if (!loggedIn) {
        const guestLinks = `
            <a href="index.html" class="text-xs font-medium tracking-wide py-2 ${currentPage === 'index.html' ? 'text-[#D4AF65]' : 'text-[#A3A3A3] hover:text-[#F5F5F5]'} transition-colors">Beranda</a>
            <a href="index.html#katalog" class="text-xs font-medium tracking-wide py-2 text-[#A3A3A3] hover:text-[#F5F5F5] transition-colors">Katalog</a>
            <a href="login.html" class="btn-ghost text-xs font-medium tracking-wide min-h-[38px] px-4">Masuk</a>
            <a href="register.html" class="btn-gold text-xs tracking-wide min-h-[38px] px-4"><span>Daftar Akun</span></a>
        `;
        if (desktopNav) desktopNav.innerHTML = guestLinks;
        if (mobileNav) mobileNav.innerHTML = guestLinks;
        return;
    }

    const isCreator = AuthStore.isCreator();
    const initials = (user.name || 'FP').trim().split(/\s+/).slice(0, 2).map(w => w[0]?.toUpperCase() || '').join('');
    const creatorLink = isCreator
        ? `<a href="creator-studio.html" class="text-xs font-semibold tracking-wide py-2 ${currentPage === 'creator-studio.html' ? 'text-[#D4AF65]' : 'text-[#E8CA89] hover:text-[#F5F5F5]'} transition-colors">Creator Studio</a>`
        : `<a href="index.html#collectionSection" class="text-xs font-medium tracking-wide py-2 text-[#A3A3A3] hover:text-[#F5F5F5] transition-colors">Koleksi Saya</a>`;

    const roleLabel = isCreator
        ? `<span class="text-[10px] font-semibold tracking-wider uppercase px-2 py-0.5 bg-[#D4AF65]/15 border border-[#D4AF65]/40 text-[#D4AF65] rounded">Creator</span>`
        : `<span class="text-[10px] font-medium tracking-wider uppercase px-2 py-0.5 bg-white/5 border border-white/15 text-[#A3A3A3] rounded">User</span>`;

    const desktopHtml = `
        <a href="index.html" class="text-xs font-medium tracking-wide py-2 ${currentPage === 'index.html' ? 'text-[#D4AF65]' : 'text-[#A3A3A3] hover:text-[#F5F5F5]'} transition-colors">Beranda</a>
        <a href="index.html#katalog" class="text-xs font-medium tracking-wide py-2 text-[#A3A3A3] hover:text-[#F5F5F5] transition-colors">Katalog</a>
        ${creatorLink}
        <div class="flex items-center gap-2.5 border-l border-white/10 pl-4">
            <span class="w-8 h-8 rounded-full bg-[#D4AF65]/18 border border-[#D4AF65]/45 text-[#E8CA89] text-[11px] font-bold inline-flex items-center justify-center shrink-0" aria-hidden="true">${escapeHtml(initials)}</span>
            <div class="flex items-center gap-2">
                <span class="text-xs text-[#F5F5F5] font-medium">${escapeHtml(user.name)}</span>
                ${roleLabel}
            </div>
        </div>
        <button type="button" data-logout-btn onclick="handleLogout(this)" class="btn-ghost text-xs font-medium tracking-wide min-h-[38px] px-4">
            Keluar
        </button>
    `;

    const mobileHtml = `
        <div class="flex items-center justify-between pb-3 border-b border-white/10">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-full bg-[#D4AF65]/18 border border-[#D4AF65]/45 text-[#E8CA89] text-[11px] font-bold inline-flex items-center justify-center">${escapeHtml(initials)}</span>
                <span class="text-sm text-[#F5F5F5] font-medium">${escapeHtml(user.name)}</span>
            </div>
            ${roleLabel}
        </div>
        <a href="index.html" class="block py-2.5 text-xs font-medium tracking-wide ${currentPage === 'index.html' ? 'text-[#D4AF65]' : 'text-[#A3A3A3]'}">Beranda</a>
        <a href="index.html#katalog" class="block py-2.5 text-xs font-medium tracking-wide text-[#A3A3A3]">Katalog</a>
        ${isCreator ? `<a href="creator-studio.html" class="block py-2.5 text-xs font-semibold tracking-wide text-[#D4AF65]">Creator Studio</a>` : `<a href="index.html#collectionSection" class="block py-2.5 text-xs font-medium tracking-wide text-[#A3A3A3]">Koleksi Saya</a>`}
        <button type="button" data-logout-btn onclick="handleLogout(this)" class="btn-ghost w-full text-xs font-medium tracking-wide mt-2">
            Keluar
        </button>
    `;

    if (desktopNav) desktopNav.innerHTML = desktopHtml;
    if (mobileNav) mobileNav.innerHTML = mobileHtml;
}

// Toggle mobile menu
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    const btn = document.getElementById('mobile-menu-btn');
    if (!menu) return;
    const isHidden = menu.classList.toggle('hidden');
    if (btn) btn.setAttribute('aria-expanded', String(!isHidden));
}

// Logout: panggil endpoint /auth/logout lalu hapus token dari localStorage
async function handleLogout(triggerBtn) {
    const buttons = document.querySelectorAll('[data-logout-btn]');
    buttons.forEach(btn => {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner mr-2"></span>Keluar...';
    });

    try {
        await apiFetch('/auth/logout', { method: 'POST', skipAuthRedirect: true });
    } catch {
        // Tetap bersihkan sesi lokal walau jaringan gagal
    } finally {
        AuthStore.clearSession();
        sessionStorage.setItem('fp_auth_success', 'Anda telah berhasil keluar dari sesi.');
        window.location.href = 'login.html';
    }
}

// Tutup modal yang terbuka saat tombol Escape ditekan (Aksesibilitas R-32)
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        document.querySelectorAll('[data-modal]').forEach(modal => {
            modal.classList.add('hidden');
        });
    }
});

document.addEventListener('DOMContentLoaded', renderNavbar);
