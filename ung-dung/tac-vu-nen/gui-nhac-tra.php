<?php
declare(strict_types=1);

/**
 * Mỗi ngày gửi email nhắc các phiếu mượn quá hạn.
 * Chạy 1 lần/ngày bằng Task Scheduler hoặc cron, giống huy-dat-cho-qua-han.php.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require dirname(__DIR__) . '/loi/khoi-dong.php';

$ds = ChucNang\TongQuan\MoHinh::phieuQuaHan();
$thanhCong = 0;
$thatBai = 0;

foreach ($ds as $phieu) {
    if (ChucNang\TongQuan\GuiEmail::nhacTraSach($phieu['id'])) {
        $thanhCong++;
    } else {
        $thatBai++;
        echo "Không gửi được: PM-{$phieu['id']} ({$phieu['email']})\n";
    }
}

echo date('Y-m-d H:i:s') . " — quá hạn: " . count($ds) . ", gửi được: {$thanhCong}, lỗi: {$thatBai}\n";