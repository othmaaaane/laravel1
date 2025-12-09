<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-sm">

        <h1 class="text-2xl font-semibold mb-6 text-center">Register</h1>

        <form action="{{route('store_member')}}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium mb-1" for="name">Name</label>
                <input 
                    type="text" 
                    name="nom" 
                    id="name"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                >
            </div>
            <div>
                <label class="block font-medium mb-1" for="LastName">Last Name</label>
                <input 
                    type="text" 
                    name="prenom" 
                    id="LastName"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                >
            </div>
            <div>
                <label class="block font-medium mb-1" for="email">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    id="email"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                >
            </div>


            <div>
                <label class="block font-medium mb-1" for="password">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                >
            </div>

            <button 
                type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition"
            >
                Login
            </button>
        </form>

        <p class="mt-4 text-center text-sm">
            you already have an account?
            <a href="/" class="text-blue-600 hover:underline">Login</a>
        </p>
    </div>

</body>
</html>
