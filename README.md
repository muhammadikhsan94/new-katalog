## Feature

Aplikasi ini menyediakan fitur sebagai berikut:


| Feature                                                        | Customer | Admin  |
| -------------------------------------------------------------- | :-: | :-: |
| Home (Halaman utama untuk menampilkan barang, promo, dll)      | ✅ | ✅ |
| Login & Register                                               | ✅ | ✅ |
| Wishlist                                                       | ✅ | ❌ |
| Cart                                                           | ✅ | ❌ |
| History Order                                                  | ✅ | ❌ |
| Profile                                                        | ✅ | ❌ |
| Panel Products                                                 | ❌ | ✅ |
| Panel User                                                     | ❌ | ✅ |
| Panel Orders (Menerima / menolak orderan dari pelanggan)       | ❌ | ✅ |

## Development

```bash
git clone https://github.com/muhammadikhsan94/new-katalog.git
cd new-katalog
``` 

```bash
composer upgrade
npm install
```     

Don't forget to create .env ❗


```bash
php artisan key:generate
```     

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```     

```bash
npm run dev
```     
