<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-400 flex items-center justify-center min-h-screen">

    <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-3xl">
        <div class="flex justify-between items-center mb-6">
            <span class="text-green-700 font-semibold">✅ Almost there, Prasad!</span>
        </div>

        <!-- Success Message -->
        <div class="text-center">
            <h2 class="text-2xl font-bold text-gray-800">Payment successful</h2>
            <p class="text-gray-600 mt-2">Thank you very much for choosing this website and using it for sales.</p>
            
            <!-- Progress Bar -->
            <div class="mt-6">
                <div class="flex justify-between text-sm text-gray-500">
                    <span class="text-green-600 font-semibold">✔ Sites selected</span>
                    <span class="text-green-600 font-semibold">✔ Payment received</span>
                    <span>⚪ Processing report</span>
                </div>
                <div class="mt-2 w-full h-2 bg-gray-300 rounded-full relative">
                    <div class="absolute bg-green-500 h-2 w-2/3 rounded-full"></div>
                </div>
            </div>

            <!-- Confetti Animation (SVG) -->
            <div class="relative mt-8">
                <img src="https://cdn-icons-png.flaticon.com/512/4149/4149723.png" alt="Success" class="w-36 mx-auto">
                <div class="absolute inset-0 flex justify-center">
                    <span class="animate-bounce text-green-600 text-3xl">🎉</span>
                </div>
            </div>

            <!-- Buttons -->
            <div class="mt-6 flex justify-center space-x-4">
               <a href="vp.php"><button class="bg-green-600 text-white px-5 py-2 rounded-lg shadow hover:bg-green-700">Back Home</button></a> 
            </div>
        </div>
    </div>

</body>
</html>
