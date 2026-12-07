@extends('layouts.admin')

@section('title', 'HUMERHAT — Admin Login')

@push('styles')
<style>
  .hh-login-wrap {
    padding-block: clamp(3.5rem, 8vw, 6rem);
    display: flex;
    justify-content: center;
  }

  .hh-login-card {
    width: 100%;
    max-width: 430px;
    background-color: var(--bg-surface);
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-sm);
    padding: 2rem;
  }

  .hh-login-title {
    font-size: 2rem;
    margin-top: 0.35rem;
    margin-bottom: 0.45rem;
  }

  .hh-login-copy {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin-bottom: 1.5rem;
  }

  .hh-field-group {
    margin-bottom: 1rem;
  }

  .hh-label {
    display: block;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--text-secondary);
    margin-bottom: 0.35rem;
  }

  .hh-input {
    width: 100%;
    padding: 0.65rem 0.85rem;
    font-size: 0.88rem;
    background-color: var(--bg-page);
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-sm);
    font-family: inherit;
    color: var(--text-primary);
  }

  .hh-error-box {
    background-color: var(--bg-surface-alt);
    border: 1px solid var(--accent-terracotta);
    color: var(--accent-terracotta);
    border-radius: var(--radius-sm);
    padding: 0.75rem 0.9rem;
    font-size: 0.82rem;
    margin-bottom: 1rem;
  }

  .hh-login-hint {
    margin-top: 1.25rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border-subtle);
    font-size: 0.78rem;
    color: var(--text-muted);
  }
</style>
@endpush

@section('content')
  <div class="hh-login-wrap">
    <div class="hh-container" style="display: flex; justify-content: center;">
      <div class="hh-login-card">
        <span class="hh-eyebrow">Backoffice Authentication</span>
        <h1 class="hh-heading-serif hh-login-title">Admin Sign In</h1>
        <p class="hh-login-copy">
          Masuk ke panel admin HUMERHAT untuk mengelola pesanan, katalog topi, dan stok.
        </p>

        @if($errors->any())
          <div class="hh-error-box">
            {{ $errors->first() }}
          </div>
        @endif

        <form method="post" action="{{ route('admin.login.submit') }}">
          @csrf
          <div class="hh-field-group">
            <label for="email" class="hh-label">Email Admin</label>
            <input id="email" type="email" name="email" class="hh-input"
                   value="{{ old('email', 'admin@humerhat.com') }}" required autofocus />
          </div>

          <div class="hh-field-group">
            <label for="password" class="hh-label">Password</label>
            <input id="password" type="password" name="password" class="hh-input"
                   placeholder="Masukkan password admin" required />
          </div>

          <button type="submit" class="hh-btn hh-btn-primary" style="width: 100%; margin-top: 0.35rem;">
            Log In to Dashboard
          </button>
        </form>

        <div class="hh-login-hint">
          Akun demo: <strong>admin@humerhat.com</strong> / <strong>humerhat123</strong>
        </div>
      </div>
    </div>
  </div>
@endsection