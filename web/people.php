<?php
    include("config/db_conn.php");

    $sql = "SELECT id, name FROM `people`";

    $result = mysqli_query($conn, $sql);
    if(!$result){
        echo "error" . mysqli_error($conn);
    }
    else{
        $res = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    mysqli_free_result($result);
    mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>people</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("templates/header.html")?>
    <main>
        <div id="grid">
            <?php foreach($res as $user){?>
            <div id="card">
                <div id="card_name"><?php echo htmlspecialchars($user["name"]);?></div>
                <a href="about.php?id=<?php echo htmlspecialchars($user["id"]);?>"><button id="card_btn">showcase</button></a>
            </div>
            <?php }?>
        </div>
    </main>
</body>
</html>