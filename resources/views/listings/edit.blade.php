<x-adminLayout>

    <x-card class="p-10 max-w-lg mx-auto mt-24"
    >
    <header class="text-center">
        <h2 class="text-2xl font-bold uppercase mb-1">
            Edit Child Details
        </h2>
        <p class="mb-4">Edit: {{$listing->title}}</p>
    </header>
    
    <form method="POST" action="/listings/{{$listing->id}}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-6">
            <label
                for="names"
                class="inline-block text-lg mb-2"
                >Full Names</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Child's Full Names"
                name="names" value="{{$listing->names}}"
            />
            @error('names')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label for="amountNeeded" class="inline-block text-lg mb-2"
                >Amount Needed ($)</label
            >
            <input
                type="number"
                class="border border-gray-200 rounded p-2 w-full"
                name="amountNeeded"
                placeholder="Amount Need for the child a term"  value="{{$listing->amountNeeded}}"
            />
            @error('amountNeeded')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label
                for="age"
                class="inline-block text-lg mb-2"
                >Child's Age</label
            >
            <input
                type="number"
                class="border border-gray-200 rounded p-2 w-full"
                name="age"
                placeholder="Child's Age" value="{{$listing->age}}"
            />
            @error('age')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label for="dob" class="inline-block text-lg mb-2"
                >Child's Date of Birth</label
            >
            <input
                type="date"
                class="border border-gray-200 rounded p-2 w-full"
                {{-- placeholder="Enter your Company Email" --}}
                name="dob" value="{{$listing->dob}}"
            />
            @error('dob')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label
                for="childStatus"
                class="inline-block text-lg mb-2"
            >
                Child Status
            </label>
          <select name="childStatus" class="border border-gray-200 rounded p-2 w-full" value="{{$listing->childStatus}}">
            <option value="Vulnerable">Vulnerable</option>
            <option value="Orphan">Orphan</option>
          </select>
            @error('childStatus')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label for="childGender" class="inline-block text-lg mb-2">
                Child Gender
            </label>
            <select name="childGender" class="border border-gray-200 rounded p-2 w-full" value="{{$listing->childGender}}">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
            @error('childGender')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label
                for="childClass"
                class="inline-block text-lg mb-2"
                >Child's Class</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Child's class"
                name="childClass" value="{{$listing->childClass}}"
            />
            @error('childClass')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label
                for="childHobbies"
                class="inline-block text-lg mb-2"
                >Child's Hobbies</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Child's hobbies"
                name="childHobbies" value="{{$listing->childHobbies}}"
            />
            @error('childHobbies')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label
                for="childProfession"
                class="inline-block text-lg mb-2"
                >Child's Profession</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Child's Profession"
                name="childProfession" value="{{$listing->childProfession}}"
            />
            @error('childProfession')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label
                for="childDish"
                class="inline-block text-lg mb-2"
                >Child's Best Dish</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Child's Best Dish"
                name="childDish" value="{{$listing->childDish}}"
            />
            @error('childDish')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label
                for="contactPersonName"
                class="inline-block text-lg mb-2"
                >Contact Person Name</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Contact Person Name"
                name="contactPersonName" value="{{$listing->contactPersonName}}"
            />
            @error('contactPersonName')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label
                for="contactPersonPhone"
                class="inline-block text-lg mb-2"
                >Contact Person Phone Number(s)</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Contact Person Phone Numbers"
                name="contactPersonPhone" value="{{$listing->contactPersonPhone}}"
            />
            @error('contactPersonPhone')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label
                for="contactPersonEmail"
                class="inline-block text-lg mb-2"
                >Contact Person Email</label
            >
            <input
                type="email"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Contact Person Email"
                name="contactPersonEmail" value="{{$listing->contactPersonEmail}}"
            />
            @error('contactPersonEmail')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label
                for="contactPersonRelation"
                class="inline-block text-lg mb-2"
                >Contact Person Relation</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Contact Person Relation"
                name="contactPersonRelation" value="{{$listing->contactPersonRelation}}"
            />
            @error('contactPersonRelation')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
      
    
        <div class="mb-6">
            <label
                for="childAddress"
                class="inline-block text-lg mb-2"
            >
                Contact Address
            </label>
            <input type="text" class="border border-gray-200 rounded p-2 w-full" name="childAddress" placeholder="Enter child's Address" value="{{$listing->childAddress}}">
            @error('childAddress')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
            
    
            <div class="mb-6">
                <label
                    for="childStory"
                    class="inline-block text-lg mb-2"
                >
                    Child Story
                </label>
            <textarea
                class="border border-gray-200 rounded p-2 w-full"
                name="childStory"
                rows="10"
                placeholder="Enter child's Story" value="{{$listing->childStory}}"
            ></textarea>
            @error('childStory')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
           
        </div>
    
    
    
        <div class="mb-6">
            <label for="childImage" class="inline-block text-lg mb-2">
                Child's Image
            </label>
            <input
                type="file"
                class="border border-gray-200 rounded p-2 w-full"
                name="childImage"
            />

            <img
            class="w-48 mr-6 mb-6"
            src="{{$listing->childImage ? asset ('storage/' . $listing->childImage) : asset('images/no-image.png')}}"
            alt=""
        />

            @error('childImage')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label
                for="supportLink"
                class="inline-block text-lg mb-2"
                >Child's Support Link</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Child's Support Link"
                name="supportLink" value="{{$listing->supportLink}}"
            />
            @error('supportLink')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <label for="childActive" class="inline-block text-lg mb-2">
                Child Gender
            </label>
            <select name="childActive" class="border border-gray-200 rounded p-2 w-full" value="{{$listing->childActive}}">
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>
            @error('childActive')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6">
            <button
                class="bg-laravel text-white rounded py-2 px-4 hover:bg-black"
            >
                Add Child
            </button>
    
            <a href="/" class="text-black ml-4"> Back </a>
        </div>
    </form>
    </x-card>
    
</x-adminLayout>