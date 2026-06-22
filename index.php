<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรแกรมคำนวณปริมาตรทรงสี่เหลี่ยม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-slate-100">
        <div class="text-center mb-6">
            <span class="text-sm text-blue-600 font-semibold uppercase tracking-wider">งานที่ 2 • BIT.2/3 • เลขที่ 44</span>
            <h1 class="text-2xl font-bold text-slate-800 mt-1">โปรแกรมคำนวณปริมาตรทรงสี่เหลี่ยม</h1>
            <p class="text-slate-400 text-sm mt-1">กรอกข้อมูลให้ครบถ้วนเพื่อคำนวณผลลัพธ์</p>
        </div>

        <form action="result.php" method="post" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ความกว้าง</label>
                <input type="number" step="any" name="width" required
                       class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" 
                       placeholder="ระบุความกว้าง">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ความยาว</label>
                <input type="number" step="any" name="wide" required
                       class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" 
                       placeholder="ระบุความยาว">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">ความสูง</label>
                <input type="number" step="any" name="height" required
                       class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" 
                       placeholder="ระบุความสูง">
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg shadow-lg shadow-blue-200 transition duration-200 mt-6">
                คำนวณปริมาตร
            </button>
        </form>
    </div>

</body>
</html>