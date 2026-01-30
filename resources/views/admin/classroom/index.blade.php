<x-admin.layout title="Classroom">
    <h1 class="text-2xl font-bold mb-4">Classroom Table</h1>

    <!-- Button Add -->
    <button 
        onclick="document.getElementById('addModal').classList.remove('hidden')" 
        class="bg-blue-600 text-white px-4 py-2 rounded-lg mb-4 hover:bg-blue-700">
        Add Classroom
    </button>

    <!-- Table -->
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        @if ($classrooms->count() > 0)
            <table class="min-w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-300 dark:border-gray-700">
                        <th class="py-2 px-3">ID</th>
                        <th class="py-2 px-3">Name</th>
                        <th class="py-2 px-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($classrooms as $room)
                        <tr class="border-b border-gray-200 dark:border-gray-700">
                            <td class="py-2 px-3">{{ $room->id }}</td>
                            <td class="py-2 px-3">{{ $room->name }}</td>
                            <td class="py-2 px-3">
                              <form action="{{ route('admin.classrooms.destroy', $room->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button 
                                        onclick="return confirm('Yakin hapus?')" 
                                        class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Tidak ada data classroom.</p>
        @endif
    </div>

    <!-- Modal Add -->
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center">
        <div class="bg-white dark:bg-gray-800 w-96 p-5 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">Add Classroom</h2>

           <form action="{{ route('admin.classrooms.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="block mb-1">Classroom Name</label>
                    <input type="text" name="name" required 
                           class="w-full px-3 py-2 border dark:bg-gray-700 dark:text-white rounded">
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" 
                            onclick="document.getElementById('addModal').classList.add('hidden')"
                            class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                        Cancel
                    </button>

                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin.layout>
