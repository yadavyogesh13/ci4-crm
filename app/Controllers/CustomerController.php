<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use CodeIgniter\RESTful\ResourceController;

class CustomerController extends BaseController
{
    protected $customerModel;

    public function __construct()
    {
        $this->customerModel = new CustomerModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Customer List',
            'customers' => $this->customerModel->findAll(), // We'll use DataTables for client-side pagination/search
        ];

        return view('customers/index', $data);
    }

    public function create()
    {
        return view('customers/create', ['title' => 'Add Customer']);
    }

    public function store()
    {
        $data = $this->request->getPost();

        if (!$this->customerModel->save($data)) {
            return redirect()->back()->withInput()->with('error', $this->customerModel->errors());
        }

        return redirect()->to('/customers')->with('success', 'Customer added successfully.');
    }

    public function edit($id)
    {
        $customer = $this->customerModel->find($id);

        if (!$customer) {
            return redirect()->to('/customers')->with('error', 'Customer not found.');
        }

        return view('customers/edit', [
            'title'    => 'Edit Customer',
            'customer' => $customer
        ]);
    }

    public function update($id)
    {
        $data = $this->request->getPost();
        $data['id'] = $id;

        if (!$this->customerModel->save($data)) {
            return redirect()->back()->withInput()->with('error', $this->customerModel->errors());
        }

        return redirect()->to('/customers')->with('success', 'Customer updated successfully.');
    }
}
