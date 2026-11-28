@csrf

<div>
    <x-input-label for="name" value="Nama" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
        :value="old('name', $customer->name ?? '')" required autofocus />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="phone" value="Nomor Telepon (opsional)" />
    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full"
        :value="old('phone', $customer->phone ?? '')" />
    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="address" value="Alamat (opsional)" />
    <x-text-input id="address" name="address" type="text" class="mt-1 block w-full"
        :value="old('address', $customer->address ?? '')" />
    <x-input-error :messages="$errors->get('address')" class="mt-2" />
</div>