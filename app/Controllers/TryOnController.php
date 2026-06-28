<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ProductImagesModel;

class TryOnController extends BaseController
{
    public function generate_backup()
    {
        $file      = $this->request->getFile('user_image');
        $productId = $this->request->getPost('product_id');

        $productModel       = new ProductModel();
        $productImagesModel = new ProductImagesModel();

        // 1. Validate product
        $product = $productModel->find($productId);
        if (!$product) {
            return $this->response->setJSON(['error' => 'Product not found']);
        }

        // 2. Get product images
        $productImages = $productImagesModel
            ->where('product_id', $productId)
            ->findAll();

        // 3. Build cloth image FULL path
        if (!empty($productImages)) {
            $clothImageFullPath = FCPATH . 'uploads/products/images/' . $productImages[0]['path'];
        } else {
            $clothImageFullPath = FCPATH . 'uploads/products/cover_images/' . $product['cover_image'];
        }

        // 4. Validate user file
        if (!$file || !$file->isValid()) {
            return $this->response->setJSON(['error' => 'User image missing']);
        }

        // 5. Validate cloth image exists
        if (!file_exists($clothImageFullPath)) {
            return $this->response->setJSON([
                'error' => 'Cloth image file not found',
                'path'  => $clothImageFullPath
            ]);
        }

        // 6. Save user image to writable folder
        $tempFileName = 'temp_user_' . time() . '.jpg';
        $file->move(WRITEPATH . 'uploads/', $tempFileName);
        $tempUserPath = WRITEPATH . 'uploads/' . $tempFileName;

        // 7. Send to Python using native curl + CURLFile
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,            'http://127.0.0.1:5000/tryon');
        curl_setopt($ch, CURLOPT_POST,           true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'user_image'  => curl_file_create($tempUserPath,       'image/jpeg', 'user.jpg'),
            'cloth_image' => curl_file_create($clothImageFullPath, 'image/jpeg', basename($clothImageFullPath)),
            'product_id'  => $productId
        ]);

        $rawResponse = curl_exec($ch);
        $curlError   = curl_error($ch);
        curl_close($ch);

        // 8. Clean up temp file
        if (file_exists($tempUserPath)) {
            unlink($tempUserPath);
        }

        // 9. Handle errors
        if ($curlError) {
            return $this->response->setJSON(['error' => 'Curl error: ' . $curlError]);
        }

        $result = json_decode($rawResponse, true);
        if (!$result) {
            return $this->response->setJSON([
                'error' => 'Invalid Python response',
                'raw'   => $rawResponse
            ]);
        }

        return $this->response->setJSON($result);
    }

    public function generate()
    {
        try {
            // 1. Get uploaded user photo
            $userImage = $this->request->getFile('user_image');
            $productId = $this->request->getPost('product_id');
            $clothImageUrl = $this->request->getPost('cloth_image_url');

            if (!$userImage || !$clothImageUrl) {
                return $this->response->setJSON(['error' => 'Missing image or cloth URL']);
            }

            // 2. Save user photo to temp folder
            $uid = uniqid();
            $userPath = WRITEPATH . "uploads/user_{$uid}.jpg";
            $userImage->move(WRITEPATH . 'uploads/', "user_{$uid}.jpg");

            // 3. Download cloth image from URL to temp file
            //    (cloth_image_url is a full URL like http://localhost/e-commerce/public/uploads/...)
            $clothPath = WRITEPATH . "uploads/cloth_{$uid}.jpg";
            $clothData = file_get_contents($clothImageUrl);
            if ($clothData === false) {
                return $this->response->setJSON(['error' => 'Could not load cloth image from URL']);
            }
            file_put_contents($clothPath, $clothData);

            // 4. Send both images to Flask AI server via cURL
            // $ch = curl_init("http://127.0.0.1:5000/tryon");

            $ch = curl_init("https://tryon-ai-production.up.railway.app");
            $postData = [
                'user_image'  => new \CURLFile($userPath, 'image/jpeg', 'user.jpg'),
                'cloth_image' => new \CURLFile($clothPath, 'image/jpeg', 'cloth.jpg'),
                'product_id'  => $productId,
            ];
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 180);

            // ── ADD THESE 3 LINES ──
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);      // follow redirects
            curl_setopt($ch, CURLOPT_POSTREDIR, 3);              // keep POST after redirect
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);     // ignore SSL issues

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            // 5. Cleanup temp files
            @unlink($userPath);
            @unlink($clothPath);

            if ($response === false || $httpCode !== 200) {
                return $this->response->setJSON(['error' => 'AI server error. Make sure Python is running.']);
            }

            $result = json_decode($response, true);
            return $this->response->setJSON($result);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()]);
        }
    }
}
