<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>

        #loader{
            display: block;
            width: 120px;
            height: 20px;
            -webkit-mask: linear-gradient(90deg,#000 70%,#0000 0) left/20% 100%;
            background:
            linear-gradient(#0c125d 0 0) left -25% top 0 /20% 100% no-repeat
            #ddd;
            animation: l7 1s infinite steps(6);
        }
 
        .center {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            margin: auto;
        }

        @keyframes l7 {
            100% {background-position: right -25% top 0}
        }

    </style>

</head>
<body>

    <div id="loader" class="center"></div>
    

<script>

document.onreadystatechange = function() {
    if (document.readyState !== "complete") {
        document.querySelector("body").style.visibility = "hidden";
        document.querySelector("#loader").style.visibility = "visible";
    } else {
        document.querySelector("#loader").style.visibility = "hidden";
        document.querySelector("body").style.visibility = "visible";
    }
};

</script>
</body>
</html>