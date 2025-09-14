<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
   


    <?php $name = $_POST["name"]; ?>
<?php $age = $_POST["age"] ;   ?>

<h1 style="text-align: center; font-size:50px;">مرحبا بك</h1>
    <table border="20" style="   width: 600px; height: 300px; margin:auto; font-size: 50px; ">  
        <tr>
            <td> your name</td>
            <td>your age</td>
        </tr>

        <tr>
     <td>
                <?php echo $name;    ?>
</td>


     <td>  
    <?php echo $age;  ?>
    </td>

        </tr>


    </table>

<img src="fa.png" alt="">


<a href="fal.html" style="font-size:40px;">اعرض معلومات عن فريق فالكونز</a>




</body>

</html>