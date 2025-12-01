<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Quotes Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full text-center p-8">
        <div class="mx-auto h-16 w-16 bg-green-500 rounded-full flex items-center justify-center mb-4">
            <i class="fas fa-check text-white text-2xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Berhasil Logout</h2>
        <p class="text-gray-600 mb-6">Anda telah berhasil logout dari sistem.</p>
        
        <div class="space-y-3">
            <a href="/login" class="block w-full bg-indigo-500 hover:bg-indigo-600 text-white py-3 px-4 rounded-md font-medium transition duration-200">
                <i class="fas fa-sign-in-alt mr-2"></i>Login Kembali
            </a>
            <a href="/" class="block w-full bg-gray-500 hover:bg-gray-600 text-white py-3 px-4 rounded-md font-medium transition duration-200">
                <i class="fas fa-home mr-2"></i>Kembali ke Home
            </a>
        </div>
    </div>

    <script>
        // Clear login data dari localStorage
        localStorage.removeItem('adminLoggedIn');
        localStorage.removeItem('loginTime');
    </script>
</body>
</html>