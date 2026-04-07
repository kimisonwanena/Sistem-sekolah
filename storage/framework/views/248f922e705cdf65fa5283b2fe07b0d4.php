

<!DOCTYPE html>
<html lang="id">
<head>
    
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMPN KUTIME</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        
        body {
            background: linear-gradient(135deg, #092cc5 0%, rgb(12, 231, 67) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(18, 21, 204, 0.2);
            padding: 40px;
            max-width: 400px;
            width: 100%;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo h2 {
            color: #303138;
            font-weight: bold;
        }
        .logo p {
            color: #202024;
            font-size: 14px;
        }
    </style>
</head>
<body>
    
    <div class="login-card">
        
        <div class="logo">
            <img src="<?php echo e(asset('images/logo.jpg')); ?>" alt="Logo SMPN KUTIME" class="mb-3" style="max-width: 100px; height: auto;">
            <h2>SMPN KUTIME</h2>
            <p>Sistem Informasi Sekolah</p>
        </div>
        
        
        <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
        <?php endif; ?>
        
        
        <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <?php echo e($errors->first()); ?>

        </div>
        <?php endif; ?>
        
        
        
        <form method="POST" action="<?php echo e(route('login.post')); ?>" class="login-form">
            
            <?php echo csrf_field(); ?>
            
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            
            
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        
        
        <div class="text-center mt-3">
            <a href="<?php echo e(route('register.form')); ?>">Belum punya akun? Daftar</a>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/auth/login.blade.php ENDPATH**/ ?>