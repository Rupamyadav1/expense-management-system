<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Expense') }}
            </h2>
            <a class="bg-black px-4 py-2  text-white rounded-lg" href="{{route('expense.create')}}">Create</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
           @if(session('success'))
    <div id="success-alert"
        class="flex justify-between items-center bg-green-500 text-white px-4 py-3 rounded mb-4">

        <span>{{ session('success') }}</span>

        <button type="button"
            onclick="document.getElementById('success-alert').style.display='none'">
            ✖
        </button>
    </div>
@endif

@if(session('error'))
    <div id="error-alert"
        class="flex justify-between items-center bg-red-500 text-white px-4 py-3 rounded mb-4">

        <span>{{ session('error') }}</span>

        <button type="button"
            onclick="document.getElementById('error-alert').style.display='none'">
            ✖
        </button>
    </div>
@endif
            <table class="w-full">
                <thead class="bg-white p-6 rounded-lg shadow">
                    <tr class="border-b">
                        <td class="px-6 py-3 text-center">#</td>
                        <td class="px-6 py-3 text-center">Title</td>
                        <td class="px-6 py-3 text-center">Amount</td>
                        <td class="px-6 py-3 text-center">User name</td>
                        <td class="px-6 py-3 text-center">Expense date</td>
                        <td class="px-6 py-3 text-center">Status</td>
                        <td class="px-6 py-3 text-center">Action</td>
                    </tr>

                </thead>
                <tbody class="bg-gray-50">
                    @foreach ($expenses as $expense)


                    <tr class="border-b">
                        <td class="px-6 py-3 text-center">{{$expense->id}}</td>
                        <td class="px-6 py-3 text-center">{{$expense->title}}</td>
                        <td class="px-6 py-3 text-center">{{$expense->amount}}</td>
                        <td class="px-6 py-3 text-center">{{$expense->user->name}}</td>
                        <td class="px-6 py-3 text-center">{{$expense->expense_date}}</td>
                        <td class="px-6 py-3 text-center">
                            @if ($expense->status == null)
                            <a class="px-4 py-2 bg-blue-200 text-white rounded-lg">Pending</a>
                            @elseif($expense->status == 'approve')
                            <a class="px-4 py-2 bg-green-500 text-white rounded-lg">Approved</a>
                            @else
                            <a class="px-4 py-2 bg-red-500 text-white rounded-lg">Rejected</a>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex justify-center gap-2">

                                <a href="{{ route('expense.edit', $expense->id) }}"
                                    class="px-4 py-2 bg-blue-500 text-white rounded-lg">
                                    Edit
                                </a>

                                <form action="{{ route('expense.destroy', $expense->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="px-4 py-2 bg-red-500 text-white rounded-lg">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</x-app-layout>