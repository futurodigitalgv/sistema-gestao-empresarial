@extends('layouts.painel')

@section('content')
<div class="w-full max-w-4xl mx-auto bg-white rounded-2xl shadow-2xl p-10">
    <h1 class="text-2xl font-bold mb-6 text-indigo-800">Editar Dados da Empresa</h1>
    
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('certificado_feedback'))
        <div class="mb-4 p-3 bg-{{ session('certificado_feedback')['success'] ? 'green' : 'red' }}-100 text-{{ session('certificado_feedback')['success'] ? 'green' : 'red' }}-800 rounded">
            {{ session('certificado_feedback')['message'] }}
        </div>
    @endif

    <form action="{{ route('empresa.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="mb-3">
                <label for="razao_social" class="form-label">Razão Social</label>
                <input type="text" class="form-control" id="razao_social" name="razao_social" value="{{ old('razao_social', $credencial->razao_social ?? '') }}">
            </div>
            <div>
                <label for="credencial">Credencial de acesso (não pode ser alterada)</label>
                <input id="credencial" name="credencial" type="text" readonly class="form-control" value="{{ $credencial->credencial }}">
            </div>
            <div class="mb-3">
                <label for="nome_fantasia" class="form-label">Nome Fantasia</label>
                <input type="text" class="form-control" id="nome_fantasia" name="nome_fantasia" value="{{ old('nome_fantasia', $credencial->nome_fantasia ?? '') }}">
            </div>
            <div>
                <label for="cnpj">CNPJ</label>
                <input id="cnpj" name="cnpj" type="text" class="form-control" value="{{ old('cnpj', isset($credencial->cnpj) ? preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $credencial->cnpj) : '') }}">
            </div>
            <div>
                <label for="cpf">CPF</label>
                <input id="cpf" name="cpf" type="text" class="form-control" value="{{ old('cpf', $credencial->cpf) }}">
            </div>
            <div>
                <label for="inscricao_estadual">Inscrição Estadual</label>
                <input id="inscricao_estadual" name="inscricao_estadual" type="text" class="form-control" value="{{ old('inscricao_estadual', $credencial->inscricao_estadual) }}">
            </div>
            <div>
                <label for="inscricao_municipal">Inscrição Municipal</label>
                <input id="inscricao_municipal" name="inscricao_municipal" type="text" class="form-control" value="{{ old('inscricao_municipal', $credencial->inscricao_municipal) }}">
            </div>
            <div>
                <label for="regime_tributario">Regime Tributário</label>
                <select id="regime_tributario" name="regime_tributario" class="form-control">
                    <option value="">Selecione</option>
                    <option value="MEI" @if(old('regime_tributario', $credencial->regime_tributario) == 'MEI') selected @endif>MEI</option>
                    <option value="Simples Nacional" @if(old('regime_tributario', $credencial->regime_tributario) == 'Simples Nacional') selected @endif>Simples Nacional</option>
                    <option value="Lucro Presumido" @if(old('regime_tributario', $credencial->regime_tributario) == 'Lucro Presumido') selected @endif>Lucro Presumido</option>
                    <option value="Lucro Real" @if(old('regime_tributario', $credencial->regime_tributario) == 'Lucro Real') selected @endif>Lucro Real</option>
                </select>
            </div>
            <div>
                <label for="cnae">CNAE Principal</label>
                <input id="cnae" name="cnae" type="text" class="form-control" value="{{ old('cnae', $credencial->cnae) }}">
            </div>
            <div>
                <label for="data_inicio_atividade">Data de Início de Atividade</label>
                <input id="data_inicio_atividade" name="data_inicio_atividade" type="date" class="form-control" value="{{ old('data_inicio_atividade', $credencial->data_inicio_atividade ? \Carbon\Carbon::parse($credencial->data_inicio_atividade)->format('Y-m-d') : '') }}">
            </div>
            <div>
                <label for="telefone">Telefone</label>
                <input id="telefone" name="telefone" type="text" class="form-control" value="{{ old('telefone', $credencial->telefone) }}">
            </div>
            <div>
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $credencial->email) }}">
            </div>
            <div>
                <label for="responsavel_legal">Responsável Legal</label>
                <input id="responsavel_legal" name="responsavel_legal" type="text" class="form-control" value="{{ old('responsavel_legal', $credencial->responsavel_legal) }}">
            </div>
            <div>
                <label for="cpf_responsavel">CPF do Responsável</label>
                <input id="cpf_responsavel" name="cpf_responsavel" type="text" class="form-control" value="{{ old('cpf_responsavel', $credencial->cpf_responsavel) }}">
            </div>
        </div>

        <div class="border-t pt-6">
            <h2>Endereço</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="logradouro">Logradouro</label>
                    <input id="logradouro" name="logradouro" type="text" class="form-control" value="{{ old('logradouro', $credencial->logradouro) }}">
                </div>
                <div>
                    <label for="numero">Número</label>
                    <input id="numero" name="numero" type="text" class="form-control" value="{{ old('numero', $credencial->numero) }}">
                </div>
                <div>
                    <label for="complemento">Complemento</label>
                    <input id="complemento" name="complemento" type="text" class="form-control" value="{{ old('complemento', $credencial->complemento) }}">
                </div>
                <div>
                    <label for="bairro">Bairro</label>
                    <input id="bairro" name="bairro" type="text" class="form-control" value="{{ old('bairro', $credencial->bairro) }}">
                </div>
                <div>
                    <label for="municipio">Município</label>
                    <input id="municipio" name="municipio" type="text" class="form-control" value="{{ old('municipio', $credencial->municipio) }}">
                </div>
                <div>
                    <label for="codigo_ibge">Código IBGE</label>
                    <input id="codigo_ibge" name="codigo_ibge" type="text" class="form-control" value="{{ old('codigo_ibge', $credencial->codigo_ibge) }}">
                </div>
                <div>
                    <label for="uf">UF</label>
                    <input id="uf" name="uf" type="text" maxlength="2" class="form-control" value="{{ old('uf', $credencial->uf) }}">
                </div>
                <div>
                    <label for="cep">CEP</label>
                    <input id="cep" name="cep" type="text" class="form-control" value="{{ old('cep', $credencial->cep) }}">
                </div>
                <div>
                    <label for="pais">País</label>
                    <input id="pais" name="pais" type="text" class="form-control" value="{{ old('pais', $credencial->pais) }}">
                </div>
            </div>
        </div>
        
        <div class="border-t pt-6">
            <h2>Arquivos</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="logo_empresa">Logo da Empresa</label>
                    <div>
                        <img src="{{ asset('storage/logo/logo_4.jpg') }}" alt="Logo atual" class="max-h-20 border rounded">
                    </div>
                    <input type="file" class="form-control" id="logo_empresa" name="logo_empresa" accept="image/*">
                </div>
                <div>
                    <label for="certificado_digital">Certificado Digital (A1 - .pfx, .p12, .pem, .crt, .cer)</label>
                    @if($credencial->certificado_digital)
                        <p>Um certificado já foi enviado.</p>
                    @endif
                    <input id="certificado_digital" name="certificado_digital" type="file" class="form-control" accept=".pfx,.p12,.pem,.crt,.cer">
                </div>
                <div>
                    <label for="senha_certificado">Senha do Certificado Digital</label>
                    <input id="senha_certificado" name="senha_certificado" type="password" class="form-control" placeholder="Digite a senha do certificado" autocomplete="current-password">
                </div>
            </div>
        </div>

        <div class="flex justify-end space-x-4 pt-6">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
        </div>
    </form>
</div>
@endsection