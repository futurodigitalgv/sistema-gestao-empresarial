@extends('layouts.painel')

@section('content')
    <div class="w-full max-w-3xl p-10 bg-white rounded-2xl shadow-2xl border border-indigo-200 mx-auto">
        <div class="mb-8 text-center">
            <h2 class="text-3xl font-extrabold text-indigo-800 mb-2">Bem-vindo ao Painel do Sistema de Gestão!</h2>
            <p class="text-base text-gray-600">Olá, <span class="font-bold text-indigo-700">{{ Auth::user()->name ?? Auth::user()->usuario }}</span>! Você está logado e pronto para gerenciar sua empresa.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <a href="{{ route('vendas.index') }}" class="flex flex-col items-center p-6 bg-gradient-to-r from-indigo-200 to-blue-200 text-indigo-900 border-2 border-indigo-300 rounded-xl shadow-lg hover:scale-105 hover:bg-gradient-to-r hover:from-indigo-400 hover:to-blue-400 hover:text-white transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h2l1 2h13l1-2h2M5 6h14l1 2H4l1-2zm2 12a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z" /></svg>
                <span class="font-bold text-lg">Vendas</span>
            </a>
            <a href="{{ route('fornecedores.index') }}" class="flex flex-col items-center p-6 bg-gradient-to-r from-pink-200 to-red-200 text-pink-900 border-2 border-pink-300 rounded-xl shadow-lg hover:scale-105 hover:bg-gradient-to-r hover:from-pink-400 hover:to-red-400 hover:text-white transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                <span class="font-bold text-lg">Fornecedores</span>
            </a>
            <a href="{{ route('relatorios.index') }}" class="flex flex-col items-center p-6 bg-gradient-to-r from-green-200 to-emerald-200 text-green-900 border-2 border-green-300 rounded-xl shadow-lg hover:scale-105 hover:bg-gradient-to-r hover:from-green-400 hover:to-emerald-400 hover:text-white transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a2 2 0 012-2h2a2 2 0 012 2v2m-6 4h6a2 2 0 002-2v-5a2 2 0 00-2-2h-2a2 2 0 00-2 2v5a2 2 0 002 2z" /></svg>
                <span class="font-bold text-lg">Relatórios</span>
            </a>
        </div>
    </div>
@endsection
