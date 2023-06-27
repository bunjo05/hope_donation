<x-layout>
    {{-- @include('partials._search') --}}
    <a href="/" class="inline-block text-black ml-4 mb-4"
    ><i class="fa-solid fa-arrow-left"></i> Back
    </a>
    <div class="mx-4">
    <x-card class="p-10 md:flex">
        <img
                class="md:w-[300px] w-full h-[300px] rounded-md mr-6 mb-6  overflow-hidden rounded-lg object-top object-cover"
                src="{{$listing->childImage ? asset ('storage/' . $listing->childImage) : asset('images/no-image.png')}}"
                alt=""
            />
        <div
            class="flex flex-col gap-[20px]"
        >
            
            <div class="text-xl">
            <h3 class="text-2xl mb-2">Full Name: <span class="font-bold">{{$listing->names}}</span></h3>
            <div class="flex gap-5">
            <h3>{{$listing->age}} Years</h3>
            <h3>Born <span class="font-bold">{{$listing->dob}}</span></h3>
            </div>
            <div>Child's Status: <span class="font-bold">{{$listing->childStatus}}</span></div>
            <h3>Child's Hobbies: <span class="font-bold">{{$listing->childHobbies}}</span></h3>
    
        </div>
              <div class="border border-gray-200 w-full"></div>
            <div>
                <h3 class="text-3xl font-bold mb-4">
                    Child's Story
                </h3>
                <div class="text-lg space-y-6">
                  <p>{{$listing->childStory}}</p>
     
                    <a
                        href="{{$listing->supportLink}}"
                        target="_blank"
                        class="block bg-laravel text-white mt-6 py-2 rounded-xl hover:opacity-80  text-center"
                        ><i class="fa-solid fa-globe"></i> Support {{$listing->names}}</a
                    >
                </div>
            </div>
        </div>
    </x-card>
    
    @auth
    
    <x-card class="mt-4 p-2 flex justify-between space-x-6">
    <div>
    <a href="/listings/{{$listing->id}}/edit"><i class="fa-solid fa-pencil">Edit</i> </a>
    </div>
    <form method="POST" action="/listings/{{$listing->id}}">
    @csrf
    @method('DELETE')
    <button class="text-red-500">
        <i class="fa-solid fa-trash"></i>Delete
    </button>
    </form>
    @endauth
    </x-card>
    </div>
    
    </x-layout>