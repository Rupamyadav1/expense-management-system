<x-app-layout>

    <h2 class="font-semibold text-xl text-gray-800 text-center mb-4">
        Create Expense
    </h2>

    <div class="flex justify-center">
        <form class="w-[50%] bg-white p-6 rounded-lg shadow" method="post" action="{{route('expense.store')}}">
            @csrf

            <div class="mb-4">
                <label>Title: </label>
                <input type="text" name="title" class="w-full form-control form-control border-gray-500">
                <x-input-error :messages="$errors->get('title')" class="mt-2" />

            </div>
            <div class="mb-4">
                <label>Amount: </label>
                <input type="text" name="amount" class="w-full form-control border-gray-500">
                <x-input-error :messages="$errors->get('amount')" class="mt-2" />

            </div>
            <div class="mb-4">
                <label>Expense Category: </label>
                <select name="category_id" class="w-full form-control form-control border-gray-500">
                    <option>Select Expense Category </option>
                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }} </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />

            </div>
            <div class="mb-4">
                <label>Date: </label>
                <input type="date" name="date" class="w-full form-control form-control border-gray-500">
                <x-input-error :messages="$errors->get('date')" class="mt-2" />

            </div>

            <div class="mb-4">
                <label>Description: </label>
                <textarea name="description" class="w-full form-control border-gray-500">
                </textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />

            </div>

            <div class="mb-4">
                <label>Receipt: </label>
                <input type="file" name="receipt" class="w-full form-control form-control border-gray-500">
                <x-input-error :messages="$errors->get('file')" class="mt-2" />

            </div>
            <div class="text-left">
                <button class="px-4 py-2 bg-blue-500 text-white rounded-lg" style="background-color: blue;">
                    Save
                </button>

            </div>
        </form>

    </div>
</x-app-layout>