@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Upload e Validação de Certificado Digital</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('certificado.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="certificado" class="form-label">Arquivo do Certificado (.pfx, .p12, .pem, .crt, .cer)</label>
            <input type="file" class="form-control" id="certificado" name="certificado" required>
        </div>
        <div class="mb-3">
            <label for="senha" class="form-label">Senha do Certificado</label>
            <input type="password" class="form-control" id="senha" name="senha" required>
        </div>
        <button type="submit" class="btn btn-primary">Enviar e Validar</button>
    </form>
</div>
@endsection 