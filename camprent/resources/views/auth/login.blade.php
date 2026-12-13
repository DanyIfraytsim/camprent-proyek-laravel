<x-layouts.app title="Masuk">
    <div class="mx-auto max-w-md px-4 py-14 sm:px-0">
        <div class="gear-tag">
            <div class="p-6 pr-14 sm:p-8 sm:pr-16">
                <h1 class="text-2xl font-extrabold text-pine-900">{{ ($portal ?? null) === 'employee' ? 'Masuk Karyawan' : (($portal ?? null) === 'admin' ? 'Masuk Admin' : 'Masuk ke CampRent') }}</h1>
                <p class="mt-1 text-sm text-pine-700">Masukkan email dan kata sandi akun Anda.</p>
            </div>
            <div class="tear-line"></div>
            <form method="POST" action="{{ route('login') }}" class="space-y-5 p-6 sm:p-8">
                @csrf
                @if(isset($portal))<input type="hidden" name="portal" value="{{ $portal }}">@endif
                <div>
                    <label class="label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           class="input @error('email') input-error @enderror">
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="password">Kata sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" class="input">
                </div>
                <label class="flex items-center gap-2 text-sm text-pine-800">
                    <input type="checkbox" name="remember" class="rounded border-pine-300 text-pine-700 focus:ring-pine-300"> Ingat saya di perangkat ini
                </label>
                <button class="btn btn-primary w-full">Masuk</button>
                <p class="text-center text-sm text-pine-700">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-signal-600 underline">Daftar sebagai pelanggan</a></p>
            <div class="flex justify-center gap-4 text-sm"><a class="underline" href="{{ route('login.employee') }}">Login karyawan</a><a class="underline" href="{{ route('login.admin') }}">Login admin</a></div>
            </form>
        </div>
    </div>
</x-layouts.app>
