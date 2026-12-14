<?php
$courses = ["title" => "HTML",
            "description" => "Root Coding",
            "imgsrc" => "",
            ],
            ["title" => "CSS",
            "description" => "Styling",
            "imgsrc" => ""],
            ["title" => "JavaScript",
            "description" => "Function of Website",
            "imgsrc" => ""];
            
            foreach($courses as courses){
                echo $cource["title"];
                echo $cource["description"];
                echo $cource["imgsrc"];
            }

            

?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <h2>Learning Hub</h2>
        <div class="links">
            <a href="#">Home</a>
            <a href="#">About</a>
            <a href="#">Contact</a>
        </div>
    </nav>
    <div class="container">
        <aside class="sidebar">
            <h3>Courses</h3>
            <a href="https://www.w3schools.com//html">HTML</a>
            <a href="https://www.w3schools.com//css">CSS</a>
            <a href="https://www.w3schools.com//JavaScript">JavaScript</a>
            <a href="https://www.w3schools.com/python/">Python</a>
        </aside>
        <main class="content">
            <h1>Welcome Everyone </h1>
            <p>Learn new skills and improve your knowledge.</p>
            <section>
                <h2>Audio Learning</h2>
                <p>Listen to learning materials.</p>
                <audio controls>
                    <source src="./sound.mp3" type="audio/mpeg">
                </audio>
            </section>
            <section>
                <h2>video Learning</h2>
                <p>watch educational videos</p>
                <video width="350" controls>
                    <source src="./video.mp4" type="video/mp4">
                </video>
            </section>
        </main>
    </div>
    <footer>
        <p> 2027 My Learning Hub</p>
    </footer>
</body>
</html>
