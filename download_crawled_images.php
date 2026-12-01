<?php
/**
 * Tải toàn bộ 208 ảnh độc bản từ danh sách 700 khách sạn cào về
 * Lưu trực tiếp vào thư mục: C:\laragon\www\ql_dpks\crawled_images
 */

$rootDir = __DIR__;
$targetDir = $rootDir . DIRECTORY_SEPARATOR . 'crawled_images';
$publicDir = $rootDir . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'crawled_images';

if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
    echo "📁 Đã tạo thư mục: {$targetDir}\n";
}

$jsonPath = $rootDir . DIRECTORY_SEPARATOR . 'crawled_hotels.json';
if (!file_exists($jsonPath)) {
    die("❌ Không tìm thấy file crawled_hotels.json!\n");
}

$hotels = json_decode(file_get_contents($jsonPath), true);
if (!is_array($hotels)) {
    die("❌ File JSON không hợp lệ!\n");
}

echo "=====================================================\n";
echo "🚀 BẮT ĐẦU TẢI ẢNH CÀO VỀ THƯ MỤC CRAWLED_IMAGES\n";
echo "📍 Thư mục đích: {$targetDir}\n";
echo "=====================================================\n";

// Thu thập danh sách ảnh duy nhất cần tải
$urlMap = [];
$downloadList = [];
$counter = 1;

foreach ($hotels as $idx => $hotel) {
    $url = $hotel['image'] ?? '';
    if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
        continue;
    }

    if (!isset($urlMap[$url])) {
        // Tạo tên file rõ ràng, dễ nhìn trong Windows File Explorer
        $name = $hotel['name'] ?? 'hotel';
        $slug = preg_replace('/[^a-zA-Z0-9]+/', '_', strtolower(iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name)));
        $slug = trim(substr($slug, 0, 45), '_');
        $num = str_pad($counter, 3, '0', STR_PAD_LEFT);
        $filename = "hotel_{$num}_{$slug}.jpg";

        $urlMap[$url] = $filename;
        $downloadList[] = [
            'url' => $url,
            'filename' => $filename,
            'path' => $targetDir . DIRECTORY_SEPARATOR . $filename,
            'name' => $name
        ];
        $counter++;
    }
}

$totalToDownload = count($downloadList);
echo "🎯 Tổng cộng có {$totalToDownload} ảnh độc lập cần tải về máy.\n\n";

// Sử dụng cURL Multi để tải song song 15 luồng cực nhanh
$mh = curl_multi_init();
$handles = [];
$fileHandles = [];
$batchSize = 15;
$downloaded = 0;
$failed = 0;

$chunks = array_chunk($downloadList, $batchSize);

foreach ($chunks as $chunkIndex => $chunk) {
    $mh = curl_multi_init();
    $activeHandles = [];
    $activeFiles = [];

    foreach ($chunk as $item) {
        // Nếu file đã tải trước đó rồi thì bỏ qua
        if (file_exists($item['path']) && filesize($item['path']) > 1024) {
            $downloaded++;
            echo "  [✓ Đã có] {$item['filename']} (" . round(filesize($item['path']) / 1024) . " KB)\n";
            continue;
        }

        $fp = fopen($item['path'], 'wb');
        if (!$fp) {
            $failed++;
            continue;
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $item['url']);
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 25);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        curl_multi_add_handle($mh, $ch);
        $activeHandles[(int)$ch] = ['ch' => $ch, 'item' => $item, 'fp' => $fp];
    }

    if (!empty($activeHandles)) {
        $running = null;
        do {
            curl_multi_exec($mh, $running);
            curl_multi_select($mh, 0.1);
        } while ($running > 0);

        foreach ($activeHandles as $handleInfo) {
            $ch = $handleInfo['ch'];
            $item = $handleInfo['item'];
            $fp = $handleInfo['fp'];

            fclose($fp);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err = curl_error($ch);
            curl_multi_remove_handle($mh, $ch);
            curl_close($ch);

            if ($httpCode >= 200 && $httpCode < 300 && file_exists($item['path']) && filesize($item['path']) > 1024) {
                $downloaded++;
                $kb = round(filesize($item['path']) / 1024);
                echo "  [OK {$downloaded}/{$totalToDownload}] {$item['filename']} ({$kb} KB)\n";
            } else {
                $failed++;
                if (file_exists($item['path'])) {
                    @unlink($item['path']);
                }
                echo "  [Lỗi HTTP {$httpCode}] Không tải được {$item['filename']}: {$err}\n";
            }
        }
    }

    curl_multi_close($mh);
}

// Cập nhật lại crawled_hotels.json với thông tin local_image
foreach ($hotels as &$h) {
    $u = $h['image'] ?? '';
    if (isset($urlMap[$u])) {
        $localFile = $urlMap[$u];
        $h['local_image'] = 'crawled_images/' . $localFile;
        $h['local_path'] = $targetDir . DIRECTORY_SEPARATOR . $localFile;
    }
}
file_put_contents($jsonPath, json_encode($hotels, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

// Tạo liên kết hoặc copy vào public/crawled_images để website load được ngay
if (!is_dir($publicDir)) {
    @mkdir($publicDir, 0777, true);
}

echo "\n=====================================================\n";
echo "🎉 HOÀN TẤT QUÁ TRÌNH TẢI ẢNH!\n";
echo "✅ Đã tải thành công: {$downloaded} ảnh\n";
if ($failed > 0) {
    echo "⚠️ Bị lỗi: {$failed} ảnh\n";
}
echo "📂 Thư mục chứa ảnh: {$targetDir}\n";
echo "=====================================================\n";
