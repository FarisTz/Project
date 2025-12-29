<x-guest-layout>

    <center style="font-size: 35px" class=" m-4  ">
        <h2>Register</h2>
    </center>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" placeholder="Enter your Fullname" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-2">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" placeholder="Enter your email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- <!-- Phone -->
        <div class="mt-2">
            <x-input-label for="phone" :value="__('Phone')" />

            <x-text-input id="phone" class="block mt-1 w-full"
                            type="text"
                            name="phone"
                            placeholder="Enter your phone number"
                            required autocomplete="phone" />

            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- Address -->
        <div class="mt-2">
            <x-input-label for="password" :value="__('Address')" />

            <x-text-input id="address" class="block mt-1 w-full"
                            type="text"
                            name="address"
                            placeholder="Enter your address"
                            required autocomplete="address" />

            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        <!-- Photo -->
        <div class=" mt-2">
            <x-input-label for="photo" :value="__('Profile Picture')" />

            <x-text-input id="photo" class="control block mt-2 w-full"
                            type="file"
                            name="photo"

                             />

            <x-input-error :messages="$errors->get('photo')" class="mt-2" />
        </div> --}}

        <!-- Password -->
        <div class="mt-2">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>



        <!-- Confirm Password -->
        <div class="mt-2">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            placeholder="Confirm your password"

                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="items-center  mt-3">

            <x-primary-button class="block mb-2 mt-1 w-full">
                {{ __('Register') }}
            </x-primary-button>

            <div class=" border-t mb-3  mt-3" ></div>
            <div class=" text-center " >
                <span>Already have an account?</span>
                <a class="text-indigo-600 hover:text-indigo-900" href="{{ route('login') }}">
                    {{ __('Login') }}
                </a>
            </div>


        </div>
    </form>
</x-guest-layout>
