<?php
 include '../connection.php';
?>
<!DOCTYPE HTML>
<html>
<head>
 <meta charset="utf-8">
 <title>Dashboard</title>
 <script type="text/javascript" src="https://www.google.com/jsapi"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://kit.fontawesome.com/f86f76248b.js" crossorigin="anonymous"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
 <script type="text/javascript">
 google.load("visualization", "1", {packages:["corechart"]});
 google.setOnLoadCallback(drawChart);
 function drawChart() {
 var data = google.visualization.arrayToDataTable([

 ['howmuch_time','id'],
 <?php 
			$query = "SELECT * from user";

       $record = 0;
       $rate_sum=0;

			 $exec = mysqli_query($conn,$query);
			 while($row = mysqli_fetch_array($exec)){

			 echo "['".$row['email']."',".$row['rating']."],";
       $record++;

       $rate_sum += $row['rating'];
			 }

       $rate_avg = $rate_sum/$record;
			 ?> 
 
 ]);

 var options = {
 title: 'Number of Rating according to their Email',
  pieHole: 0.5,
          pieSliceTextStyle: {
            color: 'black',
          },
          legend: 'none'
 };
 var chart = new google.visualization.PieChart(document.getElementById("columnchart12"));
 chart.draw(data,options);
 }
	
    </script>


<style>

*{
  margin: 0;
  padding: 0;
}
.container-fluid{
  margin: 0px 10px;
  padding: 0px 10px;
  display: flex;
  flex-direction: row;
}
#columnchart12{
  width: 100%;
  height: 650px;
}
#list_email{
  text-wrap: wrap;
  padding: 20px 10px;
  margin: 0px 10px;
  background: white;
  width: 60%;
  height: 650px;
  overflow: auto;
  /* display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center; */
}
.list{
  display: flex;
  flex-direction: column;
  padding: 15px 10px;
  border-bottom: 1px dotted black;
}
hr{
  width: 100%;
  border: 2px dotted black;
}
a{
  color: black;
  text-decoration: none;
}
.count_cont{
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}
.count_list{
  display: flex;
  flex-direction: column;
  padding: 20px 40px;
  margin: 20px 20px;
  background: white;
}
.count_list>i{
  font-size: 3rem;
  padding: 10px 0px;
}

@media only screen and (max-width: 940px){

  .container-fluid{
  margin: 0px 6px;
  padding: 0px 10px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  }
  #columnchart12{
    width: 100%;
    height: 300px;
  }
  #list_email{
  padding: 10px 0px;
  margin: 10px 0px;
  font-size: 0.7rem;
  background: white;
  width: 100%;
  }
  .list{
  display: flex;
  flex-direction: column;
  padding: 5px 5px;
  align-items: center;
  justify-content: center;
  }
  .count_cont{
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  }
  .count_list{
  display: flex;
  flex-direction: column;
  width: 70%;
  padding: 5px 40px;
  margin: 5px 20px;
  background: white;
}

}

</style>

</head>
<body>
<?php
 include 'sidebar.php';
 include 'navbar.php';
?>
<section class="home">
    <div class="text">Dashboard</div>

    <div class="count_cont">

      <div class="count_list">

          <i class="fa-solid fa-calendar-days"></i>
          <h1><?php echo $record; ?></h1>
          <p>Total Number Of Records</p>

      </div>

      <div class="count_list">

          <?php

                $query1 = "SELECT * FROM user where what_problem='Harassment / Humiliation'";

                $harassment = 0;

                $exec1 = mysqli_query($conn,$query1);
                while($row = mysqli_fetch_array($exec1)){
                $name = $row['email'];
                $harassment++;
                }

          ?>

          <i class="fa-solid fa-circle-exclamation"></i>
          <h1><?php echo $harassment; ?></h1>
          <p>Number Of Harassment Cases</p>

      </div>


      <div class="count_list">

          <?php

                $query1 = "SELECT * FROM user where howmuch_time='More then 15 minutes'";

                $howmuch_wait = 0;

                $exec1 = mysqli_query($conn,$query1);
                while($row = mysqli_fetch_array($exec1)){
                $howmuch_wait++;
                }

          ?>

          <i class="fa-solid fa-hourglass-start"></i>
          <h1><?php echo $howmuch_wait; ?></h1>
          <p>Number Of More Waited Cases</p>

      </div>


      <div class="count_list">

          <i class="fa-solid fa-globe"></i>
          <h1><?php echo $rate_avg; ?></h1>
          <p>Average Rating Of Records</p>

      </div>

    </div>

    <div class="container-fluid">
    <div id="columnchart12"></div>
    <div id="list_email">

      <h1 style="text-align:center;">List Of User With Email</h1><br><hr><br>

      <?php

        $select = "select * from user ORDER BY date DESC";

        $query = mysqli_query($conn,$select);
      
        while ($res=mysqli_fetch_array($query)) {
      
          $id = $res['id'];
          $date = $res['date'];
          $time = $res['time'];
          $email = $res['name'];
          $problem = $res['what_problem'];
          $police_station = $res['policestation'];

          if($problem == 'other'){

            $problem = $res['what_problem'].'( '.$res['other_problem'].' )';

          }

          ?>

        <div class="list">

          <p><?php echo '<a href="user_list/'.$id.'"><i class="fa-solid fa-arrow-right"></i> User <b>'.$email.'</b> Have Problem of <b>'.$problem.'</b> On Date <b>'.$date.'</b> Registered At <b>'.$police_station.'</b> PoliceStation</a>'; ?></p>

        </div>

          <?php
      
        }

      ?>

    </div>
    </div>
</section>

</body>
</html>