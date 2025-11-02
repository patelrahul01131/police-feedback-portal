<?php

session_start();

// error_reporting(0);

include 'connection.php';   
// include 'loading';

if($_POST['how_come']){

    header('Location:feedback_1');

}else{

}

if($_SESSION["email"] && $_SESSION["select"] || $_COOKIE["select"]){

    if($_SESSION["select"]){
        $select = $_SESSION["select"];
    }else{
        $select = $_COOKIE["select"];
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
            /* align-items: center;
            justify-content: center; */
        }
        img{
            width: 70px;
            margin: 10px;
        }
        p{
            font-weight:900;
            font-size:1.3rem;
        }
        .form{
            margin:0px 50px;
        }
        .form1{
            display: none;
            margin:0px 50px;
        }
        input{
            padding: 10px;
            margin: 10px;
        }
        label{
            font-size:1rem;
        }
        button{
            width:80%;
            padding: 10px 20px;
            margin:0px 100px;
            background:#0C125D;
            color:#e5de09;
            font-size:1.1rem;
            cursor:pointer;
        }
        #btn{

        }
        #btn1{
            display:none;
        }
        #other_problem{
            width:100%;
            display:none;
        }



        @media only screen and (max-width: 940px){

            
            p{
                font-weight:900;
                font-size:1rem;
            }
            button{
            width:95%;
            padding: 10px 20px;
            margin:0px 10px;
            background:#0C125D;
            color:#e5de09;
            font-size:1.1rem;
            cursor:pointer;
            }
            .form{
                margin:0px 10px;
            }
            .form1{
                display: none;
                margin:0px 10px;
            }
            label{
            font-size:0.8rem;
            }


        }


    </style>
</head>
<body>


            <div class="cont">

            <p style="text-align:Center;"><img src="./img/Gujarat_Police_Logo.png" alt=""></p>

            <h3 style="text-align:center;"><?php echo $select; ?> PoliceStation FeedBack Portal</h3><br><hr><br>

            

            <form method="post">

            <div class="form" id="form">

              <p>How Did You Come To The PoliceStation ?</p><br>
              <input type="radio" id="id1" name="how_come" value="Neighbour / local leader" required>
              <label for="Neighbour / local leader">Neighbour / local leader</label><br>
              <input type="radio" id="id1" name="how_come" value="parent / gardian / sibling">
              <label for="parent / gardian / sibling">parent / gardian / sibling</label><br>
              <input type="radio" id="id1" name="how_come" value="on your own">
              <label for="on your own">on your own</label><br>
              <input type="radio" id="id1" name="how_come" value="through a person known a police officer">
              <label for="through a person known to a police officer">through a person known to a police officer</label><br><br>

              <p>After How Much Time You Were Heard In PS ?</p><br>
              <input type="radio" id="id2" name="howmuch_time" value="15 minutes" required>
              <label for="15 minutes">15 minutes</label><br>
              <input type="radio" id="id2" name="howmuch_time" value="More then 15 minutes">
              <label for="More then 15 minutes">More then 15 minutes</label><br>
              <input type="radio" id="id2" name="howmuch_time" value="10 minutes">
              <label for="10 minutes">10 minutes</label><br>
              <input type="radio" id="id2" name="howmuch_time" value="immediatly">
              <label for="immediatly">immediatly</label><br><br>

              <p>What Was Your Problem ?</p><br>
              <input type="radio" id="id3" name="what_problem" value="Harassment / Humiliation " required onchange="input_out()">
              <label for="Harassment / Humiliation ">Harassment / Humiliation </label><br>
              <input type="radio" id="id3" name="what_problem" value="theft (mobile/vehicle/electronic device)" onchange="input_out()">
              <label for="theft (mobile/vehicle/electronic device)">theft (mobile/vehicle/electronic device)</label><br>
              <input type="radio" id="id3" name="what_problem" value="internal / external Conflicts" onchange="input_out()">
              <label for="internal / external Conflicts">internal / external Conflicts</label><br>
              <input type="radio" id="other" name="what_problem" value="other" onchange="input()">
              <label for="other">other</label><br>
            
              <input type="text" name="other_problem" id="other_problem">
            <br><br>

            </div>

            <button name="submit" id="btn" type="submit">Next</button><br><br>

            </form>

            </div>

        <?php

    if (isset($_POST['submit'])) {

        $email = $_SESSION['email'];
        $come = $_POST['how_come'];
        $_SESSION['how_come'] = $come;
        $how_much_time = $_POST['howmuch_time'];
        $problem = $_POST['what_problem'];
        $problem_other = $_POST['other_problem'];
        $_SESSION['howmuch_time'] = $how_much_time;
        $_SESSION['what_problem'] = $problem;
        $_SESSION['other_problem'] = $problem_other;

        $session_id = session_id();

        if (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            # when behind cloudflare
            $ipaddress = $_SERVER['HTTP_CF_CONNECTING_IP']; 
        } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (isset($_SERVER['HTTP_X_FORWARDED'])) {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        } elseif (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        } elseif (isset($_SERVER['HTTP_FORWARDED'])) {
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        } elseif (isset($_SERVER['REMOTE_ADDR'])) {
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        }

        date_default_timezone_set('Asia/Kolkata');

        $date = date("d/m/Y");

        $time = date("h:i:sa");

        // $insert = "insert into user(email,policestation,ip_address,session_id,date,time,howdid_come,howmuch_time,what_problem,other_problem,rating,officer_name,name)values('$email','$select','$ipaddress','$session_id','$date','$time','$come','$how_much_time','$problem','$problem_other','2','RAW','RAW')";

        // $query = mysqli_query($conn,$insert);

        ?>


        <script>

            document.getElementById('form').setAttribute("action", "feedback_1");

            setTimeout(() => {

                document.getElementById('form').submit();

            }, 1000);

        </script>

        <?php

    }

        ?>
    
    <script>

    function input(){    
        
                document.getElementById('other_problem').style.display = 'flex';
    }
    function input_out(){    
        
                document.getElementById('other_problem').style.display = 'none';
    }

</script>

</body>
</html>

