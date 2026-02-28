<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @vite('resources/css/app.css')
    <title>Monage</title>
</head>
<body class="overflow-hidden">
    <img src="/image/blurry-gradient-haikei (2).png" alt="" class="w-screen h-screen absolute">
    <div class="h-screen w-screen flex justify-center items-center bg-gray-100">
        <div class="w-80 md:w-200 md:h-fit h-fit bg-white md:flex md:flex-row backdrop-blur-xl border-2 border-white/20 rounded-2xl shadow-2xl flex flex-col p-6 md:p-0 md:rounded-2xl pt-10 pb-10 px-6">
            <div class="hidden md:flex md:flex-col md:w-1/2 md:items-center pt-24 md:bg-linear-to-br backdrop-blur-3xl from-blue-600/80 to-indigo-900/80 md:rounded-2xl p-4">
                <h1 class="text-[35px] text-white font-extrabold font-sans">WELCOME BACK</h1>
                <img src="/image/logo.png" alt="Monage Logo" class="w-52 h-52">
                <h1 class="text-sm text-gray-200 font-sans text-center">Manage your money efficiently and make better financial decisions every day</h1>
                <a href="/login" class="text-center bg-linear-to-br from-blue-900 to-indigo-500 font-semibold italic ring-2 ring-white transition-transform transform duration-200 hover:scale-110 hover:cursor-pointer active:hover:scale-90 hover:bg-indigo-300 font-sans text-white rounded-md p-2 w-40 mt-6">Login</a>
            </div>
            <div class="md:flex md:flex-col md:justify-center md:p-7 md:w-1/2">
                <div class="flex flex-col justify-center items-center text-center">
                <img src="/image/logo.png" alt="Monage Logo" class="size-24 md:hidden">
                    <h1 class="text-sm font-bold text-center">Welcome To Monage</h1>
                    <h1 class="text-gray-400 pb-10">Please sign up using the form below</h1>
                </div>
                <form action="/" method="POST">
                    @csrf
                    <h1 class="italic font-semibold md:text-left">Username</h1>
                    <input type="text" autocomplete="off" placeholder="Enter your username" name="username" id="username" class="border border-gray-300 rounded-md p-2 w-full">
                    <h1 class="italic font-semibold pt-4">Password</h1>
                    <input type="password" autocomplete="off" placeholder="Enter your password" name="password" id="password" class="border border-gray-300 rounded-md p-2 w-full">
                    <button class="bg-blue-500 font-semibold italic transition-transform transform duration-200 hover:scale-110 hover:cursor-pointer active:hover:scale-90 hover:bg-blue-600 font-sans text-white rounded-md p-2 w-full mt-6">Register</button>
                    @if ($errors->first())
                        <div class="text-red-500 text-sm text-center">{{ $errors->first() }}</div>
                    @elseif (session('success'))
                        <div class="text-green-500 text-sm text-center">{{ session('success') }}</div>
                    @endif
                </form>
                <h1 class="pt-4 text-center md:hidden">Already have account? <a href="/login" class="text-blue-500">Login</a></h1>
                <h1 class="text-center text-gray-400 mt-8">⎯⎯⎯⎯⎯⎯⎯ Sign up With ⎯⎯⎯⎯⎯⎯⎯</h1>
                <a href="/auth/google/redirect" class="flex items-center justify-center bg-white border border-gray-300 rounded-lg px-4 py-2 mt-4 hover:bg-gray-100 shadow">
                    <img src="https://cdn-icons-png.flaticon.com/512/281/281764.png" class="w-6 h-6 mr-2" alt="Google Logo">
                    <span class="font-medium text-gray-700">Sign up with Google</span>
                </a>
                <a href="/auth/facebook/redirect" class="flex items-center justify-center bg-blue-600 mt-3 text-white border border-blue-700 z-0 rounded-lg px-4 py-2 hover:bg-blue-700 shadow">
                    <img src="https://cdn-icons-png.flaticon.com/512/124/124010.png" class="w-6 h-6 mr-2" alt="Facebook Logo">
                    <span class="font-medium">Sign up with Facebook</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>