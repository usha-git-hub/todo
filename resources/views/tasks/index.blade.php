<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex justify-center mt-10">

    <div class="bg-[#111727] w-[400px] p-6 rounded-xl shadow-xl text-white">

        <!-- Header -->
        <h1 class="text-3xl font-bold flex items-center gap-2 mb-6">
            <span class="text-green-400">✔</span>
            My To-Do List
        </h1>

        <!-- Add Task Form -->
        <form action="{{ route('tasks.store') }}" method="POST" class="flex mb-6">
            @csrf
            <input type="text" name="title" placeholder="New Task..."
                class="w-full px-4 py-2 rounded-full bg-[#1a2236] glow-input focus:outline-none">

            <button class="ml-2 bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-full font-bold">
                + Add
            </button>
        </form>

        <!-- Filters -->
        <div class="flex items-center justify-between border-b border-gray-700 pb-3 mb-4">
            <button class="text-green-400 border-b-2 border-green-400 pb-1">All</button>
            <button class="flex items-center gap-1 text-gray-300">Active</button>
            <button class="flex items-center gap-1 text-gray-300">
                ✔ Completed
            </button>
        </div>

        <!-- Tasks List -->
        <div class="space-y-3">

            @foreach ($tasks as $task)
            <div class="bg-[#1a2236] p-4 rounded-xl flex items-center justify-between">

                <!-- Check + Title -->
                <div class="flex items-center gap-3">
                    <form action="{{ route('tasks.toggle', $task->id) }}" method="POST">
                        @csrf
                        <button>
                            <input type="checkbox" {{ $task->completed ? 'checked' : '' }} />
                        </button>
                    </form>

                    <span class="{{ $task->completed ? 'line-through text-gray-400' : '' }}">
                        {{ $task->title }}
                    </span>
                </div>

                <!-- Delete -->
                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button>
                        <span class="text-red-500 text-xl">🗑</span>
                    </button>
                </form>

            </div>
            @endforeach

        </div>

    </div>

</body>
</html>