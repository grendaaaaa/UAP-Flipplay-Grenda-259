// Konfigurasi terpusat API FlipPlay
const API_BASE_URL = window.FLIPPLAY_CONFIG?.apiBaseUrl || '/api';

// Manajemen sesi di localStorage
const AuthStore = {
    getToken: () => localStorage.getItem('fp_token'),
    getUser: () => {
        try {
            return JSON.parse(localStorage.getItem('fp_user') || 'null');
        } catch {
            return null;
        }
    },
    setSession: (token, user) => {
        localStorage.setItem('fp_token', token);
        localStorage.setItem('fp_user', JSON.stringify(user));
    },
    clearSession: () => {
        localStorage.removeItem('fp_token');
        localStorage.removeItem('fp_user');
    },
    isLoggedIn: () => !!localStorage.getItem('fp_token'),
    isCreator: () => {
        const user = AuthStore.getUser();
        return user && user.role === 'creator';
    }
};

// Toast notification global
function showToast(msg, isError = false) {
    const toast = document.getElementById('toast');
    if (!toast) return;
    toast.className = `fixed bottom-6 right-6 z-50 border text-xs px-5 py-3 rounded shadow-2xl flex items-center gap-3 transition-all ${
        isError ? 'bg-[#1C1212] border-fp-red text-rose-200' : 'bg-fp-surface border-fp-gold text-fp-gold'
    }`;
    toast.innerHTML = `<span class="text-sm">${isError ? '⚠️' : '✦'}</span><span>${msg}</span>`;
    toast.classList.remove('hidden');
    setTimeout(() => toast.classList.add('hidden'), 4000);
}

// Helper Fetch terpusat dengan penanganan Bearer Token, 401, dan 403
async function apiFetch(endpoint, options = {}) {
    const token = AuthStore.getToken();
    const isFormData = options.body instanceof FormData;

    const headers = {
        'Accept': 'application/json',
        ...(isFormData ? {} : { 'Content-Type': 'application/json' }),
        ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
        ...(options.headers || {})
    };

    const response = await fetch(`${API_BASE_URL}${endpoint}`, {
        ...options,
        headers
    });

    let data = {};
    try {
        data = await response.json();
    } catch {
        data = { message: 'Terjadi kesalahan pada respons server.' };
    }

    // Jika 401 (Token kedaluwarsa / tidak valid / belum login) pada route selain login
    if (response.status === 401 && !endpoint.includes('/auth/login')) {
        AuthStore.clearSession();
        sessionStorage.setItem('fp_auth_alert', 'Sesi Anda telah berakhir atau token tidak valid. Silakan login kembali.');
        window.location.href = '/login';
        return { ok: false, status: 401, data };
    }

    // Jika 403 (Role tidak berhak)
    if (response.status === 403) {
        showToast(data.message || 'Akses ditolak (403 Forbidden). Anda tidak memiliki izin.', true);
    }

    return { ok: response.ok, status: response.status, data };
}

// Render Navbar berdasarkan status login & role
function renderNavbar() {
    const navActions = document.getElementById('nav-actions');
    if (!navActions) return;

    const user = AuthStore.getUser();
    const token = AuthStore.getToken();

    if (!token || !user) {
        navActions.innerHTML = `
            <a href="/login" class="text-xs tracking-wider uppercase text-fp-muted hover:text-fp-gold transition-colors">Login</a>
            <a href="/register" class="btn-gold px-4 py-2 text-xs tracking-wider uppercase font-medium rounded">
                <span>Register</span>
            </a>
        `;
        return;
    }

    const creatorLink = user.role === 'creator'
        ? `<a href="/creator-studio" class="text-xs tracking-wider uppercase text-fp-gold hover:underline font-medium">Creator Studio</a>`
        : '';

    const roleBadge = user.role === 'creator'
        ? `<span class="text-[9px] tracking-widest uppercase px-2 py-0.5 border border-fp-gold/50 text-fp-gold rounded-full">CREATOR</span>`
        : `<span class="text-[9px] tracking-widest uppercase px-2 py-0.5 border border-fp-border text-fp-muted rounded-full">USER</span>`;

    navActions.innerHTML = `
        ${creatorLink}
        <div class="flex items-center gap-2 border-l border-fp-border pl-4">
            <span class="text-xs text-fp-text font-medium">${user.name}</span>
            ${roleBadge}
        </div>
        <button id="logoutBtn" onclick="handleLogout()" class="btn-ghost px-3 py-1.5 text-xs rounded cursor-pointer">
            Logout
        </button>
    `;
}

// Proses Logout
async function handleLogout() {
    const btn = document.getElementById('logoutBtn');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Logging out...';
    }

    try {
        await apiFetch('/auth/logout', { method: 'POST' });
    } catch {
        // Abaikan error jaringan saat logout
    } finally {
        AuthStore.clearSession();
        sessionStorage.setItem('fp_auth_success', 'Anda telah berhasil logout.');
        window.location.href = '/login';
    }
}

document.addEventListener('DOMContentLoaded', renderNavbar);
