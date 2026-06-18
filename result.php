<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณ</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            max-width: 450px;
            width: 100%;
            text-align: center;
        }

        h1 {
            font-size: 1.4rem;
            color: #333;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        hr {
            border: 0;
            height: 1px;
            background: #eee;
            margin-bottom: 25px;
        }

        .result-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            text-align: left;
        }

        .result-box p {
            margin: 10px 0;
            color: #4a5568;
            font-size: 1rem;
        }

        .result-box strong {
            color: #1a202c;
        }

        .result-highlight {
            font-size: 1.3rem !important;
            font-weight: bold;
            color: #2b6cb0 !important; /* สีน้ำเงินสวยงามสบายตา */
            border-top: 1px dashed #e2e8f0;
            padding-top: 10px;
            margin-top: 10px;
        }

        .btn-back {
            display: inline-block;
            width: 100%;
            background-color: #4a90e2;
            color: white;
            text-decoration: none;
            padding: 12px;
            font-size: 1rem;
            font-weight: bold;
            border-radius: 8px;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .btn-back:hover {
            background-color: #357abd;
        }

        .btn-back:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>

    <div class="card">
        <h1>ผลการแปลงหน่วย</h1>
        <div class="subtitle">มีชัย BIT2.2/4 เลขที่ 36 🤓👆🏿</div>
        <hr>

        <div class="result-box">
            <?php
            if (isset($_POST['M']) && $_POST['M'] !== '') {
                // รับค่าและแปลงเป็นทศนิยม
                $meters = floatval($_POST['M']); 
                
                // คำนวณตามสูตร m ÷ 0.3048
                $feet = $meters / 0.3048;

                // แสดงผลลัพธ์
                echo "<p>📏 ค่าที่กรอกมา: <strong>" . number_format($meters, 2) . "</strong> เมตร (m)</p>";
                
                // ใช้ทศนิยม 4 ตำแหน่งเพื่อให้เห็นความแม่นยำ หรือเปลี่ยนเลข 4 เป็นเลขอื่นตามต้องการได้ครับ
                echo "<p class='result-highlight'>✨ คำนวณได้: " . number_format($feet, 1) . " ฟุต (ft)</p>";
            } else {
                echo "<p style='color: #e53e3e; text-align: center; font-weight: bold;'>❌ ไม่พบข้อมูล หรือกรอกข้อมูลไม่ถูกต้อง</p>";
            }
            ?>
        </div>
        
        <a href="index.php" class="btn-back">⬅️ กลับไปหน้าแรก</a>
    </div>

</body>
</html>