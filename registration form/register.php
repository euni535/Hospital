<!DOCTYPE html>
<html>
<head>
    <title>Causes Of Malaria Registration Form</title>
    <style>
        body{
            font-family: Arial;
            background-color: #e6f2ff;
        }

        .form-container{
            width: 40%;
            margin: 50px auto;
            background: white;
            padding: 25px;
            box-shadow: 0px 0px 10px gray;
        }

        h2{
            text-align: center;
            color: #003366;
        }

        input{
            width: 100%;
            padding: 8px;
            margin: 8px 0;
        }

        .radio-group{
            margin: 10px 0;
        }

        button{
            padding: 10px;
            width: 48%;
            border: none;
            margin-top: 10px;
        }

        .submit-btn{
            background-color: #0077b6;
            color: white;
        }

        .reset-btn{
            background-color: gray;
            color: white;
        }
    </style>
</head>
<body>

<div class="form-container">

<h2>Causes Of Malaria Registration Form</h2>

<form action="malaria_insert.php" method="POST">

    <label>First Name</label>
    <input type="text" name="firstname" required>

    <label>Second Name</label>
    <input type="text" name="secondname" required>

    <label>Phone Number</label>
    <input type="tel" name="phone" pattern="[0-9]{10}" placeholder="07XXXXXXXX" required>

    <label>Gender</label>
    <div class="radio-group">
        <input type="radio" name="gender" value="Male" required> Male
        <input type="radio" name="gender" value="Female" required> Female
    </div>

    <label>Age</label>
    <input type="number" name="age" min="18" max="100" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Confirm Password</label>
    <input type="password" name="confirm_password" required>

    <button type="submit" name="submit" class="submit-btn">Submit</button>
    <button type="reset" class="reset-btn">Reset</button>

</form>

</div>

</body>
</html>