@csrf

<div>
    <x-input-label for="name" value="Nama" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
        :value="old('name', $employee->name ?? '')" required autofocus />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="email" value="Email (dipakai untuk login)" />
    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
        :value="old('email', $employee->email ?? '')" required />
    <x-input-error :messages="$errors->get('email')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="password" :value="isset($employee) ? 'Password baru (kosongkan jika tidak diganti)' : 'Password (minimal 8 karakter)'" />
    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full"
        autocomplete="new-password" :required="! isset($employee)" />
    <x-input-error :messages="$errors->get('password')" class="mt-2" />
</div>