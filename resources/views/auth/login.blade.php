<x-guest-layout>
    <h1 class="text-3xl font-bold mb-6">Welcome Back</h1>


    <form method="POST" action="{{ route('login') }}">
        @csrf


        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>


        <div class="mt-4 relative">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full pr-12" type="password" name="password" required
                autocomplete="current-password" />

            <i id="togglePassword"
                class="ri-eye-off-line absolute bottom-2 right-5 text-lg text-gray-600 cursor-pointer"></i>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>



        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="flex items-center gap-2 text-sm text-gray-600">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" name="remember">
                Remember me
            </label>


            @if (Route::has('password.request'))
                <a class="text-sm text-indigo-600 hover:underline" href="{{ route('password.request') }}">Forgot your
                    password?</a>
            @endif
        </div>


        <button class="w-full mt-6 bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
            Log in
        </button>
    </form>

    <script>
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePassword');

        toggleIcon.addEventListener('click', () => {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('ri-eye-off-line');
                toggleIcon.classList.add('ri-eye-line');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('ri-eye-line');
                toggleIcon.classList.add('ri-eye-off-line');
            }
        });
    </script>
</x-guest-layout>