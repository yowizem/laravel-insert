<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Task</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-100">

    <form action="{{route('Task.store')}}" method="post">
        <!-- built in security ng laravel ang csrf-->
        @csrf
        <div class="bg-white shadow-md rounded-lg p-6 w-96">
            <h2 class="text-lg font-semibold mb-4">Add Task</h2>

            <!-- Task Title -->
            <div class="mb-4">
                <label for="taskTitle" class="block text-sm font-medium text-gray-700 mb-1">Task Title</label>
                <input type="text" name="taskTitle" id="taskTitle" placeholder="Enter task name"
                    class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea id="description" name="task" rows="3" placeholder="Write details..."
                    class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <!-- Button -->
            <button class="w-full bg-blue-600 text-white font-medium py-2 rounded-md hover:bg-blue-700 transition">
                Add Task
            </button>
        </div>
    </form>

</body>

</html>