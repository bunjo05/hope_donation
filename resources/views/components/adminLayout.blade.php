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
        <title>Admin || Hope Children's Foundation</title>
    </head>
    <body>
        <div class="fixed top-0 z-10 w-full bg-[#00003b] text-[#fff] px-[20px] flex justify-between items-center h-[70px] opacity-90">
            <div>
                <h2>Admin Dashboard</h2>
            </div>

            <div class="hover:bg-[#00008b] px-[10px] hover:font-bold py-[5px] rounded-md">
                <form class="inline" method="POST" action="/logout">
                @csrf
                <button type="submit">
                   Logout
                </button>
            </form>
            </div>
        </div>
        <div class="flex mt-[75px] px-[5px]">
            <ul class="fixed h-screen bg-[#00008b] py-[10px] flex flex-col gap-2 text-[#fff] w-[250px] px-[5px]">
                <a href="/dashboard">
                <li class="hover:bg-[#00003b] hover:font-bold py-[5px] px-[5px] rounded-md">
                Dashboard</li>
                </a>
                <a href="/children">
                <li class="hover:bg-[#00003b] hover:font-bold py-[5px] px-[5px] rounded-md">
                Children</li>
                </a>
                {{-- <a href="/users">
                <li class="hover:bg-[#00003b] hover:font-bold py-[5px] px-[5px] rounded-md">
                Users</li>
                </a> --}}
            </ul>

            <main class="ml-[250px] mt-[15px] w-full overflow-hidden mx-[20px]">
                {{$slot}}
            </main>
</div>
{{-- <footer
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
</footer> --}}
<x-flash-message/>
</body>
</html>