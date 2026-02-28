<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AdAnalytics - ROAS Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-blue-900">ROAS Tracker MVP</h1>

        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <form action="{{ route('roas.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="csv_file" class="border p-2 rounded">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Upload CSV</button>
            </form>
        </div>        
    </div>
</body>
</html>