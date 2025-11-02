<?php

include '../connection.php';

$id = $_GET['id'];

if($_GET['id']){

}else{
    header('Location:index.php');
}

$select2557 = "select * from user where id='$id' ";

$query2557 = mysqli_query($conn,$select2557);

$res1237 = mysqli_fetch_assoc($query2557);

$date = $res1237['date'];
$email = $res1237['email'];
$name = $res1237['name'];
$policestation = $res1237['policestation'];
$officer_name = $res1237['officer_name'];
$ip_address = $res1237['ip_address'];
$date = $res1237['date'];
$time = $res1237['time'];
$problem = $res1237['what_problem'];
$howdid_come = $res1237['howdid_come'];
$howmuch_time = $res1237['howmuch_time'];
$rating = $res1237['rating'];

if($problem == 'other'){

    $problem = $res1237['what_problem'].'( '.$res1237['other_problem'].' )';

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
            display: flex;
            flex-direction: column;
            background: white;
            width: 98%;
            padding: 10px 20px;
            margin: 0px 20px;
            overflow: hidden;
        }
        p{
            font-size: 1.2rem;
            padding: 10px 0px;
        }

        @media only screen and (max-width: 940px){

            .cont{
            display: flex;
            flex-direction: column;
            background: white;
            width: 100%;
            padding: 10px 10px;
            margin: 0px 0px;
            }

        }

    </style>
</head>
<body>
<?php
 include 'sidebar.php';
?>

<section class="home">
    <div class="text">Details Of <?php echo $name; ?></div>

    <div class="cont">

        <p><i class="fa-solid fa-arrow-right"></i> Name Of User Is : <b><?php echo $name; ?></b></p>
        <p><i class="fa-solid fa-arrow-right"></i> Email Of User Is : <b><?php echo $email; ?></b></p>
        <p><i class="fa-solid fa-arrow-right"></i> User Visited : <b><?php echo $policestation.' Police Station </b>'; ?></p>
        <p><i class="fa-solid fa-arrow-right"></i> At <?php echo $policestation; ?> PoliceStation User Met Officer : <b><?php echo $officer_name.' </b>'; ?></p>
        <p><i class="fa-solid fa-arrow-right"></i> Date : <b><?php echo $date.' </b>'; ?></p>
        <p><i class="fa-solid fa-arrow-right"></i> Time : <b><?php echo $time.' </b>'; ?></p>
        <p><i class="fa-solid fa-arrow-right"></i> Problem : <b><?php echo $problem.' </b>'; ?></p>
        <p><i class="fa-solid fa-arrow-right"></i> User Come PoliceStation : <b><?php echo $howdid_come.' </b>'; ?></p>
        <p><i class="fa-solid fa-arrow-right"></i> How much Time User Waited To Meet Officer : <b><?php echo $howmuch_time.' </b>'; ?></p>
        <p><i class="fa-solid fa-arrow-right"></i> Rating : <b><?php echo $rating.' </b>'; ?></p>
        <p><i class="fa-solid fa-arrow-right"></i> IP-Address : <b><?php echo $ip_address.' </b>'; ?></p>

    </div>

</section>
    
</body>
</html>