<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property string $nama
 * @property string $foto
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TFactory|null $use_factory
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin withoutTrashed()
 */
	class Admin extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $nama_kelas
 * @property int $tingkat
 * @property string $wali_kelas
 * @property int $isi_kelas
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TFactory|null $use_factory
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswa
 * @property-read int|null $siswa_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereIsiKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereNamaKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereTingkat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereWaliKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas withoutTrashed()
 */
	class Kelas extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property string $nip
 * @property string $nama
 * @property string $no_hp
 * @property string $email
 * @property string $tempat_lahir
 * @property string $tanggal_lahir
 * @property string $jenis_kelamin
 * @property string $agama
 * @property string $jabatan
 * @property string $alamat
 * @property string $foto
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TFactory|null $use_factory
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereAgama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereJabatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereNip($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereNoHp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereTempatLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kepsek withoutTrashed()
 */
	class Kepsek extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property string $nip
 * @property string $nama
 * @property string $no_hp
 * @property string $email
 * @property string $tempat_lahir
 * @property string $tanggal_lahir
 * @property string $jenis_kelamin
 * @property string $agama
 * @property string $alamat
 * @property string $foto
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TFactory|null $use_factory
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereAgama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereNip($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereNoHp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereTempatLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator withoutTrashed()
 */
	class Operator extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int|null $tagihan_id
 * @property int|null $siswa_id
 * @property int|null $wali_id
 * @property int|null $operator_id
 * @property string $kode_pembayaran
 * @property string $metode_pembayaran
 * @property string|null $tujuan
 * @property string $tanggal_bayar
 * @property int $jumlah_bayar
 * @property string|null $bukti_pembayaran
 * @property string|null $keterangan
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TFactory|null $use_factory
 * @property-read \App\Models\Operator|null $operator
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \App\Models\Tagihan|null $tagihan
 * @property-read \App\Models\Wali|null $wali
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereBuktiPembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereJumlahBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereKodePembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereMetodePembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereOperatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereTagihanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereTanggalBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereTujuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereWaliId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran withoutTrashed()
 */
	class Pembayaran extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $nama_bank
 * @property string $pemilik_akun
 * @property int $rekening_akun
 * @property string $foto
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TFactory|null $use_factory
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening whereNamaBank($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening wherePemilikAkun($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening whereRekeningAkun($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rekening withoutTrashed()
 */
	class Rekening extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int|null $kelas_id
 * @property int|null $wali_id
 * @property string $nisn
 * @property string $nama
 * @property string $tempat_lahir
 * @property string $tanggal_lahir
 * @property string $jenis_kelamin
 * @property string $agama
 * @property string $angkatan
 * @property string|null $asal_sekolah
 * @property string $foto
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TFactory|null $use_factory
 * @property-read \App\Models\Kelas|null $kelas
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pembayaran> $pembayaran
 * @property-read int|null $pembayaran_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Tagihan> $tagihan
 * @property-read int|null $tagihan_count
 * @property-read \App\Models\Wali|null $wali
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereAgama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereAngkatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereAsalSekolah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereKelasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereNisn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereTempatLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereWaliId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa withoutTrashed()
 */
	class Siswa extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $angkatan
 * @property string $periode
 * @property int $nominal
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TFactory|null $use_factory
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Tagihan> $tagihan
 * @property-read int|null $tagihan_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp whereAngkatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp whereNominal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp wherePeriode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Spp withoutTrashed()
 */
	class Spp extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int|null $siswa_id
 * @property int|null $spp_id
 * @property int $jumlah_tagihan
 * @property string $bulan
 * @property string $jatuh_tempo
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TFactory|null $use_factory
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pembayaran> $pembayaran
 * @property-read int|null $pembayaran_count
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \App\Models\Spp|null $spp
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan whereBulan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan whereJatuhTempo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan whereJumlahTagihan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan whereSppId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tagihan withoutTrashed()
 */
	class Tagihan extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $role
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Admin|null $admin
 * @property-read \App\Models\TFactory|null $use_factory
 * @property-read \App\Models\Kepsek|null $kepsek
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\Operator|null $operator
 * @property-read \App\Models\Wali|null $wali
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUsername($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutTrashed()
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property int $nik
 * @property string $nama
 * @property string $telepon
 * @property string $jenis_kelamin
 * @property string $agama
 * @property string $pekerjaan
 * @property string $hubungan
 * @property string $alamat
 * @property string $foto
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TFactory|null $use_factory
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pembayaran> $pembayaran
 * @property-read int|null $pembayaran_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswa
 * @property-read int|null $siswa_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereAgama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereHubungan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali wherePekerjaan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereTelepon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wali withoutTrashed()
 */
	class Wali extends \Eloquent {}
}

