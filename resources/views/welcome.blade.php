<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="tailwindcss.js"></script>
</head>
<body>
    <div class="flex items-center justify-center h-screen gap-20">
        <div class="grid justify-center gap-10">
            <a href="" class="text-9xl font-mono">Bookworm</a>
            <header class="text-2xl not-has-[nav]:hidden">
            @if (Route::has('login'))
                <nav class="flex justify-center gap-10">
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class=""
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class=""
                        >
                            Login
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>
        </div>
        </div>
</body>
</html>