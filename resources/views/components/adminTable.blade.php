<x-adminLayout>
    <x-adminsidebar>  
         
        <button><a
          href="/listings/create"
          class="bg-[#00008b] -mt-[30px] absolute hover:font-bold right-[30px] hover:bg-black text-white py-2 px-5 rounded-md"
          >Add Child</a></button>
          
                   <table class="m-w-full text-sm font-light">
                    <thead class="border-b font-medium dark:border-neutral-500">
                      <tr>
                        <th scope="col" class="px-6 py-4">#</th>
                        <th scope="col" class="px-6 py-4">Child Image</th>
                        <th scope="col" class="px-6 py-4">Child Names</th>
                        <th scope="col" class="px-6 py-4">Amount Needed</th>
                        <th scope="col" class="px-6 py-4">Child Age</th>
                        <th scope="col" class="px-6 py-4">Child Status</th>
                        <th scope="col" class="px-6 py-4">Status</th>
                        <th scope="col" class="px-6 py-4">Added By</th>
                        <th scope="col" class="px-6 py-4">Action</th>
    
                      </tr>
                    </thead>
                   <tbody>
                    {{$slot}}
                   </tbody>
                </table>
                    
            </x-adminsidebar>
          </x-adminLayout>