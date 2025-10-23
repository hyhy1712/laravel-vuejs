<?php

namespace App\Services\Order;

use Exception;
use GuzzleHttp\Client;
use Log;
use App\Services\Order\OrderService;
use App\Repositories\Order\ActiveCodeRepository;

class GenerateActivationCodeService
{
    const LEVEL_DEFAULT = "24,25,30";
    const TYPE_MAIN = 1;
    const TYPE_PLUS_AND_EXTRA = 2;

    public $saleTypes = [
        'retail' => "B2C",
        'agentSales' => "B2B",
    ];

    public function __construct(
        OrderService         $orderService,
        ActiveCodeRepository $activeCodeRepository,
    )
    {
        $this->orderService = $orderService;
        $this->activeCodeRepository = $activeCodeRepository;
    }

    public function checkSaleType($saleType, $type)
    {
        return $saleType == $type ? true : false;
    }

    public function checkProductType($productType, $type = 'main')
    {
        return strtolower($productType) == $type ? true : false;
    }

    public function checkEmptyProductGift($productGift)
    {
        return empty($productGift) ? true : false;
    }

    public function generateCode($product)
    {
        $token = config('license.token');
        $uri = config('license.uri');
        $jBody = $product;
        $client = $this->getClient($uri);

        try {
            $response = $client->request(
                'POST',
                'gen-code',
                [
                    'headers' => [
                        'Authorization' => "Bearer {$token}",
                        'Content-Type' => 'application/json',
                    ],
                    'body' => json_encode($jBody)
                ]
            );
        } catch (Exception $e) {
            $message = trim(preg_replace('/\s+/', ' ', $e->getMessage()));
            Log::info('[' . __METHOD__ . '] ' . $message);
            return false;
        }

        $jContent = $response->getBody()->getContents();
        $jData = json_decode($jContent, true);

        $logData = [
            'request' => $jBody,
            'response' => $jData
        ];

        Log::info('[' . __METHOD__ . '] <[{ ' . json_encode($logData) . ' }]> ');

        return $jData;
    }

    public function insertActiveCode($dataGenerateCode, $product, $data, $productPlusAndExtra = [])
    {
        $result = $this->formatDataInsertActiveCode($dataGenerateCode, $product, $data, $productPlusAndExtra);
        $this->activeCodeRepository->insert($result);
    }

    public function formatDataInsertActiveCode($dataGenerateCode, $product, $data, $productPlusAndExtras = [])
    {
        $results = [];
        $codes = explode(',', $dataGenerateCode['data']['code']);
        $serials = explode(',', $dataGenerateCode['data']['serial']);
        $order = $this->orderService->getOrderById($data['sale_order_id']);
        foreach (array_combine($codes, $serials) as $key => $value) {
            $results[] = $this->setData($product, $data, $key, $value, $order->user_care_id ?? 0);
            if (!empty($productPlusAndExtras)) {
                foreach ($productPlusAndExtras as $productPlusAndExtra) {
                    $results[] = $this->setData($productPlusAndExtra, $data, $key, $value, $order->user_care_id ?? 0);
                }

            }
        }
        return $results;
    }

    public function setData($product, $data, $activeCode, $serialNumber, $user_care_id)
    {
        return [
            'sale_order_id' => $data['sale_order_id'],
            'active_code' => $activeCode,
            'serial_number' => $serialNumber,
            'product_id' => $product["product_id"],
            'number_day' => $product["number_day"],
            'status' => 1,
            'user_id' => $user_care_id,
            'product_code' => $product["product_id"],
            'product_type' => $product["product_type"],
            'created_at' => now(),
            'updated_at' => now()
        ];
    }

    public function getProductTypePlusAndExtra($product)
    {
        if ($this->checkProductType($product["product_type"], 'plus') ||
            $this->checkProductType($product["product_type"], 'extra')
        ) {
            return $product;
        }

        return [];
    }

    /**
     * @param $uri
     * @return Client
     */
    public function getClient($uri)
    {
        return new Client(['base_uri' => $uri, 'verify' => false]);
    }

}
