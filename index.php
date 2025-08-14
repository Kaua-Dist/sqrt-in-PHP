<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <?php 
    $num = $_GET['square'] ?? 0;

    ?>
    <main>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get" class="body">
            <h1>Put you'r square root: </h1>
            <input type="number" name="square" id="<?=$num?>">
        </form>

        <section>
        <?php 
        if($num != 0){
            echo '<p>result is : ' . number_format(sqrt($num) , 2 , '.'), '';
            echo '<p>and the cubic is :' . number_format($num ** (1/3) , 2 , ',' , ' ');
        }
        
        ?>
        
        </section>
        <p>by Dist(again)</p>
    </main>
</body>
</html>