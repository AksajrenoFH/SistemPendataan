<footer class="bg-indigo-100 border-t border-gray-200 w-full mt-12 shadowCard rounded-t-xl">
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 
                flex flex-col items-center gap-4 
                md:flex-row md:justify-between md:gap-0 text-gray-800 font-inter">

        <p class="text-sm text-center md:text-left">
            &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
        </p>

        <p class="text-sm text-center md:text-right">
            Created By 
            <a class="font-inter font-bold hover:underline" 
               target="_blank" 
               href="https://github.com/AksajrenoFH">
               Aksajreno Fathukhotir Hayu
            </a>
        </p>

    </div>
</footer>
