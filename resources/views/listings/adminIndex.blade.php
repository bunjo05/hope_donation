<x-childrenTable>
    
@unless (count($listings) == 0)
   
@foreach($listings as $listing)

<x-children :listing="$listing"/>
@endforeach

@else
<p>No Listings Found</p>
@endunless


<div>
    {{$listings->links()}}
</div>

</x-childrenTable>