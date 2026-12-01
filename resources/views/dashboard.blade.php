@extends('customers.layout')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Dashboard</h2>
    <p class="text-muted">Visão geral do sistema de clientes.</p>
</div>

<div class="row g-4 mb-4">

    <div class="col-md-6">
        <div class="card shadow-sm p-4">
            <h6 class="text-muted">Total de clientes</h6>
            <h2 class="fw-bold">{{ $totalCustomers }}</h2>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm p-4">
            <h6 class="text-muted">Clientes cadastrados neste mês</h6>
            <h2 class="fw-bold">{{ $monthlyCustomers }}</h2>
        </div>
    </div>

</div>

<div class="card shadow-sm p-4">
    <h5 class="fw-bold mb-3">Clientes recentes</h5>

    @if($recentCustomers->isEmpty())
        <p class="text-muted">Nenhum cliente cadastrado ainda.</p>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Empresa</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($recentCustomers as $customer)
                        <tr>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->company ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
