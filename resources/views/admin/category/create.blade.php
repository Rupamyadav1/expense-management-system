<x-app-layout>

    <h2 class="font-semibold text-xl text-gray-800 text-center mb-4">
        Create Category
    </h2>

    <div class="flex justify-center">
        <form class="w-[50%]" method="post" action="{{route('category.store')}}">
            @csrf
           
            <div class="mb-4">
            <label>Name: </label>
            <input type="text" name="name" class="w-full form-control">
            </div>
            <div class="text-left">
                <button class="px-4 py-2 bg-blue-500 text-white rounded-lg" style="background-color: blue;">
                    Save
                </button>

            </div>
        </form>

    </div>
</x-app-layout>