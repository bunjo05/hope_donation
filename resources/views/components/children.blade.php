@props(['listing'])
<table class="w-full text-sm font-light">
                    <tbody>
                      <tr
                        class="border-b transition duration-300 ease-in-out hover:bg-neutral-100 dark:border-neutral-500 dark:hover:bg-[#ececec]">
                        <td class="whitespace-nowrap px-6 py-4 font-medium w-[30px]">{{$listing->id}}</td>
                        <td class="whitespace-nowrap px-6 py-4 w-[118px]"> <img class="h-[80px] w-[80px] overflow-hidden rounded-lg object-top object-cover"
                          src="{{$listing->childImage ? asset ('storage/' . $listing->childImage) : asset('images/no-image.png')}}"
                          alt=""
                        /></td>
                        <td class="whitespace-nowrap px-6 py-4">{{$listing->names}}</td>
                        <td class="whitespace-nowrap px-6 py-4">$ {{$listing->amountNeeded}}</td>
                        <td class="whitespace-nowrap px-6 py-4">{{$listing->age}} years</td>
                        <td class="whitespace-nowrap px-6 py-4">{{$listing->childStatus}}</td>
                        <td class="whitespace-nowrap px-6 py-4">{{$listing->childActive}}</td>
                        <td class="whitespace-nowrap px-6 py-4">{{$listing->user_id}}</td>
                        <td class="whitespace-nowrap px-6 py-4">
                          <ul class="flex flex-col gap-5">
                            <li class="-mb-[15px]"><a href="/listings/{{$listing->id}}/edit"><i class="fa-solid fa-pencil"></i> Edit</li>
                            <li>View</li>
                            <li><form method="POST" action="/listings/{{$listing->id}}">
                              @csrf
                              @method('DELETE')
                              <button class="text-red-500">
                                  <i class="fa-solid fa-trash"></i> Delete</button>
                                </form>
                            </li>
                          </ul>
                        </td>
               </tr>      
      </tbody>
</table>