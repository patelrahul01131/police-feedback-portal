<?php

session_start();

// error_reporting(0);

include 'connection.php';
// include 'loading';

if($_POST['officer_name']){

    header('Location:thankyou');

}else{

}

if($_SESSION["email"] && $_SESSION["select"] || $_COOKIE["select"]){

    if($_SESSION["select"]){
        $select = $_SESSION["select"];
    }else{
        $select = $_COOKIE["select"];
    }

    $how_much_time = $_SESSION['howmuch_time'];
    $problem = $_SESSION['what_problem'];
    $problem_other = $_SESSION['other_problem'];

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
            margin: 0;
            padding: 0;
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
        input{
            width:100%;
            padding: 10px 10px;
            font-size:1.2rem;
        }
        label{
            padding: 0px 0px;
            font-size:1.2rem;
        }
        p{
            font-weight:900;
            font-size:1.3rem;
        }
        .form{
            width:100%;
            margin:0px 50px;
        }
        .field{
            margin:0px 50px;
            height:100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        button{
            width:90%;
            padding: 10px 20px;
            margin:0px 50px;
            background:#0C125D;
            color:#e5de09;
            font-size:1.1rem;
            cursor:pointer;
        }
input[type="radio"]{
    font-size:1.9rem;
}
.rate {
    float: center;
    /* height: 46px; */
    padding: 0 0px;
}
.rate:not(:checked) > input {
    position:absolute;
    top:-9999px;
}
.rate:not(:checked) > label {
    float:right;
    width:280px;
    overflow:hidden;
    white-space:nowrap;
    cursor:pointer;
    font-size:70px;
    color:#ccc;
}
.rate:not(:checked) > label:before {
    content: '★ ';
}
.rate > input:checked ~ label {
    color: #ffc700;    
}
.rate:not(:checked) > label:hover,
.rate:not(:checked) > label:hover ~ label {
    color: #deb217;  
}
.rate > input:checked + label:hover,
.rate > input:checked + label:hover ~ label,
.rate > input:checked ~ label:hover,
.rate > input:checked ~ label:hover ~ label,
.rate > label:hover ~ input:checked ~ label {
    color: #c59b08;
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
.field{
    margin:0px 10px;
    padding: 0px 10px;
}
input{
    width:100%;
    padding: 10px 0px;
    font-size:1.2rem;
}
.form{
    margin:0px 10px;
}
.form1{
    display: none;
    margin:0px 10px;
}
label{
font-size:1rem;
}

.rate {
    display:flex;
    float: center;
    padding: 0 0px;
}
.rate:not(:checked) > input {
    position:absolute;
    top:-9999px;
}
.rate:not(:checked) > label {
    float:right;
    width:280px;
    overflow:hidden;
    white-space:nowrap;
    cursor:pointer;
    font-size:50px;
    color:#ccc;
}
.rate:not(:checked) > label:before {
    content: '★ ';
}
.rate > input:checked ~ label {
    color: #ffc700;    
}
.rate:not(:checked) > label:hover,
.rate:not(:checked) > label:hover ~ label {
    color: #deb217;  
}
.rate > input:checked + label:hover,
.rate > input:checked + label:hover ~ label,
.rate > input:checked ~ label:hover,
.rate > input:checked ~ label:hover ~ label,
.rate > label:hover ~ input:checked ~ label {
    color: #c59b08;
}


}


    </style>
</head>
<body>

<div class="cont">

<p style="text-align:Center;"><img src="./img/Gujarat_Police_Logo.png" alt=""></p>

<h3 style="text-align:center;"><?php echo $_SESSION["select"]; ?> PoliceStation FeedBack Portal</h3><br><hr><br>

    <div class="field">
    
    <form method="post" class="form" id="form">

        <label for="Name of the officer you intracted ">Name of the officer you intracted ?</label><br><br>
        <input type="text" name="officer_name" id="officer_name"><br><br>

        <label for="Give us a rating">Give us a rating</label><br>
        <div class="rate">
            <input type="radio" id="star5" name="rate" value="5" />
            <label for="star5" title="text"></label>
            <input type="radio" id="star4" name="rate" value="4" />
            <label for="star4" title="text"></label>
            <input type="radio" id="star3" name="rate" value="3" />
            <label for="star3" title="text"></label>
            <input type="radio" id="star2" name="rate" value="2" />
            <label for="star2" title="text"></label>
            <input type="radio" id="star1" name="rate" value="1" />
            <label for="star1" title="text"></label>
        </div><br><br><br>

        <button name="submit" id="btn" type="submit">Submit</button><br><br>

    </form>


    </div>


</div>

<?php

        if (isset($_POST['submit'])) {

            $email = $_SESSION['email'];
            $officer_name = $_POST['officer_name'];
            $_SESSION['officer_name'] = $officer_name;
            $star = $_POST['rate'];
            $_SESSION['star'] = $star;
            $name = $_SESSION['name'];
            $come = $_SESSION['how_come'];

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

        // $update = "update user set session_id='$session_id',ip_address='$ipaddress',date='$date',time='$time',rating='$star',officer_name='$officer_name',name='$name' where email = '$email' AND session_id = '$session_id'";

        // $query = mysqli_query($conn,$update);

        $insert = "insert into user(email,policestation,ip_address,session_id,date,time,howdid_come,howmuch_time,what_problem,other_problem,rating,officer_name,name)values('$email','$select','$ipaddress','$session_id','$date','$time','$come','$how_much_time','$problem','$problem_other','$star','$officer_name','$name')";

        $query = mysqli_query($conn,$insert);

        
        ?>


        <script>

            document.getElementById('form').setAttribute("action", "thankyou");

            setTimeout(() => {

                document.getElementById('form').submit();

            }, 1000);

        </script>

        <?php


        }

?>

</body>
</html>