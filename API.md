# Dokumentasi REST API

Base URL lokal:

`http://localhost/katering/api/index.php`

Semua endpoint selain login menggunakan session PHP dari login yang sama. Response berbentuk JSON.

## POST login

URL: `?route=login`

Request:

```json
{"username":"admin","password":"admin123"}
```

Response sukses:

```json
{"success":true,"data":{"username":"admin","full_name":"Administrator"}}
```

## POST logout

URL: `?route=logout`

Request: body kosong.

Response:

```json
{"success":true,"message":"Berhasil logout."}
```

## GET melihat menu

URL: `?route=menus`

Tambahkan `&active=1` untuk hanya menu aktif.

Response:

```json
{"success":true,"data":[{"id":1,"name":"Nasi Kotak Ayam Bakar","category":"nasi_kotak","price":25000,"allergens":["kacang"],"is_active":true}]}
```

## POST menambah menu

URL: `?route=menus`

Request:

```json
{"name":"Paket Nasi Ayam","category":"nasi_kotak","price":28000,"allergens":["kacang","telur"]}
```

Response:

```json
{"success":true,"message":"Menu berhasil ditambahkan.","data":{"id":4}}
```

## PUT mengubah menu

URL: `?route=menus`

Request:

```json
{"id":1,"name":"Nasi Kotak Ayam","category":"nasi_kotak","price":26000,"allergens":["kacang"],"is_active":0}
```

Response:

```json
{"success":true,"message":"Menu berhasil diperbarui."}
```

## POST membuat pesanan

URL: `?route=orders`

Request:

```json
{
  "customer_name":"Budi",
  "phone":"081234567890",
  "event_date":"2026-12-31",
  "delivery_address":"Jl. Contoh No. 1",
  "items":[{"menu_id":1,"quantity":50},{"menu_id":3,"quantity":20}]
}
```

Response:

```json
{"success":true,"message":"Pesanan berhasil dibuat.","data":{"id":1}}
```

## GET melihat pesanan

URL: `?route=orders`

Response berisi pesanan beserta detail menu dan snapshot harga.

## PUT mengubah status pesanan

URL: `?route=orders/status`

Request:

```json
{"id":1,"status":"dimasak"}
```

Status yang valid: `baru`, `dimasak`, `dikirim`, `batal`.

## GET daftar kerja dapur

URL: `?route=kitchen`

Menampilkan pesanan berstatus selain `dikirim` dan `batal`, diurutkan tanggal acara terdekat.

## GET riwayat pemesan

URL: `?route=history&phone=081234567890`

Mengembalikan semua pesanan dengan nomor HP tersebut.

## POST rekomendasi AI

URL: `?route=ai/recommend`

Request:

```json
{"description":"Acara ulang tahun kantor","people":80,"allergies":["udang","kacang"]}
```

Response:

```json
{"success":true,"data":[{"menu_id":2,"name":"Prasmanan Rendang","category":"prasmanan","price":45000,"reason":"Cocok untuk acara kantor."}]}
```

Menu yang direkomendasikan sudah divalidasi PHP terhadap menu aktif dan alergen pengguna.

## GET ringkasan dashboard

URL: `?route=dashboard`

Response berisi jumlah pesanan berdasarkan status dan jumlah menu aktif.

## Error umum

Contoh:

```json
{"success":false,"message":"Silakan login terlebih dahulu."}
```

Kode HTTP yang digunakan antara lain 400, 401, 422, 502, 503, 504, dan 500.
