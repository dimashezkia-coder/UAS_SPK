<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DSS Supplier Selection</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(0deg, #F8F9FA, #F8F9FA), #FFFFFF;
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body class="antialiased">

    <div class="w-full max-w-md bg-white border border-slate-200/80 rounded-2xl shadow-xl shadow-slate-100 p-8 m-4">
        <!-- Logo and Heading -->
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-xl bg-blue-600 flex items-center justify-center text-white text-xl font-bold shadow-md shadow-blue-200 mx-auto mb-4">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 leading-tight">STIKOM Bali</h2>
            <p class="text-sm text-slate-400 mt-1.5 font-medium tracking-wide uppercase">DSS Supplier Selection</p>
        </div>

        @if($errors->any())
            <div class="mb-5 p-4 bg-red-50 border border-red-100 rounded-xl text-red-800 text-sm flex items-start">
                <i class="fa-solid fa-circle-exclamation mr-2.5 mt-0.5 text-red-500 text-base"></i>
                <div>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address</label>
                <div class="relative">
                    <i class="fa-regular fa-envelope absolute left-3.5 top-3.5 text-slate-400 text-base"></i>
                    <input id="email" type="email" name="email" value="{{ old('email', 'admin@stikom.edu') }}" required autofocus placeholder="name@stikom.edu" 
                           class="w-full bg-slate-50/50 border border-slate-200 rounded-xl pl-10 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                </div>
            </div>

            <!-- Password -->
            <div>
                <div class="flex justify-between items-center mb-1.5">
                    <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                    <a href="#" class="text-xs font-semibold text-blue-600 hover:text-blue-700 transition">Forgot password?</a>
                </div>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3.5 top-3.5 text-slate-400 text-base"></i>
                    <input id="password" type="password" name="password" value="password" required placeholder="••••••••" 
                           class="w-full bg-slate-50/50 border border-slate-200 rounded-xl pl-10 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                </div>
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="w-4.5 h-4.5 text-blue-600 border-slate-300 rounded focus:ring-blue-500/20 transition">
                <label for="remember_me" class="ml-2 text-sm text-slate-500 font-medium select-none">Remember this device</label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-blue-200/50 hover:shadow-blue-300/50 active:scale-[0.98] transition">
                Sign In
            </button>
        </form>

        <div class="text-center mt-6 text-xs text-slate-400">
            &copy; {{ date('Y') }} STIKOM Bali. All rights reserved.
        </div>
    </div>

</body>
</html>
