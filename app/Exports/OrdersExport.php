<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrdersExport implements FromCollection, WithHeadings, WithMapping
{
    protected $orderIds;

    public function __construct($orderIds = null)
    {
        $this->orderIds = $orderIds;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = Order::with('orderdetails', 'shipping', 'status', 'payment');

        if ($this->orderIds) {
            $query->whereIn('id', $this->orderIds);
        }

        return $query->get();
    }

    /**
     * Define the headings for the Excel file
     */
    public function headings(): array
    {
        return [
            'Name',
            'Phone',
            'Address',
            'Product',
            'Amount'
        ];
    }

    /**
     * Map the data for each row
     */
    public function map($order): array
    {
        // Get products details
        $products = '';
        if ($order->orderdetails) {
            foreach ($order->orderdetails as $detail) {
                $products .= $detail->product_name . ' (Qty: ' . $detail->qty . '), ';
            }
            $products = rtrim($products, ', ');
        }

        return [
            $order->shipping ? $order->shipping->name : '',
            $order->shipping ? $order->shipping->phone : '',
            $order->shipping ? $order->shipping->address : '',
            $products,
            '৳' . $order->amount
        ];
    }
}
