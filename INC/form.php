<?php 


$erros = [
    'FirstnameError' => '',
    'lastnameError'  => '',
    'emailError'     => '',
];

$firstname = '';
$lastname  = '';
$email     = '';

if (isset($_POST['submit'])) {
    // Get values from form
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname'] ?? '');
    $lastname  = mysqli_real_escape_string($conn, $_POST['lastname'] ?? '');
    $email     = mysqli_real_escape_string($conn, $_POST['email'] ?? '');

    // Validation
    if (empty($firstname)) {
        $erros['FirstnameError'] = 'Please enter first name';
    }

    if (empty($lastname)) {
        $erros['lastnameError'] = 'Please enter last name';
    }

    if (empty($email)) {
        $erros['emailError'] = 'Please enter email';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros['emailError'] = 'Please enter a valid email';
    }

    // Only insert if no errors
    if (!array_filter($erros)) {
        $sql = "INSERT INTO users (FirstName, LastName, Email) 
                VALUES ('$firstname', '$lastname', '$email')";

        if (mysqli_query($conn, $sql)) {
            header('Location: index.php');
            exit;
        } else {
            echo 'Error: ' . mysqli_error($conn);
        }
    }
}





?>