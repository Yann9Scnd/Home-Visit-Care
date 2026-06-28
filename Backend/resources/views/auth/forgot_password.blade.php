@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
<main class="flex items-center justify-center min-h-screen bg-surface px-4">
  <div class="w-full max-w-md">
    <div class="bg-white rounded-xl shadow-lg border border-outline-variant p-8">
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-primary-fixed rounded-full flex items-center justify-center mx-auto mb-4">
          <span class="material-symbols-outlined text-primary text-3xl">lock_reset</span>
        </div>
        <h1 class="font-headline-md text-headline-md text-primary mb-2">Lupa Password</h1>
        <p class="text-on-surface-variant">Masukkan email terdaftar Anda untuk menerima link reset password.</p>
      </div>

      @if (session('success'))
        <div class="mb-6 p-4 rounded-lg bg-secondary-container text-on-secondary-container font-label-md">
          {{ session('success') }}
          @if (session('reset_token'))
            <div class="mt-2 p-2 bg-white/20 rounded text-xs break-all">Token: {{ session('reset_token') }}</div>
          @endif
        </div>
      @endif

      <form method="POST" action="{{ route('auth.forgot-password') }}" class="space-y-5">
        @csrf
        <div>
          <label class="block font-label-md text-label-md text-on-surface mb-2" for="email">Alamat Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}"
                 class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary outline-none @error('email') border-error @enderror"
                  placeholder="nama@simonik.id" required>
          @error('email')
            <p class="mt-1 text-sm text-error">{{ $message }}</p>
          @enderror
        </div>
        <button type="submit"
                class="w-full py-3 bg-primary text-on-primary font-label-md rounded-lg hover:opacity-90 transition-all">
          Kirim Link Reset
        </button>
      </form>

      <div class="mt-6 text-center">
        <a href="{{ route('auth.login') }}" class="text-secondary font-label-md no-underline hover:underline">
          <span class="material-symbols-outlined align-middle text-sm">arrow_back</span>
          Kembali ke Login
        </a>
      </div>
    </div>
  </div>
</main>
@endsection
