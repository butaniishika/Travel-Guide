<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Fade-in animation for the card */
        .fade-in { animation: fadeIn 1s ease-in-out forwards; opacity: 0; }
        @keyframes fadeIn { to { opacity: 1; } }

        /* Subtle glow for the card edges */
        .glow-card {
            box-shadow: 0 8px 30px rgba(0,0,0,0.5), 0 0 20px rgba(59,130,246,0.25);
            transition: box-shadow 0.3s ease-in-out;
        }
        .glow-card:hover {
            box-shadow: 0 12px 40px rgba(0,0,0,0.6), 0 0 30px rgba(59,130,246,0.35);
        }

        /* Input focus glow */
        input:focus { box-shadow: 0 0 8px rgba(59,130,246,0.6); }

        /* Button glow on hover */
        .glow-button:hover { box-shadow: 0 0 12px rgba(59,130,246,0.7), 0 4px 15px rgba(0,0,0,0.25); }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen font-sans bg-gray-900">

    <div class="w-full max-w-md bg-gray-900 rounded-2xl p-10 fade-in glow-card relative">
        <h1 class="text-4xl font-bold text-white text-center mb-8">Admin Panel</h1>

        @if ($errors->any())
            <div class="bg-red-600 text-white text-sm p-4 rounded-lg mb-6">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <!-- Email Field -->
            <div class="relative z-0 w-full mb-6 group">
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                    class="block py-3 px-0 w-full text-white bg-transparent border-b-2 border-gray-500 appearance-none focus:outline-none focus:ring-0 focus:border-blue-500 peer"
                    placeholder=" " />
                <label for="email"
                    class="absolute text-gray-400 text-sm duration-300 transform -translate-y-6 scale-75 top-3 z-10 origin-[0] 
                           peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 
                           peer-focus:left-0 peer-focus:-translate-y-6 peer-focus:scale-75 peer-focus:text-blue-400">
                    Email
                </label>
            </div>

            <!-- Password Field with Eye Icon -->
            <div class="relative z-0 w-full mb-6 group">
                <input type="password" name="password" id="password" required
                    class="block py-3 px-10 w-full text-white bg-transparent border-b-2 border-gray-500 appearance-none focus:outline-none focus:ring-0 focus:border-blue-500 peer"
                    placeholder=" " />
                <label for="password"
                    class="absolute text-gray-400 text-sm duration-300 transform -translate-y-6 scale-75 top-3 z-10 origin-[0] 
                           peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 
                           peer-focus:left-0 peer-focus:-translate-y-6 peer-focus:scale-75 peer-focus:text-blue-400">
                    Password
                </label>
                <!-- Eye Icon -->
                <span id="togglePassword" class="material-icons absolute right-0 top-3.5 text-gray-400 cursor-pointer">visibility</span>
            </div>

            <button type="submit"
                class="w-full flex items-center justify-center bg-blue-600 hover:bg-blue-500 text-white font-semibold py-3 px-4 rounded-lg glow-button transition-all duration-300 transform hover:-translate-y-1">
                <span class="material-icons mr-2">login</span> Login
            </button>
        </form>

        <p class="text-gray-400 text-sm mt-6 text-center">Only authorized admin users can access this panel.</p>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', () => {
            const type = password.type === 'password' ? 'text' : 'password';
            password.type = type;
            togglePassword.textContent = type === 'password' ? 'visibility' : 'visibility_off';
        });
    </script>

</body>
</html>
