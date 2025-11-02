
<?php

session_start();

error_reporting(0);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/SMTP.php';
    require 'PHPMailer/src/PHPMailer.php';


    if($_GET['station']){

        $get_station = $_GET['station'];
    
        include 'connection.php'; 
    
        $select255 = "select * from city where name='$get_station' ";

        $query255 = mysqli_query($conn,$select255);
      
        $res123 = mysqli_fetch_assoc($query255);
    
        $city_name = $res123['name'];
    
            if($_GET['station'] == $city_name){
    
                $_SESSION["select"] = $_GET['station'];
                setcookie('select',$_GET['station'], time() + 3600000, "/");
                $station = $_GET['station'];
        
            }else{
        
                header('Location:index');
        
            }
    
    }else if($_POST['select'] || $_POST['email'] || $_POST['name']){
    
         $_SESSION["select"] = $_POST['select'];
         $station = $_POST['select'];
         setcookie('select',$val, time() + (86400 * 30), "/");
 
         if($_SESSION["select"]){
             $select = $_SESSION["select"];
         }else{
             $select = $_COOKIE['select'];
         }
 
    
    }else{

        header('Location:index');

    }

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
            font-weight: 500;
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
            display: none;
        }
        .btn{
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .input{
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .otp{
            display:none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        button{
            margin: 0px 10px;
            padding: 15px 100px;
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
            width:100%;
            padding: 10px 30px;
            margin: 5px;
            font-size: 1rem;
        }
        #inp1{
            width: 100px;
        }
        #otp_true{
            color:green;
            font-size:2rem;
        }
        #wrong_otp{
            color:red;
        }
        #test{
            display:none;
        }
        .loader {
            display:none;
            width: 120px;
            height: 20px;
            -webkit-mask: linear-gradient(90deg,#000 70%,#0000 0) left/20% 100%;
            background:
            linear-gradient(#0c125d 0 0) left -25% top 0 /20% 100% no-repeat
            #ddd;
            animation: l7 1s infinite steps(6);
        }

        @media only screen and (max-width: 940px){

            h2{
                font-size:0.9rem;
                padding: 5px;
                font-weight: 500;
            }
            h3{
            font-size:0.8rem;
            padding: 5px;
            }
            input{
            padding: 10px 20px;
            margin: 5px;
            font-size: 1rem;
            }
            #otp_val{
            padding: 10px 20px;
            margin: 5px;
            font-size: 1rem;
            }
            .otp{
            padding: 0px 20px;
            margin: 0px 20px;
            display:none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            }
            #otp_true{
                font-size: 1.2rem;
            }
            #otp_true_text{
                font-size: 0.8rem;
            }

        }

        @keyframes l7 {
            100% {background-position: right -25% top 0}
        }
  
  
    </style>
</head>
<body>

    <div class="cont">

        <img src="./img/Gujarat_Police_Logo.png" alt="">

        <!-- <h2>Welcome To GPF</h2> -->
        <h2>Thanks for visiting <?php echo $station; ?> Police Station</h2><br>

        <form method="post" id="form">

                <div class="input" id="input">
                <input type="text" name="name" id="name" placeholder='Name / નામ *' required>
                <input type="email" name="email" id="email" placeholder='E-Mail / ઈમેલ  *' required><br>
                </div>


                <div class="otp" id="otp">
                <h3 style="color:green;">Otp Was Sent To Your E-Mail Address Please Verify Your E-Mail</h3>
                <input type="text" id="otp_val" name="otp" id="otp" placeholder="Enter OTP"><br>
                <input id="test" name="policestation" visibility="hidden" value="<?php echo $select; ?>"></input>
                <p id="wrong_otp"></p><br>
                <button onclick="check()">Submit</button>
                </div>

        </form>
                <div class="loader" id="loader"></div><br>
                <p id="otp_true"></p>
                <p id="otp_true_text"></p><br>

        <button id="sub" onclick="otp()">Submit</button>

    </div>

    
    <?php


        if($_POST['email'] && $_POST['name']){

            $email = $_POST['email'];
            $name = $_POST['name'];
            $policestation = $_POST['policestation'];


            $_SESSION["email"] = $email;
            $_SESSION["name"] = $name;
            $_SESSION["select"] = $policestation;

            //mail start

            $otp = rand(10,100000);

            $mail = new PHPMailer(true);

            try {
            //Server settings

            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            $mail->Username   = '4xstar007@gmail.com';                     //SMTP username
            $mail->Password   = 'llvhhydwmehkaken';                               //SMTP password
            $mail->SMTPSecure = 'ssl';            //Enable implicit TLS encryption
            $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            //Recipients
            $mail->setFrom('4xstar007@gmail.com');
            $mail->addAddress($email);
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = 'E-Mail Varification From GujratPolice';
            $mail->Body    = "E-Mail Verification From GujratPolice,<br> 
            Your Otp is <h1>$otp</h1><br>
            <br><br>
            <br>";
            
            $mail->send();
            
            } catch (Exception $e) {

            }


            //mail end

            ?>

            <script>


            document.getElementById('input').style.display = 'none';
            document.getElementById('sub').style.display = 'none';
            document.getElementById('otp').style.display = 'flex';

            function check(){

                let real_otp = '<?php echo $otp; ?>';
                let enter_otp = document.getElementById('otp_val').value;

                if(real_otp == enter_otp){

                    document.getElementById('otp').style.display = 'none';
                    document.getElementById('loader').style.display = 'flex';
                    document.getElementById('otp_val').style.border = '2px solid black';
                    document.getElementById('otp_true').innerText = 'Otp Verification Completed';
                    document.getElementById('otp_true_text').innerText = 'Please Wait We Will Redirect You To Feedback Form';
                    document.getElementById('form').setAttribute("action", "feedback");

                    setTimeout(() => {

                        document.getElementById('form').submit();
                        
                    }, 3000);

                }else{

                    document.getElementById('otp_val').style.border = '2px solid red';
                    document.getElementById('wrong_otp').innerText = 'Please Enter Valid Otp';

                }

            }


            </script>


    <?php



        }else{
            
    ?>
    

    <script>

        function otp(){

            document.getElementById('input').style.display = 'none';
            var name = document.getElementById('name').value;
            var email_val = document.getElementById('email').value;
            document.getElementById('loader').style.display = 'flex';
            document.getElementById('sub').style.display = 'none';

            setTimeout(() => {

            document.getElementById('loader').style.display = 'none';
            document.getElementById('form').submit();

            }, 3000);
            

        }

    </script>

    <?php

        }

    ?>
</body>
</html>