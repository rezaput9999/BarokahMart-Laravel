# Barokah Mart - berkas Laravel (v2)
Salin isi folder ini ke proyek Laravel (Breeze Blade), timpa semua berkas yang sama
(termasuk app/Models/User.php, RegisteredUserController.php, routes/web.php).
Satu-satunya edit manual: daftarkan alias middleware 'admin' di bootstrap/app.php (lihat chat).
Lalu: php artisan migrate --seed, php artisan storage:link, npm run dev, php artisan serve.
Admin awal: admin@barokahmart.test / password (ganti segera).
