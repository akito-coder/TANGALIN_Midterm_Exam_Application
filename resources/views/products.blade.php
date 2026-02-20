<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wein's Cafe Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-extrabold text-orange-600 mb-4 tracking-tight">Wein's Cafe</h1>
            <p class="text-gray-500 text-lg font-medium uppercase tracking-widest">Official Menu Catalog</p>
        </div>

        <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-orange-500">
                    <tr>
                        <th scope="col" class="px-6 py-5 text-left text-sm font-bold text-white uppercase tracking-wider">Item Name</th>
                        <th scope="col" class="px-6 py-5 text-left text-sm font-bold text-white uppercase tracking-wider">Category</th>
                        <th scope="col" class="px-6 py-5 text-left text-sm font-bold text-white uppercase tracking-wider">Price</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($products as $product)
                        <tr class="hover:bg-orange-50 transition duration-200 ease-in-out">
                            <td class="px-6 py-4 whitespace-nowrap text-base font-semibold text-gray-900">
                                {{ $product['name'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-orange-100 text-orange-800 uppercase tracking-wide">
                                    {{ $product['category'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-base text-gray-900 font-bold">
                                PHP {{ number_format($product['price'], 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-10 text-center text-gray-400 text-sm">
            <p>&copy; 2026 Wein's Cafe. All rights reserved.</p>
        </div>

    </div>
</body>
</html>