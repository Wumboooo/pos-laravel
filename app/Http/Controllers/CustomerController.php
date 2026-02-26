<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        // Daftar customer
        $customers = Customer::orderBy('name')->get();
        return view('customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        // Validasi customer
        $data = $request->validate([
            'name'  => 'required|string|max:100',
            'phone' => 'nullable|string|max:20'
        ]);

        Customer::create($data);

        return back()->with('success', 'Customer ditambahkan');
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:100',
            'phone' => 'nullable|string|max:20'
        ]);

        $customer->update($data);

        return back()->with('success', 'Customer diperbarui');
    }

    public function destroy(Customer $customer)
    {
        // Biasanya customer TIDAK dihapus (audit)
        return back()->withErrors('Customer tidak boleh dihapus');
    }
}
