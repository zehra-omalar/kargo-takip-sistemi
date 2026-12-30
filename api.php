<?php
/**
 * Zeoma Express - Kargo Takip ve Yönetim REST API Dosyası
 * Kargo listeleme, oluşturma, durum güncelleme, silme ve kullanıcı girişi işlemlerini MySQL üzerinde yürütür.
 */

declare(strict_types=1);

date_default_timezone_set('Europe/Istanbul');
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';

/**
 * JSON yanıt döndürüp betiği sonlandıran yardımcı fonksiyon
 */
function sendJson(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * İstek gövdesindeki (request body) JSON verisini dizi olarak okur
 */
function readJsonBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

/**
 * Veritabanındaki tüm kargoları hareket geçmişleriyle birlikte ön yüzün beklediği formatta getirir
 */
function fetchAllShipments(PDO $pdo): array
{
    $rows = $pdo->query("
        SELECT `id`, `tracking_no`, `sender`, `receiver`, `origin`, `destination`,
               `current_hub`, `status`, `category`, `weight`, `eta`, `step_index`
        FROM `shipments`
        ORDER BY `created_at` DESC, `id` DESC
    ")->fetchAll();

    if (empty($rows)) {
        return [];
    }

    $historyRows = $pdo->query("
        SELECT `shipment_id`, `event_date`, `description`
        FROM `shipment_history`
        ORDER BY `sort_order` ASC, `id` ASC
    ")->fetchAll();

    $historyByShipment = [];
    foreach ($historyRows as $h) {
        $sid = (int) $h['shipment_id'];
        $historyByShipment[$sid][] = [
            'date' => $h['event_date'],
            'text' => $h['description'],
        ];
    }

    $result = [];
    foreach ($rows as $r) {
        $sid = (int) $r['id'];
        $result[] = [
            'trackingNo'  => $r['tracking_no'],
            'sender'      => $r['sender'],
            'receiver'    => $r['receiver'],
            'origin'      => $r['origin'],
            'destination' => $r['destination'],
            'currentHub'  => $r['current_hub'],
            'status'      => $r['status'],
            'category'    => $r['category'],
            'weight'      => $r['weight'],
            'eta'         => $r['eta'],
            'stepIndex'   => (int) $r['step_index'],
            'history'     => $historyByShipment[$sid] ?? [],
        ];
    }

    return $result;
}

try {
    $pdo = getDBConnection();
    $action = $_GET['action'] ?? 'list';

    switch ($action) {
        // 1. Tüm kargoları ve hareket geçmişlerini listele
        case 'list':
            sendJson([
                'success'   => true,
                'shipments' => fetchAllShipments($pdo),
            ]);
            break;

        // 2. Aktif oturum kontrolü
        case 'session':
            sendJson([
                'success'  => true,
                'loggedIn' => !empty($_SESSION['zeoma_user']),
                'username' => $_SESSION['zeoma_user'] ?? '',
            ]);
            break;

        // 3. Kullanıcı girişi doğrulama (users tablosu üzerinden)
        case 'login':
            $body = readJsonBody();
            $username = trim((string) ($body['username'] ?? ''));
            $password = trim((string) ($body['password'] ?? ''));

            if ($username === '' || $password === '') {
                sendJson(['success' => false, 'message' => 'Lütfen kullanıcı adı ve şifre girin.'], 400);
            }

            $stmt = $pdo->prepare("SELECT `id`, `username`, `password`, `role` FROM `users` WHERE `username` = :u LIMIT 1");
            $stmt->execute([':u' => $username]);
            $user = $stmt->fetch();

            $isValid = false;
            if ($user) {
                $storedPassword = (string) $user['password'];
                $isValid = password_verify($password, $storedPassword) || hash_equals($storedPassword, $password);
            }

            if (!$isValid) {
                sendJson([
                    'success' => false,
                    'message' => 'Kullanıcı adı veya şifre hatalı. (Örnek: zeoma / 1234)',
                ], 401);
            }

            $_SESSION['zeoma_user'] = $user['username'];
            sendJson([
                'success'  => true,
                'username' => $user['username'],
                'role'     => $user['role'],
            ]);
            break;

        // 4. Oturum kapatma
        case 'logout':
            unset($_SESSION['zeoma_user']);
            session_destroy();
            sendJson(['success' => true]);
            break;

        // 5. Yeni kargo kaydı oluşturma
        case 'create':
            $body = readJsonBody();
            $rawTracking = trim((string) ($body['trackingNo'] ?? ''));
            $trackingNo  = function_exists('mb_strtoupper') ? mb_strtoupper($rawTracking, 'UTF-8') : strtoupper($rawTracking);
            $sender      = trim((string) ($body['sender'] ?? ''));
            $receiver    = trim((string) ($body['receiver'] ?? ''));
            $origin      = trim((string) ($body['origin'] ?? ''));
            $destination = trim((string) ($body['destination'] ?? ''));
            $category    = trim((string) ($body['category'] ?? 'Standart Paket'));
            $weight      = trim((string) ($body['weight'] ?? '1.5 kg'));
            $eta         = trim((string) ($body['eta'] ?? '2 İş Günü'));

            if ($trackingNo === '' || $sender === '' || $receiver === '' || $origin === '' || $destination === '') {
                sendJson(['success' => false, 'message' => 'Lütfen tüm zorunlu kargo alanlarını doldurun.'], 400);
            }

            // Aynı takip numarası kayıtlı mı kontrol et
            $chk = $pdo->prepare("SELECT COUNT(*) FROM `shipments` WHERE UPPER(`tracking_no`) = :t");
            $chk->execute([':t' => $trackingNo]);
            if ((int) $chk->fetchColumn() > 0) {
                sendJson([
                    'success' => false,
                    'message' => '"' . $trackingNo . '" takip numarası zaten kayıtlı.',
                ], 409);
            }

            $pdo->beginTransaction();
            try {
                $ins = $pdo->prepare("
                    INSERT INTO `shipments`
                        (`tracking_no`, `sender`, `receiver`, `origin`, `destination`, `current_hub`, `status`, `category`, `weight`, `eta`, `step_index`, `created_at`)
                    VALUES
                        (:tracking_no, :sender, :receiver, :origin, :destination, :current_hub, 'Hazırlanıyor', :category, :weight, :eta, 1, NOW())
                ");
                $ins->execute([
                    ':tracking_no' => $trackingNo,
                    ':sender'      => $sender,
                    ':receiver'    => $receiver,
                    ':origin'      => $origin,
                    ':destination' => $destination,
                    ':current_hub' => $origin . ' Hazırlık',
                    ':category'    => $category,
                    ':weight'      => $weight,
                    ':eta'         => $eta,
                ]);

                $newId = (int) $pdo->lastInsertId();
                $insHist = $pdo->prepare("
                    INSERT INTO `shipment_history` (`shipment_id`, `event_date`, `description`, `sort_order`)
                    VALUES (:sid, :dt, :dsc, 1)
                ");
                $insHist->execute([
                    ':sid' => $newId,
                    ':dt'  => date('d.m.Y H:i:s'),
                    ':dsc' => 'Yeni kargo kaydı oluşturuldu.',
                ]);

                $pdo->commit();
            } catch (Throwable $txErr) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $txErr;
            }

            sendJson([
                'success'   => true,
                'message'   => '"' . $trackingNo . '" takip numaralı kargo başarıyla eklendi.',
                'shipments' => fetchAllShipments($pdo),
            ], 201);
            break;

        // 6. Kargo durumunu sıradaki aşamaya güncelleme (Hazırlanıyor -> Dağıtımda -> Teslim Edildi)
        case 'update_status':
            $body = readJsonBody();
            $trackingNo = trim((string) ($body['trackingNo'] ?? ''));

            $stmt = $pdo->prepare("SELECT * FROM `shipments` WHERE `tracking_no` = :t LIMIT 1");
            $stmt->execute([':t' => $trackingNo]);
            $item = $stmt->fetch();

            if (!$item) {
                sendJson(['success' => false, 'message' => 'Güncellenecek kargo kaydı bulunamadı.'], 404);
            }

            $order = ['Hazırlanıyor', 'Dağıtımda', 'Teslim Edildi'];
            $curIdx = array_search($item['status'], $order, true);
            $nextIdx = ($curIdx === false) ? 0 : (($curIdx + 1) % count($order));
            $nextStatus = $order[$nextIdx];
            $nextStepIndex = $nextIdx + 1;
            $nextEta = $item['eta'];

            if ($nextStatus === 'Teslim Edildi') {
                $nextEta = 'Teslim Edildi';
                $nextHub = $item['destination'] . ' (Teslim Edildi)';
            } elseif ($nextStatus === 'Dağıtımda') {
                if ($nextEta === 'Teslim Edildi') {
                    $nextEta = 'Bugün 17:00';
                }
                $nextHub = $item['destination'] . ' Dağıtım Hattı';
            } else {
                if ($nextEta === 'Teslim Edildi') {
                    $nextEta = '2 İş Günü';
                }
                $nextHub = $item['origin'] . ' Hazırlık';
            }

            $pdo->beginTransaction();
            try {
                $upd = $pdo->prepare("
                    UPDATE `shipments`
                    SET `status` = :status,
                        `step_index` = :step_index,
                        `eta` = :eta,
                        `current_hub` = :current_hub
                    WHERE `id` = :id
                ");
                $upd->execute([
                    ':status'      => $nextStatus,
                    ':step_index'  => $nextStepIndex,
                    ':eta'         => $nextEta,
                    ':current_hub' => $nextHub,
                    ':id'          => (int) $item['id'],
                ]);

                // Yeni hareket kaydını listenin en üstünde görünecek şekilde ekle
                $minSortStmt = $pdo->prepare("SELECT COALESCE(MIN(`sort_order`), 1) - 1 FROM `shipment_history` WHERE `shipment_id` = :sid");
                $minSortStmt->execute([':sid' => (int) $item['id']]);
                $nextSortOrder = (int) $minSortStmt->fetchColumn();

                $insHist = $pdo->prepare("
                    INSERT INTO `shipment_history` (`shipment_id`, `event_date`, `description`, `sort_order`)
                    VALUES (:sid, :dt, :dsc, :so)
                ");
                $insHist->execute([
                    ':sid' => (int) $item['id'],
                    ':dt'  => date('d.m.Y H:i:s'),
                    ':dsc' => 'Durum "' . $nextStatus . '" olarak güncellendi.',
                    ':so'  => $nextSortOrder,
                ]);

                $pdo->commit();
            } catch (Throwable $txErr) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $txErr;
            }

            sendJson([
                'success'   => true,
                'shipments' => fetchAllShipments($pdo),
            ]);
            break;

        // 7. Kargo kaydını silme (ON DELETE CASCADE ile geçmişi de temizlenir)
        case 'delete':
            $body = readJsonBody();
            $trackingNo = trim((string) ($body['trackingNo'] ?? ''));

            $del = $pdo->prepare("DELETE FROM `shipments` WHERE `tracking_no` = :t");
            $del->execute([':t' => $trackingNo]);

            sendJson([
                'success'   => true,
                'shipments' => fetchAllShipments($pdo),
            ]);
            break;

        default:
            sendJson(['success' => false, 'message' => 'Geçersiz API isteği.'], 400);
    }
} catch (Throwable $e) {
    sendJson([
        'success' => false,
        'message' => $e->getMessage(),
    ], 500);
}
