<?php

namespace App\Services\Order;

use Illuminate\Validation\ValidationException;
use App\Repositories\Order\OrderProductRepository;
use App\Repositories\PackageRepository;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class OrderProductService
{
    public function __construct(OrderProductRepository $orderProductRepository, PackageRepository $packageRepository)
    {
        $this->orderProductRepository = $orderProductRepository;
        $this->packageRepository = $packageRepository;
    }

    public function create($order, $data)
    {
        $data = $this->formatData($order, $data);
        $this->orderProductRepository->insert($data);
        return true;
    }

    public function getByOrderId($orderId)
    {
        return $this->orderProductRepository->getByOrderId($orderId) ?? [];
    }

    private function formatData($order, $data)
    {
        $products = [];
        $now = Carbon::now();
        $productIds = array_map(function ($item) {
            return $item['product_id'];
        }, $data['products']);
        $this->validatePackageIds($productIds, $data['products']);
        foreach ($data['products'] as $product) {
            $this->validatorData($product);

            $products[] = [
                'sale_order_id' => $order->id,
                'line_number' => $product['line_number'],
                'product_id' => $product['product_id'],
                'bitrix_product_id' => $product['bitrix_product_id'] ?? null,
                'product_type' => $product['product_type'],
                'number_day' => $product['number_day'],
                'active_code' => '',
                'serial_number' => '',
                'price' => $product['price'],
                'quantity' => $product['quantity'],
                'discount_rate' => $product['discount_rate'],
                'discount' => $product['discount'],
                'total' => $product['total'],
                'upsale_extend_id' => $product['upsale_extend_id'] ?? null,
                'is_gift' => $product['is_gift'] ?? null,
                'product_gift' => $product['product_gift'] ?? null,
                'product_code' => $product['product_code'],
                'is_gen_code' => $product['is_gen_code'],
                'tax_rate' => $product['tax_rate'],
                'tax_value' => $product['tax_value'],
                'created_by' => $order->created_by,
                'updated_by' => $order->created_by,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        return $products;
    }

    private function validatorData($product)
    {
        $validator = Validator::make($product, [
            'line_number' => 'required|integer',
            'product_id' => 'required|integer',
            'bitrix_product_id' => 'nullable|integer',
            'product_type' => 'required|string|max:200',
            'number_day' => 'required|integer',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'discount_rate' => 'nullable|numeric|between:0,100',
            'discount' => 'required|numeric',
            'total' => 'required|numeric',
            'upsale_extend_id' => 'nullable|string|max:200',
            'is_gift' => 'nullable|integer',
            'product_gift' => 'nullable|string|max:200',
            'product_code' => 'required|string|max:200',
            'is_gen_code' => 'required|numeric',
            'tax_rate' => 'required|numeric',
            'tax_value' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            throw ValidationException::withMessages($validator->errors()->toArray());
        }
    }

    private function validatePackageIds($productIds, $products)
    {
        $package = $this->packageRepository->findWhereIn('id', $productIds);

        if (empty($package) || count($products) != count($package)) {
            throw ValidationException::withMessages([__('messages.order.create.product_not_found')]);
        }
    }
}
