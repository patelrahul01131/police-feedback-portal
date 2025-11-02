<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            padding: 0;
            margin: 0;
        }
        .cont{
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        img{
            width: 200px;
            margin: 10px;
        }
        .input{
            display: flex;
            align-items: center;
            justify-content: center;
        }
        select{
            margin: 10px;
            padding: 5px;
        }
    </style>
</head>
<body>

    <?php

    $name = $_POST['name'];
    $email = $_POST['email'];

    if($_POST['email'] || $_POST['name']){



    }else{

        header('Location:index.html');

    }

    ?>

    <div class="cont">
    <img src="./img/Gujarat_Police_Logo.png" alt=""><br>
    <h1>FeedBack Form</h1><br>

        <form action="" method="post">

            <div class="input">
            <p>text</p>
            <select name="select" id="select" onchange="take()">
                <option value="">Please Select Your Nearest Police Station</option>
                <option value="palanpur">palanpur</option>
                <option value="visnagar">visnagar</option>
                <option value="gandhinagar">gandhinagar</option>
            </select>
            </div>
            <div class="input">
            <p>text</p>
            <select name="select" id="select" onchange="take()">
                <option value="">Please Select Your Nearest Police Station</option>
                <option value="palanpur">palanpur</option>
                <option value="visnagar">visnagar</option>
                <option value="gandhinagar">gandhinagar</option>
            </select>
            </div>
            <div class="input">
            <p>text</p>
            <select name="select" id="select" onchange="take()">
                <option value="">Please Select Your Nearest Police Station</option>
                <option value="palanpur">palanpur</option>
                <option value="visnagar">visnagar</option>
                <option value="gandhinagar">gandhinagar</option>
            </select>
            </div>


        </form>


    </div>
    
</body>
</html>