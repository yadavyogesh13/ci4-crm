<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\OrderModel;

class Home extends BaseController
{
    public function index(): string
    {
        $customerModel = new CustomerModel();
        $orderModel = new OrderModel();

        $data = [
            'totalCustomers'   => $customerModel->countAll(),
            'totalOrders'      => $orderModel->countAll(),
            'totalOrderAmount' => $orderModel->selectSum('amount')->first()['amount'] ?? 0,
            'title'            => 'Dashboard'
        ];

        return view('dashboard', $data);
    }
}
