<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR-Code Generator</title>
    <style>
        *{
            /* padding: 0;
            margin: 0;
            box-sizing: border-box; */
            font-family:Arial, Helvetica, sans-serif
        }
        .cont{
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        select{
            text-align:center;
            width:100%;
            padding: 10px 10px;
            font-weight:bold;
            border-radius: 5px;
        }
        option{
            border-radius: 0px;
            padding: 20px 10px;
        }
        .form{
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 300px;
            border: 1px solid black;
            border-radius: 5px;
            text-align: center;
            padding: 70px 50px;
        }
        input{
            width: 100%;
            padding: 10px 5px;
        }
        button{
            width: 100%;
            padding: 15px 0px;
            margin: 10px 0px;
            color: white;
            background:mediumblue;
            border: none;
            outline: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .qrcode{
            border-radius: 5px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 1s;
        }
        img{
            width: 100%;
            height: 250px;
            padding: 0px 0px;
            position: relative;
            /* user-select: none;
            -webkit-user-drag: none;
            -webkit-user-select: none; */
        }
        .qrcode.show-img{
            width: 100%;
            max-height: 250px;
            margin: 10px auto;
            padding: 5px;
            border: 1px solid #d1d1d1;
        }
    </style>
</head>
<body>

    <div class="cont">

        <div class="form">
        <h3>Please Select Your Nearest Police Station</h3>
        <!-- <input type="text" name="text" id="text" placeholder="Enter Value"><br> -->

        <select name="station" id="station">
        <option value="">Please Select Your Nearest Police Station</option>

<?php
        include 'connection.php'; 

                    $select = "select * from city";

                    $query = mysqli_query($conn,$select);

                    while ($res=mysqli_fetch_array($query)) {

                        $city_name = $res['name'];
?>
                        <option value="<?php echo $city_name; ?>"><?php echo $city_name; ?></option>
<?php
                    }
?>

</select><br><br>


        <div class="qrcode" id="qrcode">
            <img id="photo" src="">
        </div>
        <button onclick="generate()">Generate QR Code</button>
        </div>

    </div>
    

    <script>

        function generate(){

            let value = document.getElementById('station').value;
            let qr_cont = document.getElementById('qrcode');
            let img = document.getElementById('photo');

            img.src = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=form.php?station=${value}`;

            qr_cont.classList.add("show-img");

        }

    </script>

</body>
</html>