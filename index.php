<?php
error_reporting(0);
session_unset();
session_destroy();
setcookie("select", "", time() - 3600);
include 'loading';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/f86f76248b.js" crossorigin="anonymous"></script>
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
        h2{
            padding: 5px;
            font-weight: bolder;
        }
        h3{
            padding: 5px;
        }
        select{
            padding: 5px 10px;
            font-size: 1.2rem;
            border-radius: 5px;
        }
        option{
            border-radius: 0px;
            padding: 20px 10px;
        }
        .capcha{
            max-height: 0;
            overflow: hidden;
            transition: max-height 2s;
        }
        .capcha.show-img{
            width: 100%;
            max-height: 550px;
            margin: 10px auto;
            padding: 5px;
        }
        .btn{
            display: none;
            align-items: center;
            justify-content: center;
        }
        button{
            margin: 0px 10px;
            padding: 10px 40px;
            background:#0C125D;
            color:#e5de09;
            border: none;
            outline: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
        }
        .fa-rotate-right{
            padding: 5px 10px;
            margin: 5px;
            font-size: 1.6rem;
            cursor: pointer;
        }
        input{
            padding: 5px 10px;
            margin: 5px;
            font-size: 1rem;
        }
        #inp1{
            width: 100px;
        }


@media only screen and (max-width: 940px){

    .cont{
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0px 10px;
        }
        img{
            width: 100px;
            margin: 10px;
        }
        h2{
            padding: 5px;
            font-weight: bolder;
        }
        h3{
            font-size:0.8rem;
            padding: 5px;
        }
        select{
            width:100%;
            margin:10px 0px;
            padding: 10px 10px;
            font-size: 1rem;
            border-radius: 5px;
        }
        option{
            border-radius: 0px;
            padding: 20px 10px;
        }
        .capcha{
            max-height: 0;
            overflow: hidden;
            transition: max-height 2s;
        }
        .capcha.show-img{
            width: 100%;
            max-height: 550px;
            margin: 10px auto;
            padding: 5px;
        }
        .btn{
            display: none;
            align-items: center;
            justify-content: center;
        }
        button{
            margin: 0px 10px;
            padding: 10px 40px;
            background:#0C125D;
            color:#e5de09;
            border: none;
            outline: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
        }
        .fa-rotate-right{
            padding: 5px 10px;
            margin: 5px;
            font-size: 1.6rem;
            cursor: pointer;
        }
        input{
            padding: 5px 10px;
            margin: 5px;
            font-size: 1rem;
        }
        #inp1{
            width: 100px;
        }

}
    </style>
</head>
<body>

    <div class="cont">

        <img src="./img/Gujarat_Police_Logo.png" alt="">

        <h2>Welcome To GPF</h2>
        <h3>Gujrat Police Feedback Management System</h3><br>

        <form action="form" method="post" id="form">

            
                <select name="select" id="select" onchange="take()">
                <option value="">Please Select Your Nearest Police Station</option>


<?php

                    include 'connection.php'; 

                    $select = "select * from city";

                    $query = mysqli_query($conn,$select);

                    while ($res=mysqli_fetch_array($query)) {

                        $city_name = $res['name'];

                        if($get_station==$city_name){
                            $selcted = 'selected';
                        }else{
                            $selcted = '';
                        }
?>
                        <option value="<?php echo $city_name; ?>" <?php echo $selcted; ?>><?php echo $city_name; ?></option>
<?php
                    }
?>


                </select>

        <div class="capcha" id="capcha">
        <input type="text" name="" id="inp1" readonly>
        <input type="text" name="" class="inp2" id="inp2" required placeholder="Enter The Sum Of Two Values"><i class="fa-solid fa-rotate-right" onclick="random()"></i>
        </div><br>

        </form><br>

        <div class="btn" id="btn">
            <button onclick="check()" name="submit" type="submit">Give Feedback</button>
            <button>View Dashboard</button>
        </div>

        
    </div>

    <script>

        function random(){

            document.getElementById('inp2').style.border = '2px solid black';

            setTimeout(() => {

                document.getElementById('capcha').classList.add("show-img");

            }, 100);

            var num = Math.floor(Math.random() * 50);
            var num1 = Math.floor(Math.random() * 50);

            var sum = num+num1;

            document.getElementById('inp1').value = num+'+'+num1;


        }

        function take(){

            // document.getElementById('form').submit();    
            // document.getElementById('capcha').classList.add("show-img");
            // document.getElementById('capcha').style.maxHeight = 500;
            document.getElementById('btn').style.display = 'flex';

            random();

        }

        function check(){
            

            let capcha_val = document.getElementById('inp2').value;
            let real_capcha_val = document.getElementById('inp1').value;

            let b = eval(real_capcha_val);

            console.log(real_capcha_val);
            console.log(b);

            if(capcha_val==b){

                document.getElementById('form').submit();

                
            <?php

                    // $poicestation = '<script>document.writeln(document.getElementById('select').value)</script>';

                    $_SESSION["select"] = $poicestation;

            ?>

            }else{

                document.getElementById('inp2').style.border = '2px solid red';

            }

            }

    </script>
    
</body>
</html>