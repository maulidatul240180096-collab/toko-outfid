# DailySlay Outfit

Project ecommerce sederhana menggunakan Laravel dan MySQL.

## Fitur

* Login & Register
* Dashboard Admin
* CRUD Produk
* Keranjang Belanja
* Checkout COD
* Riwayat Pesanan
* Update Status Pesanan
* Total Pendapatan Admin
* Stok Produk Otomatis Berkurang
* Pencarian Produk
* Filter Kategori
* Upload Gambar Produk

## Teknologi

* Laravel
* PHP
* MySQL
* Blade
* CSS
* JavaScript

## Struktur Database

### users

* id
* name
* email
* password
* role
* created_at
* updated_at

### products

* id
* nama_produk
* harga
* stok
* kategori
* deskripsi
* gambar
* created_at
* updated_at

### orders

* id
* nama
* alamat
* no_hp
* total
* status
* hidden_user
* created_at
* updated_at

### order_items

* id
* order_id
* nama_produk
* harga
* qty
* gambar
* created_at
* updated_at

## Cara Menjalankan Project

### 1. Clone Repository

```bash id="n9b3y4"
git clone https://github.com/USERNAME/REPOSITORY.git
```

### 2. Masuk ke Folder Project

```bash id="s58mjk"
cd nama-project
```

### 3. Install Dependency Laravel

```bash id="j8g6qn"
composer install
```

### 4. Copy File Environment

```bash id="4g8b0e"
cp .env.example .env
```

### 5. Generate Application Key

```bash id="n4n2qp"
php artisan key:generate
```

### 6. Buat Database di phpMyAdmin

Nama database:

```text id="k9z7xf"
toko_outfid
```

### 7. Atur Koneksi Database di File .env

```env id="gfk73y"
DB_DATABASE=toko_outfid
DB_USERNAME=root
DB_PASSWORD=
```

### 8. Jalankan Migration

```bash id="sqx93n"
php artisan migrate
```

### 9. Jalankan Server Laravel

```bash id="p4x1wu"
php artisan serve
```

### 10. Buka Project di Browser

```text id="s4o0lb"
http://127.0.0.1:8000
```

## Pembayaran

Metode pembayaran menggunakan:

* COD (Cash On Delivery)

