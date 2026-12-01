<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
public function dashboard()
{
    $totalCustomers = Customer::count();

    $recentCustomers = Customer::latest()
        ->take(5)
        ->get();

    $monthlyCustomers = Customer::whereMonth(
        'created_at',
        now()->month
    )->whereYear(
        'created_at',
        now()->year
    )->count();

    return view('dashboard', compact(
        'totalCustomers',
        'recentCustomers',
        'monthlyCustomers'
    ));
}
    // Listar clientes
    public function index()
    {
        $customers = Customer::latest()->paginate(10);

        return view('customers.index', compact('customers'));
    }

    // Exibir formulário de cadastro
    public function create()
    {
        return view('customers.create');
    }

    // Salvar cliente
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:customers,email',
            'phone' => 'nullable|string|max:30',
            'company' => 'nullable|string|max:255',
        ]);

        Customer::create($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Cliente cadastrado com sucesso!');
    }

    // Exibir formulário de edição
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    // Atualizar cliente
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:30',
            'company' => 'nullable|string|max:255',
        ]);

        $customer->update($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Cliente atualizado com sucesso!');
    }

    // Excluir cliente
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Cliente excluído com sucesso!');
    }
}

