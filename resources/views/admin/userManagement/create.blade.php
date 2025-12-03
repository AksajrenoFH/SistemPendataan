<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-xl sm:text-2xl text-gray-800 leading-tight flex items-center gap-2">
                <i class="font-normal ri-id-card-line text-3xl sm:text-4xl"></i>
                {{ __('User / Create') }}
            </h2>
            <a href="{{ route('user.index') }}"
                class="bg-gray-200 h-10 flex items-center px-6 sm:px-10 rounded-full hover:bg-gray-400 transition duration-150 ease-in-out text-sm sm:text-base flex gap-2">
                <i class="ri-arrow-left-line"></i>
                <span>Kembali</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-14 sm:mx-18 py-4 rounded-2xl sm:px-6 lg:px-8 bg-white border border-gray-100 shadowCard">
            <div class="p-4 sm:p-6">
                <h3 class="font-inter text-2xl sm:text-3xl font-extrabold text-gray-800 border-b pb-4 mb-6">
                    Tambah User
                </h3>

                <form method="POST" action="{{ route('user.store') }}">
                    @csrf

                    <div class="flex flex-col sm:flex-row justify-between gap-4 sm:gap-10">
                        <div class="mb-6 w-full sm:w-1/2">
                            <label for="name" class="block text-sm sm:text-md font-semibold text-gray-700 mb-2">
                                Nama Admin
                            </label>
                            <input type="text" name="name"
                                class="w-full bg-gray-300 border-none p-3 sm:p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-sm sm:text-lg placeholder-gray-400"
                                placeholder="Contoh: Admin Satu" required>
                            @error('name')
                                <p class="text-red-500 text-xs sm:text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6 w-full sm:w-1/2">
                            <label for="email" class="block text-sm sm:text-md font-semibold text-gray-700 mb-2">
                                Email
                            </label>
                            <input type="email" name="email"
                                class="w-full bg-gray-300 border-none p-3 sm:p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-sm sm:text-lg placeholder-gray-400"
                                placeholder="Masukkan email" required>
                            @error('email')
                                <p class="text-red-500 text-xs sm:text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Bagian ini sudah sesuai dengan layout 'Edit' --}}
                    <div class="flex flex-col sm:flex-row justify-between gap-4 sm:gap-10">
                        <div class="mb-6 w-full sm:w-1/2">
                            <div class="relative">
                                <label for="password" class="block text-sm sm:text-md font-semibold text-gray-700 mb-2">
                                    Password
                                </label>

                                <input type="password" id="password" name="password"
                                    class="w-full bg-gray-300 border-none p-3 sm:p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-sm sm:text-lg placeholder-gray-400 pr-12"
                                    placeholder="Masukkan password" required>

                                <i id="togglePassword"
                                    class="ri-eye-off-line absolute right-4 bottom-[13px] text-xl sm:text-2xl text-gray-600 cursor-pointer mt-2 sm:mt-0"></i>
                            </div>
                            @error('password')
                                <p class="text-red-500 text-xs sm:text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6 w-full sm:w-1/2">
                            <div class="relative">
                                <label for="password_confirmation"
                                    class="block text-sm sm:text-md font-semibold text-gray-700 mb-2">
                                    Confirm Password
                                </label>

                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="w-full bg-gray-300 border-none p-3 sm:p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 transition duration-150 text-gray-700 text-sm sm:text-lg placeholder-gray-400 pr-12"
                                    placeholder="Konfirmasi password" required>

                                <i id="togglePasswordConfirm"
                                    class="ri-eye-off-line absolute right-4 bottom-[13px] text-xl sm:text-2xl text-gray-600 cursor-pointer mt-2 sm:mt-0"></i>
                            </div>
                            @error('password_confirmation')
                                <p class="text-red-500 text-xs sm:text-sm mt-2">
                                    Kolom konfirmasi password harus sama dengan password
                                </p>
                            @enderror
                        </div>
                    </div>

                    <div class="border-t border-gray-200 mt-4 sm:mt-8 pt-4 sm:pt-6 flex justify-end">
                        <button type="submit"
                            class="bg-blue-500 text-white hover:bg-blue-600 transition duration-150 ease-in-out font-semibold px-6 py-2 rounded-lg shadow-md text-sm sm:text-base">
                            + Tambah Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePassword');
        const confirmPasswordInput = document.getElementById('password_confirmation');
        const toggleIconConfirm = document.getElementById('togglePasswordConfirm');

        // Logic untuk Password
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

        // Logic untuk Confirm Password
        toggleIconConfirm.addEventListener('click', () => {
            if (confirmPasswordInput.type === 'password') {
                confirmPasswordInput.type = 'text';
                toggleIconConfirm.classList.remove('ri-eye-off-line');
                toggleIconConfirm.classList.add('ri-eye-line');
            } else {
                confirmPasswordInput.type = 'password';
                toggleIconConfirm.classList.remove('ri-eye-line');
                toggleIconConfirm.classList.add('ri-eye-off-line');
            }
        })
    </script>
</x-app-layout>