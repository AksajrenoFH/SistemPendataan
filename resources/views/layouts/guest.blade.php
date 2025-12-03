<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Icon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-indigo-400 to-blue-500">

    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="bg-white shadow-xl rounded-xl overflow-hidden w-full max-w-5xl grid grid-cols-1 md:grid-cols-2">

            <!-- Left (Form) -->
            <div class="p-10">
                <div class="flex items-center gap-2 mb-6">
                    <x-application-logo class="w-10 h-10 text-indigo-600" />
                    <span class="text-xl font-semibold text-[#8107ed]">SMK Kesatuan Mandiri</span>
                </div>

                {{ $slot }}
            </div>

            <!-- Right (Illustration) -->
            <div class="hidden md:flex items-center justify-center bg-indigo-50 p-10">
                <div class="text-center flex flex-col items-center gap-2">
                    <img src="img/sma.png" class="w-20 h-20" alt="SMK Kesatuan Mandiri">
                    <h3 class="font-semibold text-2xl mb-3">SMK Kesatuan Mandiri</h3>

                    @php
                        $quotes = [
                            [
                                'text' => "“Education is the most powerful weapon which you can use to change the world.”",
                                'author' => "Nelson Mandela"
                            ],
                            [
                                'text' => "“The mind is not a vessel to be filled, but a fire to be kindled.”",
                                'author' => "Plutarch",
                            ],
                            [
                                'text' => "“Tell me and I forget. Teach me and I remember. Involve me and I learn.”",
                                'author' => "Benjamin Franklin",
                            ],
                            [
                                'text' => "“Live as if you were to die tomorrow. Learn as if you were to live forever.”",
                                'author' => "Mahatma Gandhi",
                            ],
                            [
                                'text' => "“Learning never exhausts the mind.”",
                                'author' => "Leonardo da Vinci",
                            ],
                            [
                                'text' => "“Education is not preparation for life; education is life itself.”",
                                'author' => "John Dewey",
                            ],
                            [
                                'text' => "“An investment in knowledge pays the best interest.”",
                                'author' => "Benjamin Franklin",
                            ],
                            [
                                'text' => "“The beautiful thing about learning is that no one can take it away from you.”",
                                'author' => "B.B. King",
                            ],
                            [
                                'text' => "“Education is the kindling of a flame, not the filling of a vessel.”",
                                'author' => "Socrates",
                            ],
                            [
                                'text' => "“I have no special talent. I am only passionately curious.”",
                                'author' => "Albert Einstein",
                            ],
                            [
                                'text' => "“Your work is going to fill a large part of your life, and the only way to be truly satisfied is to do what you believe is great work. And the only way to do great work is to love what you do.”",
                                'author' => "Steve Jobs",
                            ],
                            [
                                'text' => "“The function of education is to teach one to think intensively and to think critically. Intelligence plus character – that is the goal of true education.”",
                                'author' => "Martin Luther King Jr.",
                            ],
                            [
                                'text' => "“Education is learning what you didn’t even know you didn’t know.”",
                                'author' => "J. Boorstin",
                            ],
                            [
                                'text' => "“Wisdom is not a product of schooling but of the lifelong attempt to acquire it.”",
                                'author' => "Albert Einstein",
                            ],
                            [
                                'text' => "“It is the mark of an educated mind to be able to entertain a thought without accepting it.”",
                                'author' => "Aristotle",
                            ],
                            [
                                'text' => "“You don’t learn to walk by following rules. You learn by doing, and by falling over.”",
                                'author' => "Richard Branson",
                            ],
                            [
                                'text' => "“Develop a passion for learning. If you do, you will never cease to grow.”",
                                'author' => "Anthony J. D'Angelo",
                            ],
                            [
                                'text' => "“Education is the movement from darkness to light.”",
                                'author' => "Allan Bloom",
                            ],
                            [
                                'text' => "“Formal education will make you a living; self-education will make you a fortune.”",
                                'author' => "Jim Rohn",
                            ],
                            [
                                'text' => "“The more I read, the more I acquire, the more certain I am that I know nothing.”",
                                'author' => "Voltaire",
                            ],
                            [
                                'text' => "“Education’s purpose is to replace an empty mind with an open one.”",
                                'author' => "Malcolm Forbes",
                            ],
                            [
                                'text' => "“Do not train a child to learn by force or harshness; but direct them to it by what amuses their mind.”",
                                'author' => "Plato",
                            ],
                            [
                                'text' => "“A person who won’t read has no advantage over one who can’t read.”",
                                'author' => "Mark Twain",
                            ],
                            [
                                'text' => "“Live, learn, and let your curiosity be your compass.”",
                                'author' => "Carl Sagan",
                            ],
                            [
                                'text' => "“The best teachers are those who show you where to look but don’t tell you what to see.”",
                                'author' => "Alexandra K. Trenfor",
                            ],
                        ];

                        $random = $quotes[array_rand($quotes)];
                    @endphp

                    <div>
                        <p class="text-gray-600 text-md italic">
                            {{ $random['text'] }}
                        </p>
                        <p class="text-gray-800 text-md font-bold">
                            ー {{ $random['author'] }}
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>

</html>
