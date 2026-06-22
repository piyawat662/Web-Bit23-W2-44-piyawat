<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณปริมาตรทรงสี่เหลี่ยม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-slate-100 text-center">
        
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-emerald-100 mb-4">
            <svg class="h-8 w-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>

        <span class="text-sm text-blue-600 font-semibold uppercase tracking-wider">งานที่ 2 • BIT.2/3 • เลขที่ 44</span>
        <h1 class="text-2xl font-bold text-slate-800 mt-1 mb-6">ผลการคำนวณปริมาตร</h1>

        <div class="bg-slate-50 rounded-xl p-5 text-left space-y-3 mb-6 border border-slate-100">
            <?php
                // รับค่าจากฟอร์ม
                $width = isset($_POST["width"]) ? floatval($_POST["width"]) : 0;
                $wide = isset($_POST["wide"]) ? floatval($_POST["wide"]) : 0;
                $height = isset($_POST["height"]) ? floatval($_POST["height"]) : 0;

                // คำนวณปริมาตร
                $total = $width * $wide * $height;
            ?>

            <div class="flex justify-between text-sm text-slate-600">
                <span>ความกว้าง :</span>
                <span class="font-semibold text-slate-800"><?php echo number_format($width, 2); ?></span>
            </div>
            <div class="flex justify-between text-sm text-slate-600">
                <span>ความยาว :</span>
                <span class="font-semibold text-slate-800"><?php echo number_format($wide, 2); ?></span>
            </div>
            <div class="flex justify-between text-sm text-slate-600">
                <span>ความสูง :</span>
                <span class="font-semibold text-slate-800"><?php echo number_format($height, 2); ?></span>
            </div>

            <hr class="border-slate-200 my-3">

            <div class="flex justify-between items-center pt-1">
                <span class="text-base font-bold text-slate-700">ปริมาตรทรงสี่เหลี่ยม:</span>
                <span class="text-3xl font-extrabold text-blue-600">
                    <?php echo number_format($total, 2); ?>
                </span>
            </div>
        </div>

        <a href="index.php" 
           class="block w-full bg-slate-800 hover:bg-slate-950 text-white font-semibold py-3 px-4 rounded-lg shadow-md transition duration-200 text-center">
            กลับหน้าแรก
        </a>

    </div>

</body>
</html>