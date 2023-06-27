@if(session()->has('message'))
<div x-data="{show: true}" x-init="setTimeout(()=>show = false, 3000)" x-show="show" class="absolute bottom-0 right-0 transform mb-[10px] mr-[5px] rounded-md bg-laravel text-white px-10 py-1">
<p>{{session('message')}}</p>
</div>
@endif