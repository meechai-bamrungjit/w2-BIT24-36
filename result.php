<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณ</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        .container { border: 1px solid #ccc; padding: 20px; border-radius: 8px; max-width: 400px; }
        h2 { color: #333; }
        .result { font-size: 1.2rem; font-weight: bold; color: blue; }
    </style>
</head>
<body>
    <div class="container">
        <h2>ผลการแปลงหน่วย</h2>
        
        <?php
        // ตรวจสอบว่ามีการส่งค่ามาจากฟอร์มหรือไม่
        if (isset($_POST['M'])) {
            // รับค่าจากฟอร์ม (และแปลงเป็นตัวเลขทศนิยมเพื่อความแม่นยำ)
            // หมายเหตุ: สังเกตชื่อ name ในฟอร์มเดิมของคุณมีช่องว่างหน้าตัว M ตัวแปรจึงต้องดึงแบบ ' M' นะครับ
            $meters = floatval($_POST['M']); 
            
         
            $feet = $meters / 0.3048;

            // แสดงผลลัพธ์ (คุมทศนิยมไว้ 2 ตำแหน่งให้ดูสวยงาม)
            echo "<p>ค่าที่กรอกมา: <strong>" . number_format($meters, 2) . "</strong> เมตร</p>";
            echo "<p class='result'>คำนวณได้: " . number_format($feet, 1) . " feet</p>";
            
            
        }
        ?>
        
        <br>
        <a href="index.php">กลับไปหน้าแรก</a>
    </div>

</body>
</html>