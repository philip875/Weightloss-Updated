<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\Customer\CustomerStoreRequest;
use App\Http\Requests\SuperAdmin\Customer\CustomerUpdateRequest;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    protected $customerRepository;

    public function __construct(CustomerRepositoryInterface $customerRepository)
    {
        $this->customerRepository = $customerRepository;
    }

    /**
     * Display a listing of customers.
     */
    public function index(Request $request)
    {
        $filters = [
            'name' => $request->get('name'),
            'email' => $request->get('email'),
            'city' => $request->get('city'),
            'status' => $request->has('status') ? $request->get('status') : null,
            'sort_by' => $request->get('sort_by', 'created_at'),
            'sort_direction' => $request->get('sort_direction', 'desc'),
         ];
        $customers = $this->customerRepository->getAllCustomers($filters);
        return view('superadmin.customers.index', compact('customers', 'filters'));
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        return view('superadmin.customers.create');
    }

    /**
     * Store a newly created customer in storage.
     */
    public function store(CustomerStoreRequest $request)
    {
        $customerData = $request->validated();
        $this->customerRepository->createCustomer($customerData);

        return redirect()->route('super-admin.customers.index')
            ->with('success', 'Customer created successfully.');
    }

    /**
     * Display the specified customer.
     */
    public function show($id)
    {
        $customer = $this->customerRepository->getCustomerById($id);

        return view('superadmin.customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit($id)
    {
        $customer = $this->customerRepository->getCustomerById($id);

        return view('superadmin.customers.edit', compact('customer'));
    }

    /**
     * Update the specified customer in storage.
     */
    public function update(CustomerUpdateRequest $request, $id)
    {
        $customerData = $request->validated();
        $this->customerRepository->updateCustomer($id, $customerData);

        return redirect()->route('super-admin.customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified customer from storage.
     */
    public function destroy($id)
    {
        $this->customerRepository->deleteCustomer($id);

        return redirect()->route('super-admin.customers.index')
            ->with('success', 'Customer deleted successfully.');
    }

    /**
     * Toggle the status of the specified customer.
     */
    public function toggleStatus($id)
    {
        $customer = $this->customerRepository->getCustomerById($id);
        $this->customerRepository->toggleCustomerStatus($id, !$customer->is_active);

        $status = $customer->is_active ? 'deactivated' : 'activated';

        return redirect()->route('super-admin.customers.index')
            ->with('success', "Customer {$status} successfully.");
    }
}