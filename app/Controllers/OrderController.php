<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\CustomerModel;

class OrderController extends BaseController
{
    protected $orderModel;
    protected $customerModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->customerModel = new CustomerModel();
    }

    public function index()
    {
        $builder = $this->orderModel->select('orders.*, customers.name as customer_name')
            ->join('customers', 'customers.id = orders.customer_id');

        // Apply Filters
        if ($this->request->getGet('customer_id')) {
            $builder->where('orders.customer_id', $this->request->getGet('customer_id'));
        }

        if ($this->request->getGet('status')) {
            $builder->where('orders.status', $this->request->getGet('status'));
        }

        if ($this->request->getGet('start_date') && $this->request->getGet('end_date')) {
            $builder->where('orders.order_date >=', $this->request->getGet('start_date'));
            $builder->where('orders.order_date <=', $this->request->getGet('end_date'));
        }

        $orders = $builder->orderBy('orders.order_date', 'DESC')->findAll();

        if ($this->request->isAJAX()) {
            return view('orders/_table', ['orders' => $orders]);
        }

        $data = [
            'title'     => 'Order Management',
            'orders'    => $orders,
            'customers' => $this->customerModel->findAll(),
        ];

        return view('orders/index', $data);
    }

    public function create()
    {
        $data = [
            'title'       => 'Add New Order',
            'customers'   => $this->customerModel->findAll(),
            'customer_id' => $this->request->getGet('customer_id') ?? null
        ];

        return view('orders/create', $data);
    }

    public function store()
    {
        $data = $this->request->getPost();

        // Manual check for duplicate orders (same customer, same date)
        if ($this->orderModel->checkDuplicate($data['customer_id'], $data['order_date'])) {
            return redirect()->back()->withInput()->with('error', 'Duplicate order detected: This customer already has an order on this date.');
        }

        if (!$this->orderModel->save($data)) {
            return redirect()->back()->withInput()->with('error', $this->orderModel->errors());
        }

        return redirect()->to('/orders')->with('success', 'Order created successfully.');
    }
}
