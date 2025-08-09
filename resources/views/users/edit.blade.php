@extends('layouts.painel')

@section('content')
<div class="w-full max-w-2xl mx-auto bg-white rounded-2xl shadow-2xl p-10">
    <h1 class="text-2xl font-bold mb-6 text-indigo-800">Editar Usuário: {{ $user->name ?? $user->nome }}</h1>
    
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
    @endif
    
    <form method="POST" action="{{ route('users.update', $user->id) }}" class="space-y-6">
        @csrf
        @method('PUT')
        
        <!-- Dados Cadastrais -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h2 class="text-lg font-semibold text-indigo-800 mb-4">Dados Cadastrais</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="usuario" class="block text-sm font-semibold text-indigo-700 mb-2">Usuário</label>
                    <input type="text" id="usuario" name="usuario" value="{{ old('usuario', $user->usuario) }}" 
                           class="w-full px-3 py-2 border border-indigo-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    @error('usuario')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div>
                    <label for="nome" class="block text-sm font-semibold text-indigo-700 mb-2">Nome Completo</label>
                    <input type="text" id="nome" name="nome" value="{{ old('nome', $user->nome) }}" 
                           class="w-full px-3 py-2 border border-indigo-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    @error('nome')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div>
                    <label for="email" class="block text-sm font-semibold text-indigo-700 mb-2">E-mail</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" 
                           class="w-full px-3 py-2 border border-indigo-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>
        
        <!-- Alteração de Senha -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h2 class="text-lg font-semibold text-indigo-800 mb-4">Alterar Senha (opcional)</h2>
            <p class="text-sm text-gray-600 mb-4">Deixe em branco se não quiser alterar a senha</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-semibold text-indigo-700 mb-2">Nova Senha</label>
                    <input type="password" id="password" name="password" 
                           class="w-full px-3 py-2 border border-indigo-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" minlength="6">
                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-indigo-700 mb-2">Confirmar Nova Senha</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" 
                           class="w-full px-3 py-2 border border-indigo-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" minlength="6">
                </div>
            </div>
        </div>
        
        <!-- Módulos de Acesso -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h2 class="text-lg font-semibold text-indigo-800 mb-4">Módulos de Acesso</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                @foreach($modules as $module)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="modules[]" value="{{ $module->id }}" 
                               class="rounded border-indigo-400 text-indigo-600 focus:ring-indigo-500" 
                               {{ $user->modules->contains($module->id) ? 'checked' : '' }}>
                        <span class="text-sm">{{ $module->nome }}</span>
                    </label>
                @endforeach
            </div>
            @error('modules')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        
        <div class="flex gap-4">
            <button type="submit" class="flex-1 py-2 px-4 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition">
                Atualizar Usuário
            </button>
            <a href="{{ route('users.index') }}" class="flex-1 py-2 px-4 bg-gray-500 text-white font-bold rounded-lg hover:bg-gray-600 transition text-center">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection 