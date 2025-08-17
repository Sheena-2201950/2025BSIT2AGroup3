
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medify Healthcare</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        a {
            text-decoration: none; 
            color: white; 
        }
        a:hover {
            text-decoration: none; 
            color: #a9a9f1ff; 
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        header {
            background-color: #4A90E2;
            display: flex;
            justify-content: space-between;
            padding: 20px 40px;
            height: 80px; 
            align-items: center;
            color: #ffffffff;
        }
        .logo {
            display: flex;
            align-items: center; 
            max-width: 320px;
            height: 100%; 
        }

        .logo h1 {
            margin: 0;
            font-weight: 600;
        }

        nav ul {
            list-style: none;
            display: flex;
            padding: 0;
        }

        nav ul li {
            margin: 0 40px;
            font-weight: 500;
            cursor: pointer;
            font-size: 30px;
        }
        
        .body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #E0E0F4;
        }

        .background-container {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .background-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;  
        }

        .content-overlay {
            position: relative;
            text-align: center;
            color: white;
            padding: 2rem;
            max-width: 800px;
            border-radius: 16px;
        }

        .logo-container {
            margin-bottom: 1.5rem;
        }

        .Icon-container {
            background-color: #C4C4E8;
            border-radius: 4ch;
        }

        .Icon {
            max-width: 100px;
            height: 80px;
            padding: 10px;
        }

        .separator {
            height: 25px; 
            background-color: white; 
            margin: 0;
        }

        .logo {
            max-width: 320px;
            height: 300px;
        }

        .h1 {
            font-size: 3.5rem;
            margin-bottom: 0.8rem;
            font-weight: 700;
            letter-spacing: 2px;
            color: #000094;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .p {
            font-size: 1.5rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            font-weight: 300;
            color: #000094;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        }

        .welcome-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
        }
        .welcome-content{
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            justify-content: center;
            padding-bottom: 20px;
            margin-bottom: 5%;
            margin-top: 5%;
        }

        .Option-container {
            padding: 1rem;
            background-color: rgb(255, 255, 255);
            border-radius: 2ch;
            border-style: solid;
            border-color: #000094;
        }
        .Option-container:hover{
            padding: 1rem;
            border-radius: 2ch;
            border-style: solid;
            border-color: #9f9fde;
            background-color: #C4C4E8;
            transform: scale(1.1);
        }

        .h2 {
            font-size: 2.5rem;
            color: #5454B8;
            margin-bottom: 0.5rem;
        }

        .h4 {
            font-size: 1.5rem;
            color: #5454B8;
        }
        a{
            text-decoration: none;
        }
    </style>
</head>

    <body class="body">
        <?php require 'Header.php'; ?>
        
        <div class="background-container">
            <img class="background-image" src="MEDIFY.png" alt="background">
            <div class="content-overlay">
                <div class="logo-container">
                    <img class="logo" src="LOGO.png" alt="Medify logo">
                    <h1 class="h1">Medify</h1>
                    <p class="p">Prepared Staff, Timely Response,<br>Better Outcomes</p>
                    <div class="Icon-container">
                        <img class="Icon" src="hospital.png" alt="Medify logo">
                        <img class="Icon" src="hospitalbed.png" alt="Medify logo">
                        <img class="Icon" src="medicalteam.png" alt="Medify logo">         
                    </div>
                </div>
            </div>
        </div> 
        <div class="separator"></div> 
        <div class="welcome-container">
            <h2 class="h2">Welcome to Medify</h2>
            <h4 class="h4">Group 3</h4>
            <div class="welcome-content">
                <a href="PatientsRecords.php"><div class="Option-container">
                    <img class="Icon" src="Docslogo.png" alt="Medify logo">
                    <p class="p"><b>Patients Records</b></p>
                </div></a>
                <a href="beds.php"><div class="Option-container">
                    <img class="Icon" src="BedLogo.png" alt="Medify logo">
                    <p class="p"><b>Bed Management</b></p>
                </div></a>
                <a href="Message.php"><div class="Option-container">
                    <img class="Icon" src="Messagelogo.png" alt="Medify logo">
                    <p class="p"><b>Staff Messenger</b>
                </div></a>
            </div>
        </div>
    </body>

</html>
