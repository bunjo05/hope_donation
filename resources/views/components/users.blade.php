@props(['user'])
<table class="w-full text-sm font-light">
                    <tbody>
                      <tr
                        class="border-b transition duration-300 ease-in-out hover:bg-neutral-100 dark:border-neutral-500 dark:hover:bg-[#ececec]">
                        <td class="whitespace-nowrap px-6 py-4 font-medium w-[30px]">{{$user->id}}</td>
                        {{-- <td class="whitespace-nowrap px-6 py-4 w-[118px]"> <img class="h-[80px] w-[80px] overflow-hidden rounded-lg object-top object-cover"
                          src="{{$user->childImage ? asset ('storage/' . $user->childImage) : asset('images/no-image.png')}}"
                          alt=""
                        /></td> --}}
                        <td class="whitespace-nowrap px-6 py-4">{{$user->name}}</td>
                        <td class="whitespace-nowrap px-6 py-4">{{$user->email}}</td>
                        {{-- <td class="whitespace-nowrap px-6 py-4">{{$user->age}} years</td>
                        <td class="whitespace-nowrap px-6 py-4">{{$user->childStatus}}</td>
                        <td class="whitespace-nowrap px-6 py-4">{{$user->childActive}}</td>
                        <td class="whitespace-nowrap px-6 py-4">{{$user->user_id}}</td>
                        <td class="whitespace-nowrap px-6 py-4">
                          <ul class="flex flex-col gap-5">
                            <li class="-mb-[15px]"><a href="/users/{{$user->id}}/edit"><i class="fa-solid fa-pencil"></i> Edit</li>
                            <li>View</li>
                            <li><form method="POST" action="/users/{{$user->id}}">
                              @csrf
                              @method('DELETE')
                              <button class="text-red-500">
                                  <i class="fa-solid fa-trash"></i> Delete</button>
                                </form>
                            </li>
                          </ul>
                        </td> --}}

                      </tr>      
      </tbody>
</table>