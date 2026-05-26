<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Role Selection -->
        <div class="mt-4" x-data="{ selectedRole: '{{ old('role', 'buyer') }}' }">
            <x-input-label :value="__('Daftar Sebagai')" class="mb-2" />
            <input type="hidden" name="role" :value="selectedRole">
            
            <div class="grid grid-cols-2 gap-4">
                <!-- Buyer Card -->
                <div @click="selectedRole = 'buyer'" 
                     :class="selectedRole === 'buyer' ? 'border-gold bg-gold/10 ring-1 ring-gold' : 'border-gray-700 bg-gray-800 hover:border-gray-600'"
                     class="border rounded-2xl p-4 cursor-pointer transition-all flex flex-col items-center justify-center text-center group">
                    <div :class="selectedRole === 'buyer' ? 'bg-gold text-white' : 'bg-gray-700 text-gray-400 group-hover:text-white'"
                         class="w-12 h-12 rounded-xl flex items-center justify-center text-xl mb-3 transition-colors">
                        <i class="fas fa-home"></i>
                    </div>
                    <span class="font-semibold text-sm block" :class="selectedRole === 'buyer' ? 'text-gold' : 'text-gray-300'">Pembeli Rumah</span>
                    <span class="text-xs text-gray-500 mt-1 block">Saya ingin mencari properti</span>
                </div>

                <!-- Seller Card -->
                <div @click="selectedRole = 'seller'" 
                     :class="selectedRole === 'seller' ? 'border-gold bg-gold/10 ring-1 ring-gold' : 'border-gray-700 bg-gray-800 hover:border-gray-600'"
                     class="border rounded-2xl p-4 cursor-pointer transition-all flex flex-col items-center justify-center text-center group">
                    <div :class="selectedRole === 'seller' ? 'bg-gold text-white' : 'bg-gray-700 text-gray-400 group-hover:text-white'"
                         class="w-12 h-12 rounded-xl flex items-center justify-center text-xl mb-3 transition-colors">
                        <i class="fas fa-store"></i>
                    </div>
                    <span class="font-semibold text-sm block" :class="selectedRole === 'seller' ? 'text-gold' : 'text-gray-300'">Penjual Rumah</span>
                    <span class="text-xs text-gray-500 mt-1 block">Saya ingin memasarkan properti</span>
                </div>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
