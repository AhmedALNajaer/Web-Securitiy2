<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>البحث عن المستخدم</title>
    <style>
        .box { background:#fff; padding:20px; width:400px; margin:auto; border-radius:8px; }
        input { width:100%; padding:10px; margin-top:10px; }
        button { padding:10px 20px; margin-top:15px; cursor:pointer; }
    </style>
</head>
<body>

<div class="box">
    <h2>Search User</h2>

    <form method="POST" action="process.php">
        <input type="text" name="username" placeholder="Enter username">
        <button type="submit">Search</button>
    </form>

    <hr>

    <form method="POST" action="process.php">
        <input type="text" name="username" placeholder="Enter username">
        <button type="submit">Search (Secure)</button>
    </form>
</div>

</body>
</html>