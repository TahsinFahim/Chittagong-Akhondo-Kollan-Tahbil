<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XYZ Kalyan Tahabil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(90deg, #ebecf1ff, #e9eff1ff);
        }
        .card-shadow {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        .btn-transition {
            transition: all 0.3s ease;
        }
        .btn-transition:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="min-h-screen flex justify-center items-center p-4">
    <div class="bg-white w-full max-w-md rounded-xl p-8 card-shadow">
        <!-- Logo and Heading -->
        <div class="flex justify-center items-center gap-4 mb-8">
            <img class="h-16 w-16 rounded-full border-2 border-[#009270]" src="logo.jpg" alt="Logo">
            <h1 class="text-[#313881] font-bold text-2xl text-center">XYZ Kalyan Tahabil</h1>
        </div>
        
        <!-- Login Options -->
        <div class="flex flex-col gap-6 mb-6">
            <a href="login/admin" class="w-full bg-[#009270] text-white p-4 rounded-xl font-semibold text-lg text-center btn-transition hover:bg-[#007a5e]">
                <i class="fas fa-lock mr-2"></i>Admin Login
            </a>

            <a href="{{ route('login') }}" class="w-full bg-white text-[#009270] border border-[#009270] p-4 rounded-xl font-semibold text-lg text-center btn-transition hover:bg-[#009270] hover:text-white">
                <i class="fas fa-user mr-2"></i>User Login
            </a>
        </div>
        
      
        
        <!-- Footer -->
        <div class="text-center text-gray-500 text-xs pt-4 border-t border-gray-200">
            <p>© 2023 XYZ Kalyan Tahabil. All rights reserved.</p>
        </div>
    </div>
</body>

</html>