@extends('layouts.painel')

@section('content')
<div class="w-full max-w-xl mx-auto bg-white rounded-2xl shadow-2xl p-10">
    <h1 class="text-2xl font-bold mb-6 text-indigo-800">Cadastro de Usuário</h1>
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-semibold text-indigo-700">Usuário (login)</label>
            <input type="text" name="usuario" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('usuario') }}" required>
            @error('usuario')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-semibold text-indigo-700">Nome do Usuário</label>
            <input type="text" name="nome" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('nome') }}" required>
            @error('nome')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-semibold text-indigo-700">E-mail</label>
            <input type="email" name="email" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('email') }}" required>
            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-semibold text-indigo-700">Senha</label>
            <input type="password" name="password" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" required>
            @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-semibold text-indigo-700">Confirme a Senha</label>
            <input type="password" name="password_confirmation" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-semibold text-indigo-700 mb-2">Módulos de Acesso</label>
            <div class="grid grid-cols-1 gap-2">
                @foreach($modules as $module)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="modules[]" value="{{ $module->id }}" class="rounded border-indigo-400 text-indigo-600 focus:ring-indigo-500">
                        <span>{{ $module->nome }}</span>
                    </label>
                @endforeach
            </div>
            @error('modules')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition">Cadastrar Usuário</button>
        </div>
    </form>
</div>
@endsection 