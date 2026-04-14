<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | PerpusGo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background: #f3f4f6; font-family: sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 15px;">

    <div style="width: 100%; max-width: 400px; background: white; padding: 30px; border-radius: 16px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
        <div style="text-align: center; margin-bottom: 20px;">
            <div style="background: #3b82f6; color: white; width: 50px; height: 50px; line-height: 50px; border-radius: 12px; display: inline-block; font-size: 20px;">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2 style="margin: 10px 0 5px 0; color: #1f2937; font-size: 22px;">Daftar Akun</h2>
            <p style="color: #6b7280; font-size: 13px;">Silakan isi data diri untuk Siswa</p>
        </div>

        @if($errors->any())
            <div style="background: #fee2e2; color: #b91c1c; padding: 8px; border-radius: 8px; margin-bottom: 15px; font-size: 12px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 12px;">
                <label style="display: block; margin-bottom: 4px; font-size: 13px; font-weight: 600;">Nama Lengkap</label>
                <input type="text" name="nama" required placeholder="Masukkan nama" style="width: 100%; padding: 10px; border: 1px solid #e5e7eb; border-radius: 8px; box-sizing: border-box; font-size: 13px;">
            </div>

            <div style="display: flex; gap: 10px; margin-bottom: 12px;">
                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 4px; font-size: 13px; font-weight: 600;">NIS</label>
                    <input type="text" name="nis" required placeholder="NIS" style="width: 100%; padding: 10px; border: 1px solid #e5e7eb; border-radius: 8px; box-sizing: border-box; font-size: 13px;">
                </div>
                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 4px; font-size: 13px; font-weight: 600;">Kelas</label>
                    <input type="text" name="kelas" required placeholder="XI RPL 1" style="width: 100%; padding: 10px; border: 1px solid #e5e7eb; border-radius: 8px; box-sizing: border-box; font-size: 13px;">
                </div>
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; margin-bottom: 4px; font-size: 13px; font-weight: 600;">Email Address</label>
                <input type="email" name="email" required placeholder="Masukkan email" style="width: 100%; padding: 10px; border: 1px solid #e5e7eb; border-radius: 8px; box-sizing: border-box; font-size: 13px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; margin-bottom: 4px; font-size: 13px; font-weight: 600;">Nomor HP</label>
                <input type="text" name="no_hp" required placeholder="Contoh: 0812345678" style="width: 100%; padding: 10px; border: 1px solid #e5e7eb; border-radius: 8px; box-sizing: border-box; font-size: 13px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; margin-bottom: 4px; font-size: 13px; font-weight: 600;">Password</label>
                <input type="password" name="password" required placeholder="Min. 6 karakter" style="width: 100%; padding: 10px; border: 1px solid #e5e7eb; border-radius: 8px; box-sizing: border-box; font-size: 13px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 4px; font-size: 13px; font-weight: 600;">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required placeholder="Ulangi password" style="width: 100%; padding: 10px; border: 1px solid #e5e7eb; border-radius: 8px; box-sizing: border-box; font-size: 13px;">
            </div>

            <button type="submit" style="width: 100%; background: #3b82f6; color: white; border: none; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-bottom: 15px; font-size: 14px;">
                Daftar Sekarang
            </button>

            <div style="text-align: center; font-size: 13px; color: #6b7280;">
                Sudah punya akun? <a href="{{ route('login') }}" style="color: #3b82f6; text-decoration: none; font-weight: 600;">Login</a>
            </div>
        </form>
    </div>

</body>
</html>