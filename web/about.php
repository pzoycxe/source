<?php
    include("config/db_conn.php");
    $err = "";
    if(isset($_GET["id"]) && !empty($_GET["id"])){
        $id = $_GET["id"];
        $sql = "SELECT * FROM people WHERE id = $id";
        $result = mysqli_query($conn, $sql);
        if(!$result){
            $err = "db error" . mysqli_error($conn);
        }
        else{
            $info = mysqli_fetch_assoc($result);
            if(empty($info)){
                $err = "user not found";
            }
        }
        mysqli_close($conn);
        mysqli_free_result($result);
    }
    else{
        $err = "id parameter is required";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title><?php if($err == ""){echo $info['name'];}
    else{echo "error";}?></title>
    
</head>
<body>
    <?php include("templates/header.html");?>
    <main>
        <?php if($err == ""){?>
    <div id="showcase_card">
        <?php if($info["skin"] == "black"){?>
        <span id="crimson">name:</span> <?php echo htmlspecialchars($info["name"]); echo(" (slave #".  htmlspecialchars($info['id']) . ")");?><br><hr>
        <?php }else{?>
        <span id="crimson">name:</span> <?php echo htmlspecialchars($info["name"]);?><br><hr> <?php }?>
        <span id="crimson">age:</span> <?php echo htmlspecialchars($info["age"]);?><br><hr>
        <?php if($info["gender"] == "no9sh"){?>
        <span id="no9sh"><span id="crimson">gender:</span> <span style="margin-left:10px;"><?php echo htmlspecialchars($info["gender"]);?></span><img src="kiss.ico" width=30px id="kiss" alt="kiss"></span><hr>
        <?php }else{?>
        <span id="crimson">gender:</span> <?php echo htmlspecialchars($info["gender"]);?><br><hr><?php }?>
        <span id="crimson">skin color:</span> <?php echo htmlspecialchars($info["skin"]);?><br><hr>
        <span id="crimson">id:</span> <?php echo htmlspecialchars($info["id"]);?><br>
    </div>
    <?php }else{?>
        <span id="crimson"><h1><?php echo $err;}?></h1></span>
    <div>return to <a href="people.php">/people</a></div>
    </main>
</body>
</html>