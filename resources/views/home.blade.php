<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outsiders officialweb</title>
    <style>
        *{
            margin: 0;
            padding : 0;
            box-sizing: border-box;
        }
        body{
            font-family: Arial, helvetica, sans-serif;
            line-height: 1.6;
            color: #222;
        }
        header{
            background-color: #126912;
            color: white;
            padding: 20px 8%;
        }
        nav{
            display: flex;
            /*position: fixed;*/
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        nav h2{
            font-size: 22px;
        }
        nav ul{
            display: flex;
            list-style: none;
            gap: 20px;
            flex-wrap: wrap;
        }
        nav a{
            color: white;
            text-decoration: none;
        }
       .hero{
            background-color: #eaf7ec;
            padding: 100px 8%;
            text-align: center;
        }
        .hero h1{
            font-size: 42px;
            margin-bottom: 15px;
            color: #126912;
        }
        .hero p{
            max-width: 650px;
            margin: 0 auto 25px;
        }
        .button{
            display: inline-block;
            padding: 12px 25px;
            background-color: #126912;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .about{
            padding :60px 8% ;
            text-align: center;
        }
        .about p{
            margin-bottom: 20px;
            color: #126912;
        }
        .programmes{
            padding: 60px 8%;
            background-color: #eaf7ec;
            text-align: center;
        }
        .programme-list{
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 25px;
        }
        .programme{
            background-color: white;
            padding: 30px;
            width: 250px;
            border-radius: 8px;
            box-shadow: 0 2px 10px #000015;
        }
        footer{
            background-color: #126912;
            color: white;
            padding: 20px;
            text-align: center;
        }
        @media(max-width:600px){
            nav{
                flex-direction:column;
            }
            nav ul{
                justify-content: center;
            }
            .hero h1{
                font-size: 30px;
            }
        }
    </style>
</head>
<body>
    <header>
    <nav>    
    <h1>Outsiders Club</h1>
    <ul>
        <li><a href="">Home</a></li>
        <li><a href="">About</a></li>
        <li><a href="">Program</a></li>
        <li><a href="">Contact</a></li>
    </ul>
</nav>
</header>
<section class="hero">
    <h1>Welcome to the Outsider Club</h1>
    <p>We talk <i>Shit</i> <i>Crap</i>, and at the same time try to make <i>Sense</i> of all of it.</p>
    <a href="#"class="button">Explores our programs</a>
</section>
<section class="about" id= "about">
 <h1>About Our Club</h1>
 <p>Outsiders Club help young youths,teens and young adults type or voice out thier perspective of life </p>
</section>
<section class="programmes" id= "programmes">
<h2 class="programmes" id="programmes">Programmes</h2>
<div class="programme-list">
    <div class="programme">
        <h3>Computer science</h3>
        <p>Learn computing and software development</p>
    </div>
    <div class="programme">
        <h3>Software Engineering</h3>
        <p>Build Modern software Application</p>
    </div>
    <div class="programme">
        <h3>Cyber Security</h3>
        <p>Learn to protect digital application </p>
    </div>
</div>
</section>
<footer id="content">
    <h3>Outsiders club</h3>
    <p>Email:raphavictory9@gmail.com</p>
    <p>Phone : +234 8162325502</p>
    <p>
        &copy;2026 OUTSIDERS CLUB. All right reserved
    </p>
</footer>
</html>
