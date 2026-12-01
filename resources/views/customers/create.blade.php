
@extends('customers.layout')

@section('title', 'Novo cliente')

@section('content')

<div class="mb-4">
    <h2>Novo cliente</h2>
    <p class="text-secondary">Preencha os dados para cadastrar um cliente.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('customers.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nome completo *</label>
                <input type="text" name="name"
                       class="form-control"
                       value="{{ old('name') }}" required>
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">E-mail *</label>
                <input type="email" name="email"
                       class="form-control"
                       value="{{ old('email') }}" required>
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Telefone</label>
                <input type="text" name="phone"
                       class="form-control"
                       value="{{ old('phone') }}">
                @error('phone')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Empresa</label>
                <input type="text" name="company"
                       class="form-control"
                       value="{{ old('company') }}">
                @error('company')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Salvar cliente
            </button>

            <a href="{{ route('customers.index') }}"
               class="btn btn-secondary">
                Cancelar
            </a>
        </form>

    </div>
</div>

@endsection
