<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>نموذج التسجيل</title>
</head>
<body>
    <h2>أدخل بياناتك:</h2>
    
    <!-- عند الإرسال يتم تحويل البيانات إلى submit.php -->
    <form method="post" action="show.php">
        <label for="name">الاسم:</label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="age">العمر:</label>
        <input type="number" name="age" id="age" required><br><br>

        <input type="submit" value="تسجيل">
    </form>
</body>
</html>
