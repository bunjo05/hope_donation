@props(['listing'])

<x-card class="grid mb-0 grid-auto-fit  border-y-[2px] border-y-laravel shadow-laravel shadow-sm">
    
    <div class="flex gap-10">
      <img class="h-[220px] w-[250px] overflow-hidden rounded-lg object-top object-cover"
            src="{{$listing->childImage ? asset ('storage/' . $listing->childImage) : asset('images/no-image.png')}}"
            alt=""
        />
        <div class="w-full">
            <h3 class="text-2xl">
                <a href="/listings/{{$listing->id}}">{{$listing->names}}</a>
            </h3>
            <div class="text-xl font-bold mb-[10px]">{{$listing->childStatus}}</div>
            <x-listing-tags :tagsCsv="$listing->childHobbies"/>
            <div class="text-lg mt-4">
                <ul><li>{{$listing->childGender}}</li></ul>
                <p>Studying to become <span class="font-bold">{{$listing->childProfession}}</span></p>
                {{-- <i class="fa-solid fa-location-dot"></i>{{$listing->location}}  --}}
            </div>
        </div>
    </div>
</x-card>
