# BUG

### Auth Attempt dengan credential berbeda
- Jangan pakai auth::attemp(), pakai Hash::check() passwordnya aja.
- Pastiin cast, fillable, dll sesuai.
- Kalau primary key beda, set $primaryKey di model User ke kolom tsb.

### Foreign ID bukan id()
- Ganti dari foreignId('xx_id') menjadi foreign('xx_id') dan menambahkan kolom string('xx_id').
- Best practice (sejauh ini) = Tetap ada id() walau ada string('xx_id') sebagai key utama dan pada relasi.

Dari Validator
- Validasi date: 'date_format:H:i'
- Validasi waktu kemarin/besok: 'before:today', 'after:today'

Dari Carbon (bukan validasi)
- Validasi waktu kemarin/besok: ->isPast(),

### Carbon
- Selalu cast jika ada tipe data waktu.

# TOOO BELAJAR
- Serialize laravel
- 