@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
<main class="flex items-center justify-center min-h-screen bg-surface px-4">
  <div class="w-full max-w-md">
    <div class="bg-white rounded-xl shadow-lg border border-outline-variant p-8">
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-primary-fixed rounded-full flex items-center justify-center mx-auto mb-4">
          <span class="material-symbols-outlined text-primary text-3xl">password</span>
        </div>
        <h1 class="font-headline-md text-headline-md text-primary mb-2">Reset Password</h1>
        <p class="text-on-surface-variant">Buat password baru untuk akun Anda.</p>
      </div>

      @if (session('success'))
        <div class="mb-6 p-4 rounded-lg bg-secondary-container text-on-secondary-container font-label-md">
          {{ session('success') }}
        </div>
        <div class="text-center mt-4">
          <a href="{{ route('auth.login') }}" class="bg-primary text-white px-6 py-2 rounded-lg font-label-md no-underline hover:opacity-90 transition-all inline-block">Login Sekarang</a>
        </div>
      @else
      <form method="POST" action="{{ route('auth.reset-password') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
          <label class="block font-label-md text-label-md text-on-surface mb-2" for="password">Password Baru</label>
          <input type="password" id="password" name="password"
                 class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary outline-none"
                 placeholder="Min. 8 karakter" minlength="8" required>
        </div>
        <div>
          <label class="block font-label-md text-label-md text-on-surface mb-2" for="password_confirmation">Konfirmasi Password</label>
          <input type="password" id="password_confirmation" name="password_confirmation"
                 class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary outline-none"
                 placeholder="Ulangi password" minlength="8" required>
        </div>
        <button type="submit"
                class="w-full py-3 bg-primary text-on-primary font-label-md rounded-lg hover:opacity-90 transition-all">
          Reset Password
        </button>
      </form>

      <div class="mt-6 text-center">
        <a href="{{ route('auth.login') }}" class="text-secondary font-label-md no-underline hover:underline">
          <span class="material-symbols-outlined align-middle text-sm">arrow_back</span>
          Kembali ke Login
        </a>
      </div>
      @endif
    </div>
  </div>
</main>
@endsection
