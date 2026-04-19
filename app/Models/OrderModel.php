<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = ['customer_id', 'order_date', 'amount', 'status'];

    // Timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'customer_id' => 'required|is_not_unique[customers.id]',
        'order_date'  => 'required|valid_date',
        'amount'      => 'required|decimal',
        'status'      => 'required|in_list[Pending,Completed]',
    ];

    protected $validationMessages = [
        'customer_id' => [
            'required'       => 'Please select a customer.',
            'is_not_unique'  => 'The selected customer is invalid.'
        ],
        'order_date' => [
            'required'   => 'Order date is required.',
            'valid_date' => 'Please provide a valid date.'
        ],
        'amount' => [
            'required' => 'Amount is required.',
            'decimal'  => 'Amount must be a valid decimal number.'
        ],
        'status' => [
            'required' => 'Status is required.',
            'in_list'  => 'Status must be either Pending or Completed.'
        ],
    ];

    /**
     * Prevent duplicate orders for the same customer on the same date.
     */
    public function checkDuplicate($customerId, $orderDate, $orderId = null)
    {
        $query = $this->where('customer_id', $customerId)
                      ->where('order_date', $orderDate);
        
        if ($orderId) {
            $query->where('id !=', $orderId);
        }

        return $query->first() !== null;
    }
}
