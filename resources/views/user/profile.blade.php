<x-app-layout>
    <div class="card bg-base-300 w-full shadow-sm">
        <div class="card-body">
            <h2 class="card-title text-3xl uppercase tracking-wide">
                {{ Auth::user()->name }}
            </h2>
            <span class="pb-10">{{  Auth::user()->email}}</span>

        </div>


    </div>
</x-app-layout>
