<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="In CareerSearch workplaces like companies and schools can find workers easier and also workers can find jobs for them by searching for workplaces to work in.">
    <title>Careersearch</title>
    <link rel="icon" href="img/logo.PNG">
    <style>
        body{
            background-image:url('img/first_img.JPG');
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-size:100% 100%;
            font-family: sans-serif;
            overflow: hidden;
            
        }
        .load-page{
            position: fixed;
            top:0;
            left:0;
            background:#fff;
            width:100%;
            height:100%;
        }
        .load-page img{
            position: absolute;
            width:80px;
            height:80px;
            border-radius:5px;
            top:45%;
            left:50%;
            transform:translate(-50%,-50%);
        }
        .load-page .loader{
            position: absolute;
            top:55%;
            left:50%;
            transform:translate(-50%,-50%);
            width:100px;
            height:5px;
            border-radius:5px;
            background:rgba(0,0,0,.2);
            overflow:hidden;
            z-index: -1;
        }
        .load-page .loader .load{
            position: absolute;
            background:#000;
            animation-name:loader;
            animation-duration:1s;
            animation-iteration-count:infinite;
            height:100%;
        }
        @keyframes loader{
            0%{left:0}
            100%{left:100%}

        }
        .btn{
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            flex-wrap:wrap;
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: center;
        }
        .btn button{
            margin: 80px 130px;
            min-width: 146px;
            background-color: #000;
            min-height: 20px;
            outline: none;
            border: none;
            color: #fff;
            padding: 12px 23px;
            border-radius: 3px;
            cursor: pointer;
            transition: .6s;

        }
        .btn button:hover{
            background-color:rgba(0,0, 0, .85)
        }
    </style>
</head>
<body>
    <?php
    if(isset($_SESSION['worker'])){
        header("location:Accounts/worker/");
    }elseif(isset($_SESSION['workplace'])){
        header("location:Accounts/workplace/");
    }
    ?>
    <div class="btn">
        <button onclick="window.location.href='registration/workplace/login.php'">Workplace</button>
        <button onclick="window.location.href='registration/worker/login.php'">Worker</button>
    </div>
    <div class="load-page" id="loader">
        <img src="img/logo.PNG">
        <div class="loader">
            <span class="load">loader</span>
        </div>
    <script>
        document.onreadystatechange = function() {
      if (document.readyState !== "complete") {
        document.querySelector("body").style.visibility = "hidden";
        document.querySelector("#loader").style.visibility = "visible";
      } else {
        setTimeout(() => {
            document.querySelector("body").style.visibility = "visible";
            document.querySelector("#loader").style.visibility = "hidden";
        }, 1000);
      }
    };
    </script>
</body>
</html>