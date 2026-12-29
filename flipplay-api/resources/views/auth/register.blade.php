@extends('layouts.app')

@section('title', 'Register — FlipPlay')

@section('content')
<div class="max-w-md mx-auto px-6 py-14">
    <div class="border border-fp-border bg-fp-surface p-8 rounded-sm space-y-6">
        <div class="border-b border-fp-border pb-4">
            <span class="text-[10px] tracking-widest text-fp-gold uppercase">Buat Akun Baru</span>
            <h1 class="font-display text-3xl italic text-fp-text mt-1">Daftar FlipPlay</h1>
            <p class="text-xs text-fp-muted mt-1 font-light">Pilih role User untuk mengoleksi media atau Creator untuk mengelola konten.</p>
        </div>

        <div id="regAlert" class="hidden p-3 text-xs rounded border"></div>

        <form id="registerForm" onsubmit="handleRegister(event)" class="space-y-4">
            <div>
                <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Nama Lengkap *</label>
                <input type="text" id="name" required placeholder="Nama Anda" class="fp-input">
                <p id="error-name" class="hidden text-[11px] text-rose-400 mt-1"></p>
            </div>

            <div>
                <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Email *</label>
                <input type="email" id="email" required placeholder="email@contoh.com" class="fp-input">
                <p id="error-email" class="hidden text-[11px] text-rose-400 mt-1"></p>
            </div>

            <div>
                <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Role *</label>
                <select id="role" class="bg-fp-bg border border-fp-border text-xs text-fp-text w-full px-3 py-2 rounded focus:border-fp-gold focus:outline-none">
                    <option value="user">User (Penonton / Kolektor)</option>
                    <option value="creator">Creator (Pengelola Konten)</option>
                </select>
                <p id="error-role" class="hidden text-[11px] text-rose-400 mt-1"></p>
            </div>

            <div>
                <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Password *</label>
                <input type="password" id="password" required placeholder="Minimal 6 karakter" class="fp-input">
                <p id="error-password" class="hidden text-[11px] text-rose-400 mt-1"></p>
            </div>

            <div>
                <label class="block text-[11px] tracking-widest uppercase text-fp-muted mb-1">Konfirmasi Password *</label>
                <input type="password" id="password_confirmation" required placeholder="Ulangi password" class="fp-input">
            </div>

            <button type="submit" id="regBtn" class="btn-gold w-full py-2.5 text-xs tracking-wider uppercase font-medium rounded cursor-pointer mt-2">
                <span>Daftar Sekarang</span>
            </button>
        </form>

        <div class="pt-4 border-t border-fp-border text-center text-xs text-fp-muted">
            Sudah punya akun?
            <a href="/login" class="text-fp-gold hover:underline">Masuk di sini</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (AuthStore.isLoggedIn()) {
            window.location.href = '/';
        }
    });

    function clearFieldErrors() {
        ['name', 'email', 'role', 'password'].forEach(field => {
            const el = document.getElementById(`error-${field}`);
            if (el) {
                el.textContent = '';
                el.classList.add('hidden');
            }
        });
    }

    async function handleRegister(e) {
        e.preventDefault();
        clearFieldErrors();

        const btn = document.getElementById('regBtn');
        const alertBox = document.getElementById('regAlert');
        alertBox.classList.add('hidden');

        btn.disabled = true;
        btn.querySelector('span').textContent = 'Mendaftarkan...';

        try {
            const { ok, data } = await apiFetch('/auth/register', {
                method: 'POST',
                body: JSON.stringify({
                    name: document.getElementById('name').value,
                    email: document.getElementById('email').value,
                    role: document.getElementById('role').value,
                    password: document.getElementById('password').value,
                    password_confirmation: document.getElementById('password_confirmation').value,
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
                alertBox.textContent = data.message || 'Registrasi gagal.';
                alertBox.classList.remove('hidden');
                return;
            }

            sessionStorage.setItem('fp_auth_success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
            window.location.href = '/login';
        } catch (err) {
            alertBox.className = 'p-3 text-xs rounded border bg-[#1C1212] border-fp-red text-rose-200';
            alertBox.textContent = 'Gagal terhubung ke server.';
            alertBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btn.querySelector('span').textContent = 'Daftar Sekarang';
        }
    }
</script>
@endpush
