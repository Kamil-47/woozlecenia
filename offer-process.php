<?php
session_start();

require 'dbcon.php';
include 'user-set.php';
include 'crypting_id.php';

if (isset($_POST['approve_order']))
{
  $approve_id = $_POST['approve_order'];
  if ($approve_id) {
    $approve_id = decryptId($approve_id, $saltKey);
  }

  $zlecenie_id = mysqli_real_escape_string($con, $approve_id);
  $sql = "UPDATE zlecenia SET validator = 1 WHERE id = ?";
  $stmt = $con->prepare($sql);

  if (!$stmt) {
    die("Błąd zapytania: " . $con->error);
  }

  $stmt->bind_param("i", $zlecenie_id);
  $stmt->execute();

  if ($stmt->affected_rows > 0) 
  {
    $_SESSION['message'] = "Zlecenie zostało zatwierdzone!";
    header("Location: account-admin.php");
    exit(0);
  } else 
  {
    $_SESSION['message'] = "UPS! Coś poszło nie tak. Spróbuj ponownie.";
    header("Location: account-admin.php");
    exit(0);
  }
}

if (isset($_POST['delete_order']))
{
  $delete_id = $_POST['delete_order'];
  if ($delete_id) {
    $delete_id = decryptId($delete_id, $saltKey);
  }

  $zlecenie_id = mysqli_real_escape_string($con, $delete_id);

  $query = "DELETE FROM zlecenia WHERE id=$zlecenie_id";
  $query_run = mysqli_query($con, $query);

  if ($user['user_type'] == "admin") {
    if ($query_run) {
      $_SESSION['message'] = "Zlecenie zostało usunięte!";
      header("Location: account-admin.php");
      exit(0);
    } else {
      $_SESSION['message'] = "UPS! Coś poszło nie tak. Spróbuj ponownie.";
      header("Location: account-admin.php");
      exit(0);
    }
  } else {
    if ($query_run) {
      $_SESSION['message'] = "Zlecenie zostało usunięte!";
      header("Location: account.php");
      exit(0);
    } else {
      $_SESSION['message'] = "UPS! Coś poszło nie tak. Spróbuj ponownie.";
      header("Location: account.php");
      exit(0);
    }
  }
}


if (isset($_POST['update_order']))
{
  $zlecenie_id = mysqli_real_escape_string($con, $_POST['zlecenie_id']);

  $type = mysqli_real_escape_string($con, $_POST['type']);
  $title = mysqli_real_escape_string($con, $_POST['title']);
  $job_description = mysqli_real_escape_string($con, $_POST['job_description']);
  $salary = mysqli_real_escape_string($con, $_POST['salary']);
  $name = mysqli_real_escape_string($con, $_POST['name']);
  $company_description = mysqli_real_escape_string($con, $_POST['company_description']);
  $email = mysqli_real_escape_string($con, $_POST['email']);
  $phone = mysqli_real_escape_string($con, $_POST['phone']);

  $query = "UPDATE zlecenia SET type='$type', title='$title', job_description='$job_description', salary='$salary', name='$name', company_description='$company_description', email='$email', phone='$phone', validator = 0 WHERE id='$zlecenie_id' ";
  $query_run = mysqli_query($con, $query);

  if ($query_run) 
  {
    $_SESSION['message'] = "Twoje zlecenie zostało zaktualizowane! <br> Zostanie dodane z powrotem do serwisu, po przejściu weryfikacji.";
    header("Location: account.php");
    exit(0);
  } else 
  {
    $_SESSION['message'] = "UPS! Coś poszło nie tak. Spróbuj ponownie.";
    header("Location: account.php");
    exit(0);
  }
}


$mysqli = require __DIR__ . "/dbcon.php";

  $sql = "SELECT id FROM users WHERE id = {$_SESSION["user_id"]}";

  $result = $mysqli->query($sql);

  $user = $result->fetch_assoc();

if (isset($_POST['save_order']))
{
  $user_id = $user["id"];
  $type = mysqli_real_escape_string($con, $_POST['type']);
  $title = mysqli_real_escape_string($con, $_POST['title']);
  $job_description = mysqli_real_escape_string($con, $_POST['job_description']);
  $salary = mysqli_real_escape_string($con, $_POST['salary']);
  $name = mysqli_real_escape_string($con, $_POST['name']);
  $company_description = mysqli_real_escape_string($con, $_POST['company_description']);
  $email = mysqli_real_escape_string($con, $_POST['email']);
  $phone = mysqli_real_escape_string($con, $_POST['phone']);

  $query = "INSERT INTO zlecenia (user_id, type,	title,	job_description,	salary,	name,	company_description,	email,	phone) VALUES 
    ('$user_id', '$type', '$title', '$job_description', '$salary', '$name', '$company_description', '$email', '$phone')";

  $query_run = mysqli_query($con, $query);
  if ($query_run) 
  {
    $_SESSION['message-approve'] = "Twoje zlecenie zostało dodane! <br> Pojawi się w ogłoszeniach w ciągu 24h, gdy przejdzie weryfikację. ";
    header("Location: account.php");
    exit(0);
  } else 
  {
    $_SESSION['message'] = "UPS! Coś poszło nie tak. Spróbuj ponownie.";
    header("Location: account.php");
    exit(0);
  }
}

?>