<x-guest-layout>
    <h2 class="mb-5 text-center text-lg font-semibold text-gray-800">Masuk ke Akun</h2>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Kata Sandi')" />

            <x-text-input id="password" class="mt-1 block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="mt-4 block">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>
        </div>

        <div class="mt-5 flex items-center justify-between">
            @if (Route::has('password.request'))
                <a class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif

            <x-primary-button class="ms-3">
                Masuk
            </x-primary-button>
        </div>

        <p class="mt-5 text-center text-sm text-gray-500">
            Belum punya akun?
            <a class="font-medium text-blue-600 hover:text-blue-700" href="{{ route('register') }}">Daftar</a>
        </p>
    </form>

    <div class="mt-6 border-t border-gray-200 pt-5">
        <div class="flex items-center justify-between">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Daftar Akun Demo</h3>
            <span class="text-xs text-gray-400">Password: <code class="rounded bg-gray-100 px-1.5 py-0.5 font-mono text-gray-700">password</code></span>
        </div>

        <div class="mt-3 space-y-2">
            @php
                $demoAccounts = [
                    ['role' => 'Laboran', 'badge' => 'bg-blue-50 text-blue-700 ring-blue-200', 'name' => 'Laboran SIMLAB', 'email' => 'laboran@simlab.test'],
                    ['role' => 'Siswa', 'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'name' => 'Siswa Pertama', 'email' => 'siswa1@simlab.test'],
                    ['role' => 'Siswa', 'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'name' => 'Siswa Kedua', 'email' => 'siswa2@simlab.test'],
                ];
            @endphp

            @foreach ($demoAccounts as $account)
                <div class="flex items-center justify-between gap-2 rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-xs">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $account['badge'] }}">
                                {{ $account['role'] }}
                            </span>
                            <span class="truncate font-medium text-gray-800">{{ $account['name'] }}</span>
                        </div>
                        <p class="mt-0.5 truncate font-mono text-[11px] text-gray-600">{{ $account['email'] }}</p>
                    </div>

                    <button type="button"
                        onclick="document.getElementById('email').value='{{ $account['email'] }}'; document.getElementById('password').value='password';"
                        class="shrink-0 rounded-md border border-gray-300 bg-white px-2.5 py-1 font-medium text-gray-700 hover:bg-gray-100">
                        Gunakan
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</x-guest-layout>
