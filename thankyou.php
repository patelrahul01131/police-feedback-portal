<?php

session_start();

// error_reporting(0);

include 'connection.php';
// include 'loading';

if($_SESSION["email"]){

    if($_SESSION["select"]){
        $select = $_SESSION["select"];
    }else{
        $select = $_COOKIE["select"];
    }

}else{

    header('Location:logout');

}

if($_SESSION['what_problem']=='other'){
    $problem = $_SESSION['what_problem']."(".$_SESSION['other_problem'].")";
}else{
    $problem = $_SESSION['what_problem'];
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
            margin: 0;
            padding: 0;
        }
        body{
            overflow-x:hidden;
        }
        .cont{
            height: 100vh;
            display: flex;
            flex-direction: column;
                align-items: center;
                justify-content: center;
        }
        label{
            font-size:1.1rem;
        }
        .details{
            display: flex;
            justify-content:flex-end;
            align-items:flex-end;
            flex-direction: column;
            margin:0px 100px;
        }
        form{
            display: flex;
            justify-content:flex-end;
            align-items:flex-end;
            flex-direction: column;
            margin:0px 0px;
            padding:0px 10px;
        }
        .buttons{
            width:50%;
            display: flex;
            justify-content:center;
            align-items:center;
        }
        .buttons>button{
            width:100%;
            background:#0C125D;
            color:#e5de09;
            border: none;
            outline: none;
            border-radius: 5px;
            font-size: 1.2rem;
            cursor: pointer;
            font-weight:bold;
            padding:15px 20px;
            margin:10px 20px;
        }
        img{
            width: 70px;
            margin: 10px;
        }
        hr{
            width:100%;
           color:black;
        }
        input{
            width:400px;
            padding: 5px 10px;
            font-size:1.2rem;
        }
        h2{
            font-weight:bolder;
        }
        h3{
            text-align:center;
        }
        span{
            font-weight:bold;
            font-size:1.2rem;
        }
        .seconds{
            display:none;
            font-size:1.3rem;
            font-weight:800;
            color:green;
            padding: 0px 10px;
            text-align:center;
        }
        .seconds>button{
            padding: 10px 20px;
            background:#0C125D;
            color:#e5de09;
            border: none;
            outline: none;
            border-radius: 5px;
            font-size: 1.2rem;
        }
        a{
            text-decoration: none;
            color:#e5de09;
        }


        @media only screen and (max-width: 940px){

        .cont{
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }       
    p{
        font-weight:900;
        font-size:1rem;
    }
    .buttons{
            width:100%;
            display: flex;
            justify-content:center;
            align-items:center;
        }
        .buttons>button{
            width:100%;
            background:#0C125D;
            color:#e5de09;
            border: none;
            outline: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            font-weight:bold;
            padding:15px 20px;
            margin:10px 10px;
        }
    .form{
        margin:0px 10px;
    }
    .form1{
        display: none;
        margin:0px 10px;
    }
    h2{
        font-size:1.3rem;
    }
    h3{
        font-size:1rem;
    }
    label{
    font-size:1rem;
    font-weight: bold;
    }
    input{
        width:100%;
        padding: 5px 5px;
        font-size:1.2rem;
    }
    .details{
            display: flex;
            justify-content:flex-end;
            align-items:flex-end;
            flex-direction: column;
            margin:0px 0px;
            padding:0px 10px;
    }
    form{
            display: flex;
            justify-content:flex-end;
            align-items:flex-end;
            flex-direction: column;
            margin:0px 0px;
            padding:0px 10px;
    }


}

    </style>
</head>
<body>

        <div class="cont">

        <p style="text-align:Center;"><img src="./img/Gujarat_Police_Logo.png" alt=""></p>

        <h2 style="text-align:center;">Thanks For Giving Feedback to <?php echo $_SESSION["select"]; ?> PoliceStation</h2><br><hr><br>

        <h3 id="verify">Please Verify Your Details Given In Feedback Form</h3><br><br>

        <div id="details" class="details">

        <form method="post" id="form">

        <label>Your Email : <input type="email" name="mail" id="mail" value="<?php echo $_SESSION['email']; ?>" readonly></label><br>
        <label>Your Name : <input type="text" name="name" id="name" value="<?php echo $_SESSION['name']; ?>" readonly></label><br>
        <label>Your Area PoliceStation : <input type="text" name="police_station" id="police_station" value="<?php echo $select; ?>" readonly></label><br>
        <label>Given Stars : <input type="number" name="stars" id="stars" value="<?php echo $_SESSION['star']; ?>" readonly></label><br>
        <label>Officer Name : <input type="text" name="officer_name" id="officer_name" value="<?php echo $_SESSION['officer_name']; ?>" readonly></label><br>
        <label>How Much Time Waited : <input type="text" name="howmuch_time" id="howmuch_time" value="<?php echo $_SESSION['howmuch_time']; ?>" readonly></label><br>
        <label>How You Come To PolieStation : <input type="text" name="how_come" id="how_come" value="<?php echo $_SESSION['how_come']; ?>" readonly></label><br>
        <label>Problem : <input type="text" name="Problem" id="Problem" value="<?php echo $problem; ?>" readonly></label><br><br>

        </form>

        </div>

        <p class="seconds" id="seconds">Your Response Has Been Recoreded Now You Can Leave Page
        <br><br>
        <button><a href="logout">Back To HomePage</a></button>
        </p>

        <div id="buttons" class="buttons">

        <button>Edit</button>
        <button onclick="thanks()">Confirm Submit</button>

        </div>



        </div>




<script>

function thanks(){

    document.getElementById('details').style.display = 'none';
    document.getElementById('buttons').style.display = 'none';
    document.getElementById('verify').style.display = 'none';
    document.getElementById('seconds').style.display = 'block';

    setTimeout(() => {

        window.location.href = "logout";

    }, 50000);

}

</script>
</body>

</html>