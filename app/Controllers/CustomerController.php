<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class CustomerController extends BaseController
{
    public function index()
    {
        $model = new CustomerModel();
        $data = [
            'customers' => $model->findAll(),
            'title'     => 'Customer List'
        ];

        return view('customers/index', $data);
    }

    public function create()
    {
        return view('customers/create', ['title' => 'Add Customer']);
    }

    public function store()
    {
        $model = new CustomerModel();
        $data = $this->request->getPost();

        if (!$model->save($data)) {
            return redirect()->back()->withInput()->with('error', $model->errors());
        }

        return redirect()->to('/customers')->with('success', 'Customer created successfully.');
    }

    public function edit($id)
    {
        $model = new CustomerModel();
        $data = [
            'customer' => $model->find($id),
            'title'    => 'Edit Customer'
        ];

        if (!$data['customer']) {
            return redirect()->to('/customers')->with('error', 'Customer not found.');
        }

        return view('customers/edit', $data);
    }

    public function update($id)
    {
        $model = new CustomerModel();
        $data = $this->request->getPost();

        if (!$model->update($id, $data)) {
            return redirect()->back()->withInput()->with('error', $model->errors());
        }

        return redirect()->to('/customers')->with('success', 'Customer updated successfully.');
    }
}
