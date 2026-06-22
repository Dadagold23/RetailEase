<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\AuditLogger;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use App\Models\Store;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::forCurrentTenant()
            ->with('store')
            ->latest()
            ->paginate(15);

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        $customer = new Customer();
        $stores = Store::forCurrentTenant()->orderBy('name')->get();

        return view('admin.customers.create', compact('customer', 'stores'));
    }

    public function store(StoreCustomerRequest $request)
    {
        $data = $request->validated();
        $data['tenant_id'] = auth()->user()->tenant_id;
        $data['customer_code'] = $data['customer_code'] ?: 'CUS-' . strtoupper(Str::random(8));

        $customer = Customer::create($data);
        AuditLogger::log('create', 'customers', $customer->id, null, $customer->toArray());

        return redirect()->route('admin.customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load('store');
        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $stores = Store::forCurrentTenant()->orderBy('name')->get();

        return view('admin.customers.edit', compact('customer', 'stores'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $old = $customer->toArray();
        $customer->update($request->validated());

        AuditLogger::log('update', 'customers', $customer->id, $old, $customer->fresh()->toArray());

        return redirect()->route('admin.customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $old = $customer->toArray();
        $id = $customer->id;
        $customer->delete();

        AuditLogger::log('delete', 'customers', $id, $old, null);

        return redirect()->route('admin.customers.index')->with('success', 'Customer deleted successfully.');
    }
}
