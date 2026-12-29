@extends('layouts.app')

@section('title', 'Login — FlipPlay')

@section('content')
<div class="max-w-md mx-auto px-6 py-16">
    <div class="border border-fp-border bg-fp-surface p-8 rounded-sm space-y-6">
        <div class="border-b border-fp-border pb-4">
            <span class="text-[10px] tracking-widest text-fp-gold uppercase">Autentikasi JWT</span>
            <h1 class="font-display text-3xl italic text-fp-text mt-1">Masuk ke FlipPlay</h1>
            <p class="text-xs text-fp-muted mt-1 font-light">Gunakan akun user atau creator untuk mengakses fitur lengkap.</p>
        </div>

        <!-- Alert Sesi / Sukses -->
        <div id="authAlert" class="hidden p-3 text-xs rounded border"></div>

        <form id="loginForm" onsubmit="handleLogin(event)" class="space-y-5">
            <div>
                <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Email</label>
                <input type="email" id="email" required placeholder="budi@flipplay.local" class="fp-input">
                <p id="error-email" class="hidden text-[11px] text-rose-400 mt-1"></p>
            </div>

            <div>
                <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Password</label>
                <input type="password" id="password" required placeholder="••••••••" class="fp-input">
                <p id="error-password" class="hidden text-[11px] text-rose-400 mt-1"></p>
            </div>

            <button type="submit" id="loginBtn" class="btn-gold w-full py-2.5 text-xs tracking-wider uppercase font-medium rounded cursor-pointer">
                <span>Masuk</span>
            </button>
        </form>

        <div class="pt-4 border-t border-fp-border text-center text-xs text-fp-muted">
            Belum punya akun?
            <a href="/register" class="text-fp-gold hover:underline">Daftar di sini</a>
        </div>

        <!-- Info Akun Demo -->
        <div class="bg-fp-bg border border-fp-border p-3 rounded text-[11px] text-fp-muted space-y-1">
            <p class="text-fp-gold uppercase tracking-wider text-[10px] font-medium">Akun Demo:</p>
            <p>• Creator: <code class="text-fp-text">budi@flipplay.local</code> / <code class="text-fp-text">password123</code></p>
            <p>• User: <code class="text-fp-text">siti@flipplay.local</code> / <code class="text-fp-text">password123</code></p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (AuthStore.isLoggedIn()) {
            window.location.href = '/';
            return;
        }

        const alertBox = document.getElementById('authAlert');
        const alertMsg = sessionStorage.getItem('fp_auth_alert');
        const successMsg = sessionStorage.getItem('fp_auth_success');

        if (alertMsg) {
            alertBox.className = 'p-3 text-xs rounded border bg-[#1C1212] border-fp-red text-rose-200';
            alertBox.textContent = alertMsg;
            alertBox.classList.remove('hidden');
            sessionStorage.removeItem('fp_auth_alert');
        } else if (successMsg) {
            alertBox.className = 'p-3 text-xs rounded border bg-fp-bg border-fp-gold text-fp-gold';
            alertBox.textContent = successMsg;
            alertBox.classList.remove('hidden');
            sessionStorage.removeItem('fp_auth_success');
        }
    });

    function clearFieldErrors() {
        ['email', 'password'].forEach(field => {
            const el = document.getElementById(`error-${field}`);
            if (el) {
                el.textContent = '';
                el.classList.add('hidden');
            }
        });
    }

    async function handleLogin(e) {
        e.preventDefault();
        clearFieldErrors();

        const btn = document.getElementById('loginBtn');
        const alertBox = document.getElementById('authAlert');
        alertBox.classList.add('hidden');

        btn.disabled = true;
        btn.querySelector('span').textContent = 'Memproses...';

        try {
            const { ok, data } = await apiFetch('/auth/login', {
                method: 'POST',
                body: JSON.stringify({
                    email: document.getElementById('email').value,
                    password: document.getElementById('password').value
                })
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
                alertBox.textContent = data.message || 'Login gagal.';
                alertBox.classList.remove('hidden');
                return;
            }

            AuthStore.setSession(data.token, data.user);
            window.location.href = '/';
        } catch (err) {
            alertBox.className = 'p-3 text-xs rounded border bg-[#1C1212] border-fp-red text-rose-200';
            alertBox.textContent = 'Gagal terhubung ke server.';
            alertBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btn.querySelector('span').textContent = 'Masuk';
        }
    }
</script>
@endpush
