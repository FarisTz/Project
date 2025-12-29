<section>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <header>
            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Profile Information') }}
            </h2>



            <p class="mt-1 text-sm text-gray-600">
                {{ __("Update your account's profile information and email address.") }}
            </p>

        </header>
        <img style="float: right; width: 95px; height: 95px; object-fit: cover; border-radius: 50%;"
         src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}"
         class="rounded-full h-20 w-20 object-cover">
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}" >
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="row">
            <div class="col-md-6">
                <x-input-label   for="name" :value="__('Name')" /> <br>
                <x-text-input id="name" name="name" type="text" class="form-control" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>
            <div class="col-md-6">
                <x-input-label  for="phone" :value="__('Phone')" /> <br>
                <x-text-input id="phone" name="phone" type="text" class="form-control" :value="old('phone', $user->phone)" required autofocus autocomplete="phone" />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>
        </div>
        <div class="row">

                <div  class="col-md-6">
                    <x-input-label   for="address" :value="__('Address')" /> <br>
                    <x-text-input id="address" name="address" type="text" class="form-control" :value="old('address', $user->address)" required autofocus autocomplete="address" />
                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
                </div>
                <div  class="col-md-6">
                    <x-input-label  for="photo" :value="__('Photo')" /> <br>
                    <x-text-input id="photo" name="photo" type="file" class="form-control"   autofocus autocomplete="photo" />
                    <x-input-error class="mt-2" :messages="$errors->get('photo')" />
                </div>

        </div>
        <div>
            <x-input-label  for="email" :value="__('Email')" /> <br>
            <x-text-input  id="email" name="email" type="email" class="form-control" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                <br>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class=" items-center gap-4">
            <x-primary-button style="width: 100%" class="block mb-2 mt-2">{{ __('Save') }}</x-primary-button>


        </div>
    </form>
    <br>
</section>
