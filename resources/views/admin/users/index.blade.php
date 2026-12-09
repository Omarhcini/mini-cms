<x-layout title="Gestion des utilisateurs">
    @if (session('success'))
        <div class="mb-4 rounded-md bg-green-50 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <h1 class="text-2xl font-bold mb-6">Gestion des utilisateurs</h1>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 bg-white">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">Nom</th>
                    <th class="px-4 py-3 text-left">E-mail</th>
                    <th class="px-4 py-3 text-left">Rôle</th>
                    <th class="px-4 py-3 text-left">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="border-t border-gray-200">
                        <td class="px-4 py-3">{{ $user->name }}</td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3">{{ $user->role }}</td>
                        <td class="px-4 py-3">
                            @if (auth()->id() !== $user->id)
                                <form method="POST" action="{{ route('admin.users.role', $user) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="rounded border-gray-300">
                                        <option value="author" @selected($user->role === 'author')>Auteur</option>
                                        <option value="admin" @selected($user->role === 'admin')>Administrateur</option>
                                    </select>
                                    <button type="submit" class="rounded bg-indigo-600 px-3 py-2 text-sm text-white">Changer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
