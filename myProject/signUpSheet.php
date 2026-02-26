<?php
session_start(); //set session variables after validated input

$conn = new mysqli("localhost", "root", "", "proj_db");

if($conn->connect_error) {
    die("Connect failed: " . $conn->connect_error);
}

$errors = [];  
//Using an array to display all errors is industry standard. 
//Users hate fixing one error each submission.

//the validation will only be accessed when POSTed to this page
// this file posts to itself for form validation before submition
if ($_SERVER['REQUEST_METHOD']==='POST') {

    //use trim when you recieve user input. It removes leading and trailing spaces.
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $is_student = isset($_POST['is_student']) ? 1 : 0;


    //make sure email follows PHP email guidlines using 
    //PHP Constant FILTER_VALIDATE_EMAIL
    //filter_var() is a function that is used to 'check' integers, emails, etc.
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false)  {
        $errors[] = "This email does not meet PHP standards.";
    } 

    //My custom validation: their email has to have .edu if they checked they are a student.
    //They'll get student deals.
    //preg_match = “Perl Regular Expression match”
    if ($is_student && !preg_match('/\.edu$/', $email)) {
        $errors[] = "Checked \"You are a student\" but you need to input a .edu student email. Ex: student11234@mySchool.edu";
    }

    if (strlen($password)<8) {
        $errors[] = "Password must be 8 or more characters long";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    
    // Check if username already exists. We have made the username column unique so that there can be no duplicates.
    $stmt = $conn->prepare("SELECT username FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    //Database has been updated that this can't happen but we'll keep it just in case
    if ($stmt->num_rows > 0) {
    $errors[] = "This username is already taken.";
    }
    $stmt->close();
    

    //In php password_hash() uses salting. So you need to use password_verify()
    //for php to hash the logging in password with the same salt that the stored password used.
    //So basically don't do manual salting. Just use the built in stuff.
    if (empty($errors)) {

        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare("
            INSERT INTO users
                (username, password_hash, email, is_student)
            VALUES
                (?, ?, ?, ?)
        ");

        $stmt->bind_param("sssi", $username, $password_hash, $email, $is_student);
        $stmt->execute();
        $stmt->close();

        $stmt = $conn->prepare("
            SELECT 
                user_id
            FROM
                users
            WHERE
                username = ?
        ");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($user_id);
        $stmt->fetch();
        $stmt->close();

        $_SESSION['user_id'] = $user_id;        
        $_SESSION['username'] = $username;
        header("Location: home.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <style>
        body {
            background-color: #444e98ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background-color: #fff;
            padding: 20px 25px;
            border: 1px solid #2a00d3ff;
            border-radius: 5px;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 7px;
            margin-top: 5px;
        }

        button {
            margin-top: 15px;
            width: 100%;
            padding: 8px;
            background-color: #007BFF;
        }

        button:hover {
            background-color: #18a826ff;
        }
    </style>
</head>
<body>

<div class="login-box">

<h2>Sign Up Form</h2>

<form method="POST" action="signUpSheet.php">

        <label>Email:</label>
    <!-- 
    I am not using type=email because I want to validate it with PHP
    
    We need some PHP magic in here so that if the page gets reloaded and there is an error
     The user won't have to retype everything. So we will say 'if $email exists, display it as the value' 
     
     It is called a "Sticky Form" pattern
     
     Our PHP code will use code style: condition ? value_if_true : value_if_false 

     and the htmlspecialchars() is so that people can't do any funny business. like say
     <script>alert('hacked')</script>
     Example of a Cross-Site Scripting (XSS) attack.
     We don't really need it for this project but I'm trying to practice Industry Standard.
     -->
        <input type="text" name="email" 
        value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">

        <label>Create username:</label>
        <input type="text" name="username"
        value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>"
        required>

        <label>Create password:</label>
        <input type="password" name="password" required>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required>

        <label>
            <!--We don't need a "value=" for this. You literally just say 
            'checked' in the input elt.-->
            <input type="checkbox" name="is_student"
                <?php echo isset($is_student) && $is_student ? 'checked' : ''; ?>>
            I am a student
        </label>

    <button type="submit">Sign Up</button>
</form>


<?php 
//This will display if the errors array has anything in it
//It will not display the first time we run the page.
if (!empty($errors)): 
?>

    <div class="error">
        <ul>
            <!-- foreach acts like the js foreach -->
            <?php foreach ($errors as $err): ?>
                
                <li><?php echo htmlspecialchars($err); ?></li>

            <?php endforeach; ?>
            <!-- we need the endforeach because we are using a lot of html. If it
             was pure php we wouldnt need that line and just use curly brackets -->
        </ul>
    </div>


<?php endif; ?>

</div>


</body>
</html>