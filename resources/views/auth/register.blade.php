<x-layouts.app title="Daftar">
    <div class="mx-auto max-w-md px-4 py-14 sm:px-0">
        <div class="gear-tag">
            <div class="p-6 pr-14 sm:p-8 sm:pr-16">
                <h1 class="text-2xl font-extrabold text-pine-900">Buat akun pelanggan</h1>
                <p class="mt-1 text-sm text-pine-700">Dibutuhkan untuk memesan dan memantau status sewa.</p>
            </div>
            <div class="tear-line"></div>
            <form method="POST" action="{{ route('register') }}" class="space-y-5 p-6 sm:p-8">
                @csrf
                <div>
                    <label class="label" for="name">Nama lengkap</label>
                    <input id="name" name="name" value="{{ old('name') }}" required autocomplete="name" class="input @error('name') input-error @enderror">
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="input @error('email') input-error @enderror">
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="phone">Nomor telepon</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="0812xxxxxxx" class="input @error('phone') input-error @enderror">
                    @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="password">Kata sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="input @error('password') input-error @enderror">
                    <p class="hint">Minimal 8 karakter.</p>
                    @error('password') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="password_confirmation">Ulangi kata sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input">
                </div>
                <button class="btn btn-primary w-full">Daftar</button>
                <p class="text-center text-sm text-pine-700">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-signal-600 underline">Masuk</a></p>
            </form>
        </div>
    </div>
</x-layouts.app>
