<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engbino 4thLaAct</title>
</head>
<style>

body{
    font-family: Arial;
    background:#f4f6f9;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    background-color: #000000;
}

.form-container{
    background: #0000002d;
    padding:30px;
    width:600px;
    border-radius:10px;
    box-shadow:0 4px 50px rgba(0, 225, 255, 0.2);
    color: rgb(0, 132, 150);
    
}



h2{
    text-align:center;
    margin-bottom:20px;
    color: rgb(0, 255, 200);
}

input[type=text],
input[type=number],
input[type=email],
textarea{
    width:100%;
    padding:8px;
    margin:5px 0 15px 0;
    border:1px solid #000000;
    border-radius:5px;
}

textarea{
    resize:none;
}

.gender,
.hobbies{
    margin-bottom:15px;
}

.button-group{
    display:flex;
    gap:10px;
}

button{
    width:100%;
    padding:10px;
    background:rgba(0, 225, 255, 0.2);
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#2980b9;
}

.reset-btn{
    background:rgba(255, 0, 212, 0.25);
}

.reset-btn:hover{
    background:rgba(255, 0, 212, 0.47);
}

</style>



<body>

<div class="form-container">

<h2>CREATE PROFILE</h2>

<form action="profile.php" method="POST" enctype="multipart/form-data">

-Full Name-
<input type="text" name="fullname" required>

-Age-
<input type="number" name="age" required>

-Course / Program-
<input type="text" name="course" required>

-Email Address-
<input type="email" name="email" required>

<div class="gender">
-Gender-<br>
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
</div>

<div class="hobbies">
-Hobbies-<br>
<input type="checkbox" name="hobbies[]" value="Reading"> Reading
<input type="checkbox" name="hobbies[]" value="Gaming"> Gaming
<input type="checkbox" name="hobbies[]" value="Sports"> Sports
<input type="checkbox" name="hobbies[]" value="Music"> Music
<input type="checkbox" name="hobbies[]" value="Travel"> Travel
</div>

-A Short Biography-
<textarea name="bio" rows="4"></textarea>

-Upload Your Profile Image-
<br></br>
<input type="file" name="profile_image"><br><br>

<div class="button-group">
    <button type="reset" class="reset-btn">Reset</button>
    <button type="submit" name="submit">Check Profile</button>
</div>

</form>

</div>

</body>
</html>