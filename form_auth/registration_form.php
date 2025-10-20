<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $_SESSION['username'] = $email;
    echo "
    <script>
        let data = {
            email: '$email',
            password: '$password'
        };
        let exData = localStorage.getItem('userData');
        // console.log(exData , 'sadsa')
        let newData = [];
        if(exData){
            JSON.parse(exData).forEach((data) => {
                console.log(data , 'data');
                   if (data.email === '$email') {
                    alert('already exist');
                    window.location.href = 'login.php';
                    exit();
                }
            })
            newData = JSON.parse(exData);
        }
        
        newData.push(data);
        localStorage.setItem('userData', JSON.stringify(newData));
        window.location.href = 'login.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Registration Form</title>
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        form {
            background: #fff;
            padding: 2rem 2.5rem;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 350px;
        }

        h3 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.2s ease;
        }

        input:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.1);
        }

        #pass_match {
            display: block;
            font-size: 0.9rem;
            height: 18px;
            color: #dc3545;
            text-align: center;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

    <form method="POST" action="">
        <h3>Register</h3>

        <input type="email" id="email" name="email" placeholder="Enter email" required><br>
        <input type="password" id="pass" name="password" placeholder="Enter password" required><br>
        <input type="password" id="confirm_pass" name="confirm_password" placeholder="Confirm password" required><br>
        <span id="pass_match"></span><br>

        <button type="submit">Register</button>
    </form>

    <script>
        let pass = document.getElementById('pass');
        let confirm_pass = document.getElementById('confirm_pass');
        let pass_match = document.getElementById('pass_match');

        confirm_pass.addEventListener('input', () => {
            if (confirm_pass.value === "") {
                pass_match.innerText = "";
            } else if (pass.value === confirm_pass.value) {
                pass_match.innerText = "matched";
                pass_match.style.color = 'green'
            } else {
                pass_match.innerText = "doesn't match";
            }
        });

    </script>

</body>

</html>