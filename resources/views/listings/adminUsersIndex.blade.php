<x-adminUsers>
    
    {{-- @unless (count($listings) == 0) --}}
       
    @foreach($users as $user)
    
    <x-adminUsers :user="$user"/>
    @endforeach
    
    @else
    <p>No Users Found</p>
    {{-- @endunless --}}
    
    
    {{-- <div>
        {{$listings->links()}}
    </div> --}}
    
    </x-adminUsers>