<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" href="images/favicon.ico" />
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
            integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
            crossorigin="anonymous"
            referrerpolicy="no-referrer"
        />
       
        <script src="//unpkg.com/alpinejs" defer></script>
        <script src="https://cdn.tailwindcss.com"></script>
         <script src="
        https://cdn.jsdelivr.net/npm/@shrutibalasa/tailwind-grid-auto-fit@1.1.0/index.min.js
        "></script>
        
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            laravel: "#ef3b2d",
                        },
                    },
                },
                 plugins: {
                 require: '@shrutibalasa/tailwind-grid-auto-fit',
                    },
            };
        </script>
        <title>Donate || Hope Children's Foundation</title>
    </head>
    <body class="mb-48">
        <nav class="fixed top-0 z-10 w-full bg-[#fff] flex justify-between items-center h-[110px] opacity-90">
            <div class="flex">
            <a href="/"
                ><img class="w-24" src="{{asset('images/Hope.jpg')}}" alt="" class="logo"
            /></a>
            {{-- <h2>Hope Children's Foundation</h2> --}}
        </div>
            <ul class="flex space-x-6 mr-6 text-lg">
                @auth
                <li>
                 <span class="font-bold uppercase">Welcome {{auth() -> user() -> name}}</span>
                </li>
                {{-- <li>
                    <a href="/listings/manage" class="hover:text-laravel"
                        ><i class="fa-solid fa-gear"></i>
                        Manage List</a
                    >
                </li> --}}
                <li>
                    <a href="/register" class="hover:text-laravel"
                        ><i class="fa-solid fa-user-plus"></i> Add User</a
                    >
                </li>
                
                <li>
                    <form class="inline" method="POST" action="/logout">
                    @csrf
                    <button type="submit">
                        <i class="fa-solid fa-door-closed"></i>Logout
                    </button>
                </form>
                </li>
               
                @else
              
                <li>
                    <a href="/login" class="hover:text-laravel"
                        ><i class="fa-solid fa-arrow-right-to-bracket"></i>
                        Login</a
                    >
                </li>
                @endauth
            </ul>
        </nav>

<main class="mt-[110px]">
    {{$slot}}
</main>
<footer
class="fixed bottom-0 left-0 w-full flex items-center justify-start font-bold bg-laravel text-white h-[60px] opacity-90 md:justify-center"
>
<p class="ml-2">Copyright &copy; 2023, All Rights reserved</p>
@auth
<a
    href="/listings/create"
    class="absolute right-10 bg-black text-white py-2 px-5 rounded-md"
    >Add Child</a
>
@endauth
</footer>
<x-flash-message/>
</body>
</html>