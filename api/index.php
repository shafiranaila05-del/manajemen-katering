
<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/auth.php';

header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

$route = (string)($_GET['route'] ?? '');
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

try {
    if ($route === 'login' && $method === 'POST') {
        $data = json_input();
        $username = text_value($data, 'username', 50);
        $password = (string)($data['password'] ?? '');

        if ($password === '' || strlen($password) > 255) {
            json_response(422, [
                'success' => false,
                'message' => 'Password tidak valid.'
            ]);
        }

        $stmt = db()->prepare(
            'SELECT id, username, password_hash, full_name FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            json_response(401, [
                'success' => false,
                'message' => 'Username atau password salah.'
            ]);
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];

        json_response(200, [
            'success' => true,
            'data' => [
                'username' => $user['username'],
                'full_name' => $user['full_name']
            ]
        ]);
    }

    if ($route === 'logout' && $method === 'POST') {
        require_login();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        json_response(200, [
            'success' => true,
            'message' => 'Berhasil logout.'
        ]);
    }

    require_login();

    // Mengambil daftar menu
    if ($route === 'menus' && $method === 'GET') {
        $onlyActive = ($_GET['active'] ?? '') === '1';

        $sql = 'SELECT id, name, category, price, allergens, is_active FROM menus';

        if ($onlyActive) {
            $sql .= ' WHERE is_active = 1';
        }

        $sql .= ' ORDER BY name';

        $rows = db()->query($sql)->fetchAll();

        foreach ($rows as &$row) {
            $row['allergens'] = json_decode(
                (string)$row['allergens'],
                true
            ) ?: [];

            $row['price'] = (float)$row['price'];
            $row['is_active'] = (bool)$row['is_active'];
        }

        json_response(200, [
            'success' => true,
            'data' => $rows
        ]);
    }

    // Menambahkan menu
    if ($route === 'menus' && $method === 'POST') {
        $data = json_input();

        $name = text_value($data, 'name', 150);
        $category = text_value($data, 'category', 20);

        if (!in_array($category, ['nasi_kotak', 'prasmanan', 'kue'], true)) {
            json_response(422, [
                'success' => false,
                'message' => 'Kategori tidak valid.'
            ]);
        }

        $price = decimal_value($data, 'price');
        $allergens = normalize_allergens($data['allergens'] ?? []);

        $stmt = db()->prepare(
            'INSERT INTO menus (name, category, price, allergens, is_active)
             VALUES (?, ?, ?, ?, 1)'
        );

        $stmt->execute([
            $name,
            $category,
            $price,
            json_encode($allergens, JSON_UNESCAPED_UNICODE)
        ]);

        json_response(201, [
            'success' => true,
            'message' => 'Menu berhasil ditambahkan.',
            'data' => [
                'id' => (int)db()->lastInsertId()
            ]
        ]);
    }

    // Mengubah menu
    if ($route === 'menus' && $method === 'PUT') {
        $data = json_input();

        $id = positive_int($data, 'id');
        $name = text_value($data, 'name', 150);
        $category = text_value($data, 'category', 20);

        if (!in_array($category, ['nasi_kotak', 'prasmanan', 'kue'], true)) {
            json_response(422, [
                'success' => false,
                'message' => 'Kategori tidak valid.'
            ]);
        }

        $price = decimal_value($data, 'price');
        $allergens = normalize_allergens($data['allergens'] ?? []);
        $isActive = isset($data['is_active'])
            ? (int)(bool)$data['is_active']
            : 1;

        $stmt = db()->prepare(
            'UPDATE menus
             SET name=?, category=?, price=?, allergens=?, is_active=?
             WHERE id=?'
        );

        $stmt->execute([
            $name,
            $category,
            $price,
            json_encode($allergens, JSON_UNESCAPED_UNICODE),
            $isActive,
            $id
        ]);

        if ($stmt->rowCount() === 0) {
            json_response(404, [
                'success' => false,
                'message' => 'Menu tidak ditemukan.'
            ]);
        }

        json_response(200, [
            'success' => true,
            'message' => 'Menu berhasil diperbarui.'
        ]);
    }

    // Membuat pesanan
    if ($route === 'orders' && $method === 'POST') {
        $data = json_input();

        $customerName = text_value($data, 'customer_name', 150);
        $phone = text_value($data, 'phone', 20);

        if (!preg_match('/^[0-9+ -]{8,20}$/', $phone)) {
            json_response(422, [
                'success' => false,
                'message' => 'Nomor HP tidak valid.'
            ]);
        }

        $eventDate = text_value($data, 'event_date', 10);

        if (!valid_date($eventDate)) {
            json_response(422, [
                'success' => false,
                'message' => 'Tanggal acara tidak valid.'
            ]);
        }

        $address = text_value($data, 'delivery_address', 1000);
        $items = $data['items'] ?? [];

        if (!is_array($items) || count($items) === 0) {
            json_response(422, [
                'success' => false,
                'message' => 'Minimal satu menu harus dipilih.'
            ]);
        }

        $pdo = db();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO orders
                 (customer_name, phone, event_date, delivery_address, status, created_by)
                 VALUES (?, ?, ?, ?, "baru", ?)'
            );

            $stmt->execute([
                $customerName,
                $phone,
                $eventDate,
                $address,
                current_user_id()
            ]);

            $orderId = (int)$pdo->lastInsertId();

            $itemStmt = $pdo->prepare(
                'INSERT INTO order_items
                 (order_id, menu_id, menu_name_snapshot, unit_price_snapshot, quantity)
                 VALUES (?, ?, ?, ?, ?)'
            );

            foreach ($items as $item) {
                $menuId = positive_int($item, 'menu_id');
                $quantity = positive_int($item, 'quantity');

                $menuStmt = $pdo->prepare(
                    'SELECT id, name, price
                     FROM menus
                     WHERE id=? AND is_active=1'
                );

                $menuStmt->execute([$menuId]);
                $menu = $menuStmt->fetch();

                if (!$menu) {
                    throw new InvalidArgumentException(
                        'Menu aktif tidak ditemukan.'
                    );
                }

                $itemStmt->execute([
                    $orderId,
                    $menuId,
                    $menu['name'],
                    $menu['price'],
                    $quantity
                ]);
            }

            $pdo->commit();

            json_response(201, [
                'success' => true,
                'message' => 'Pesanan berhasil dibuat.',
                'data' => ['id' => $orderId]
            ]);
        } catch (Throwable $e) {
            $pdo->rollBack();

            if ($e instanceof InvalidArgumentException) {
                json_response(422, [
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
            }

            throw $e;
        }
    }

    // Mengambil daftar pesanan
    if ($route === 'orders' && $method === 'GET') {
        $sql = 'SELECT
            o.id,
            o.customer_name,
            o.phone,
            o.event_date,
            o.delivery_address,
            o.status,
            o.created_at,
            JSON_ARRAYAGG(
                JSON_OBJECT(
                    "menu_id", oi.menu_id,
                    "name", oi.menu_name_snapshot,
                    "price", oi.unit_price_snapshot,
                    "quantity", oi.quantity
                )
            ) AS items
            FROM orders o
            JOIN order_items oi ON oi.order_id=o.id
            GROUP BY o.id
            ORDER BY o.event_date ASC, o.created_at DESC';

        $rows = db()->query($sql)->fetchAll();

        foreach ($rows as &$row) {
            $row['items'] = json_decode(
                (string)$row['items'],
                true
            ) ?: [];
        }

        json_response(200, [
            'success' => true,
            'data' => $rows
        ]);
    }

    // Mengubah status pesanan
    if ($route === 'orders/status' && $method === 'PUT') {
        $data = json_input();

        $id = positive_int($data, 'id');
        $status = text_value($data, 'status', 20);

        if (!in_array($status, ['baru', 'dimasak', 'dikirim', 'batal'], true)) {
            json_response(422, [
                'success' => false,
                'message' => 'Status pesanan tidak valid.'
            ]);
        }

        $stmt = db()->prepare(
            'UPDATE orders SET status=? WHERE id=?'
        );

        $stmt->execute([$status, $id]);

        if ($stmt->rowCount() === 0) {
            json_response(404, [
                'success' => false,
                'message' => 'Pesanan tidak ditemukan.'
            ]);
        }

        json_response(200, [
            'success' => true,
            'message' => 'Status pesanan berhasil diubah.'
        ]);
    }

    // Daftar pekerjaan dapur
    if ($route === 'kitchen' && $method === 'GET') {
        $sql = 'SELECT
            o.id,
            o.customer_name,
            o.phone,
            o.event_date,
            o.delivery_address,
            o.status,
            JSON_ARRAYAGG(
                JSON_OBJECT(
                    "name", oi.menu_name_snapshot,
                    "quantity", oi.quantity
                )
            ) AS items
            FROM orders o
            JOIN order_items oi ON oi.order_id=o.id
            WHERE o.status NOT IN ("dikirim", "batal")
            GROUP BY o.id
            ORDER BY o.event_date ASC';

        $rows = db()->query($sql)->fetchAll();

        foreach ($rows as &$row) {
            $row['items'] = json_decode(
                (string)$row['items'],
                true
            ) ?: [];
        }

        json_response(200, [
            'success' => true,
            'data' => $rows
        ]);
    }

    // Riwayat pemesan berdasarkan nomor HP
    if ($route === 'history' && $method === 'GET') {
        $phone = trim((string)($_GET['phone'] ?? ''));

        if ($phone === '' || strlen($phone) > 20) {
            json_response(422, [
                'success' => false,
                'message' => 'Nomor HP tidak valid.'
            ]);
        }

        $stmt = db()->prepare(
            'SELECT
                o.id,
                o.customer_name,
                o.phone,
                o.event_date,
                o.status,
                JSON_ARRAYAGG(
                    JSON_OBJECT(
                        "name", oi.menu_name_snapshot,
                        "quantity", oi.quantity
                    )
                ) AS items
             FROM orders o
             JOIN order_items oi ON oi.order_id=o.id
             WHERE o.phone=?
             GROUP BY o.id
             ORDER BY o.event_date DESC'
        );

        $stmt->execute([$phone]);
        $rows = $stmt->fetchAll();

        foreach ($rows as &$row) {
            $row['items'] = json_decode(
                (string)$row['items'],
                true
            ) ?: [];
        }

        json_response(200, [
            'success' => true,
            'data' => $rows
        ]);
    }

    // Data ringkasan dashboard
    if ($route === 'dashboard' && $method === 'GET') {
        $counts = db()->query(
            'SELECT
                (SELECT COUNT(*) FROM orders) AS orders_total,
                (SELECT COUNT(*) FROM orders WHERE status="baru") AS orders_new,
                (SELECT COUNT(*) FROM orders WHERE status="dimasak") AS orders_cooking,
                (SELECT COUNT(*) FROM orders WHERE status="dikirim") AS orders_sent,
                (SELECT COUNT(*) FROM menus WHERE is_active=1) AS menus_active'
        )->fetch();

        json_response(200, [
            'success' => true,
            'data' => $counts
        ]);
    }

    // Rekomendasi menu menggunakan AI OmniRoute
    if ($route === 'ai/recommend' && $method === 'POST') {
        $data = json_input();

        $description = text_value($data, 'description', 1000);
        $people = positive_int($data, 'people');
        $allergies = normalize_allergens($data['allergies'] ?? []);

        if (OMNI_API_KEY === '' || OMNI_MODEL === '') {
            json_response(503, [
                'success' => false,
                'message' => 'Konfigurasi OmniRoute belum diisi oleh administrator.'
            ]);
        }

        $stmt = db()->query(
            'SELECT id, name, category, price, allergens
             FROM menus
             WHERE is_active=1'
        );

        $available = $stmt->fetchAll();

        foreach ($available as &$menu) {
            $menu['allergens'] = json_decode(
                (string)$menu['allergens'],
                true
            ) ?: [];
        }

        $eligible = array_values(
            array_filter($available, static function ($menu) use ($allergies): bool {
                return count(
                    array_intersect($menu['allergens'], $allergies)
                ) === 0;
            })
        );

        if (!$eligible) {
            json_response(422, [
                'success' => false,
                'message' => 'Tidak ada menu aktif yang aman untuk alergi tersebut.'
            ]);
        }

        $prompt = 'Berikan rekomendasi menu dalam JSON dengan struktur '
            . '{"recommendations":[{"menu_id":number,"reason":string}]}. '
            . 'Pilih hanya menu dari daftar. Jangan menyebut menu lain. '
            . 'Deskripsi acara: ' . $description
            . '. Jumlah orang: ' . $people
            . '. Alergi: ' . implode(', ', $allergies ?: ['tidak ada'])
            . '. Menu tersedia: '
            . json_encode($eligible, JSON_UNESCAPED_UNICODE);

        $ch = curl_init(OMNI_API_URL);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . OMNI_API_KEY
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'model' => OMNI_MODEL,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Anda adalah asisten katering. Jawab hanya JSON valid.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.2
            ], JSON_UNESCAPED_UNICODE),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_CONNECTTIMEOUT => 5
        ]);

        $response = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        curl_close($ch);

        if ($response === false) {
            json_response(504, [
                'success' => false,
                'message' => 'OmniRoute tidak dapat dihubungi: ' . $curlError
            ]);
        }

        // Memeriksa respons error OmniRoute
        if ($httpCode < 200 || $httpCode >= 300) {
            $result = json_decode((string)$response, true);
            $errorDetail = '';

            if (isset($result['error'])) {
                $errorDetail = is_array($result['error'])
                    ? ($result['error']['message'] ?? json_encode($result['error']))
                    : $result['error'];
            } elseif (isset($result['message'])) {
                $errorDetail = $result['message'];
            } else {
                $errorDetail = 'HTTP Status: ' . $httpCode;
            }

            json_response(502, [
                'success' => false,
                'message' => 'OmniRoute error: ' . $errorDetail
            ]);
        }

        $decoded = json_decode($response, true);
        $content = $decoded['choices'][0]['message']['content'] ?? '';
        $aiData = json_decode((string)$content, true);

        if (
            !is_array($aiData)
            || !isset($aiData['recommendations'])
            || !is_array($aiData['recommendations'])
        ) {
            json_response(502, [
                'success' => false,
                'message' => 'Respons AI tidak valid.'
            ]);
        }

        $eligibleById = [];

        foreach ($eligible as $menu) {
            $eligibleById[(int)$menu['id']] = $menu;
        }

        $validated = [];

        foreach ($aiData['recommendations'] as $recommendation) {
            $id = (int)($recommendation['menu_id'] ?? 0);

            if (isset($eligibleById[$id])) {
                $validated[] = [
                    'menu_id' => $id,
                    'name' => $eligibleById[$id]['name'],
                    'category' => $eligibleById[$id]['category'],
                    'price' => (float)$eligibleById[$id]['price'],
                    'reason' => mb_substr(
                        trim((string)($recommendation['reason'] ?? 'Rekomendasi untuk acara Anda.')),
                        0,
                        300
                    )
                ];
            }
        }

        if (!$validated) {
            json_response(502, [
                'success' => false,
                'message' => 'AI tidak memberikan menu yang valid.'
            ]);
        }

        json_response(200, [
            'success' => true,
            'data' => $validated
        ]);
    }

    json_response(404, [
        'success' => false,
        'message' => 'Endpoint tidak ditemukan.'
    ]);

} catch (Throwable $e) {
    error_log('API error: ' . $e->getMessage());

    json_response(500, [
        'success' => false,
        'message' => 'Terjadi kesalahan server.'
    ]);
}
