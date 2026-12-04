<x-layouts.app title="Profil">
    <div class="mx-auto max-w-xl px-4 py-10 sm:px-6">
        <h1 class="text-3xl font-extrabold text-pine-900">Profil saya</h1>

        <form method="POST" action="{{ route('profile.update') }}" class="panel mt-6 space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="label" for="name">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="input @error('name') input-error @enderror">
                @error('name') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="input @error('email') input-error @enderror">
                @error('email') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="phone">Nomor telepon</label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required class="input @error('phone') input-error @enderror">
                @error('phone') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="address">Alamat</label>
                <textarea id="address" name="address" rows="3" class="input @error('address') input-error @enderror">{{ old('address', $user->address) }}</textarea>
                @error('address') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <fieldset class="tear-line space-y-5 pt-5">
                <legend class="sr-only">Ganti kata sandi</legend>
                <p class="text-sm font-semibold text-pine-900">Ganti kata sandi <span class="font-normal text-pine-600">(kosongkan bila tidak diubah)</span></p>
                <div>
                    <label class="label" for="password">Kata sandi baru</label>
                    <input id="password" type="password" name="password" autocomplete="new-password" class="input @error('password') input-error @enderror">
                    @error('password') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="password_confirmation">Ulangi kata sandi baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="input">
                </div>
            </fieldset>

            <button class="btn btn-dark">Simpan profil</button>
        </form>
    </div>
</x-layouts.app>
