<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- NAME -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                :value="old('name', $user->name)" required autofocus />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- EMAIL -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                :value="old('email', $user->email)" required />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <!-- FIRST NAME -->
        <div>
            <x-input-label for="first_name" value="First Name" />
            <x-text-input id="first_name" name="first_name" type="text"
                class="mt-1 block w-full"
                :value="old('first_name', $user->first_name)" />
            <x-input-error class="mt-2" :messages="$errors->get('first_name')" />
        </div>

        <!-- LAST NAME -->
        <div>
            <x-input-label for="last_name" value="Last Name" />
            <x-text-input id="last_name" name="last_name" type="text"
                class="mt-1 block w-full"
                :value="old('last_name', $user->last_name)" />
            <x-input-error class="mt-2" :messages="$errors->get('last_name')" />
        </div>

        <!-- BIRTH DATE -->
        <div>
            <x-input-label for="birth_date" value="Tanggal Lahir" />
            <x-text-input id="birth_date" name="birth_date" type="date"
                class="mt-1 block w-full"
                :value="old('birth_date', $user->birth_date)" />
            <x-input-error class="mt-2" :messages="$errors->get('birth_date')" />
        </div>

        <!-- GENDER -->
        <div>
            <x-input-label for="gender" value="Gender" />
            <select id="gender" name="gender" class="mt-1 block w-full border rounded">
                <option value="" disabled selected>Pilih</option>
                <option value="L" {{ $user->gender == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ $user->gender == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('gender')" />
        </div>

        <!-- BUTTON -->
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 dark:text-green-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>