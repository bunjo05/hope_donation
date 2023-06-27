<x-usersTable>
    
    {{-- @unless (count($users) == 0) --}}
       
    @foreach($users as $user)
    
    <x-users :user="$user"/>
    @endforeach
    
    @else
    <p>No users Found</p>
    {{-- @endunless --}}
    
    
    <div>
        {{$users->links()}}
    </div>
    
</x-usersTable>