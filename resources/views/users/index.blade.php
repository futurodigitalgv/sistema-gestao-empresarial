@extends('layouts.painel')

@section('content')
<div class="w-full mx-auto bg-white rounded-2xl shadow-2xl p-6">
    <h1 class="text-2xl font-bold mb-6 text-indigo-800">Usuários Cadastrados</h1>
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
    @endif
    <table class="min-w-full divide-y divide-indigo-200">
        <thead>
            <tr>
                <th class="px-2 py-1 text-left text-xs font-semibold text-indigo-700">Nome do Usuário</th>
                <th class="px-2 py-1 text-left text-xs font-semibold text-indigo-700">E-mail</th>
                <th class="px-2 py-1 text-left text-xs font-semibold text-indigo-700">Módulos</th>
                <th class="px-2 py-1 text-center text-xs font-semibold text-indigo-700">Ações</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-indigo-100">
            @foreach($users as $user)
                <tr>
                    <td class="px-2 py-1 text-xs">{{ $user->name ?? $user->nome }}</td>
                    <td class="px-2 py-1 text-xs">{{ $user->email ?? $user->usuario }}</td>
                    <td class="px-2 py-1 text-xs">
                        @foreach($user->modules as $module)
                            <span class="inline-block bg-indigo-100 text-indigo-700 rounded px-1 py-0.5 text-xs font-semibold mr-0.5 mb-0.5">{{ $module->nome }}</span>
                        @endforeach
                    </td>
                    <td class="px-2 py-1 text-right">
                        <a href="{{ route('users.edit', $user->id) }}" class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition text-xs mr-1">Editar</a>
                        @if($user->id !== auth()->id() && !$user->is_admin)
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza que deseja excluir este usuário?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition text-xs">Excluir</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-8 text-right">
        <a href="{{ route('users.create') }}" class="px-6 py-2 bg-indigo-600 text-white rounded font-bold hover:bg-indigo-700 transition">Novo Usuário</a>
    </div>
</div>
@endsection 