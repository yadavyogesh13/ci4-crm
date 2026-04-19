<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class CustomerController extends BaseController
{
    public function index()
    {
        $model = new CustomerModel();
        $data['customers'] = $model->paginate(10);

        return view('customers/list', $data);
    }

    public function create()
    {
        return view('customers/create');
    }

    public function store()
    {
        $rules = [
            'name' => 'required',
            'mobile' => 'required|is_unique[customers.mobile]',
            'email' => 'required|valid_email'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        (new CustomerModel())->save($this->request->getPost());

        return redirect()->to('/customers');
    }
}
