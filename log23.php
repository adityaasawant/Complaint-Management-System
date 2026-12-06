<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sample1";


// Create connection
$conn = new mysqli($servername, $username, $password,$dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully to database log23";

$email = $_POST['Email1'];
$password = $_POST['password1'];

$stmt = mysqli_prepare($conn, "select name from policetable where pid = ? && ppassword = ?");
mysqli_stmt_bind_param($stmt, "ss", $email, $password);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$num = mysqli_num_rows($result);

$row = mysqli_fetch_assoc($result);
$lognm = $row['name'];


if($num == 1)
{ ?>
        <script> var a = '<?php echo $lognm; ?>';
        alert('Welcome  '+a);
        window.location='p-dashboard.php';
        </script>
<?php
}
else
{
echo "<script> alert('Invalid Email Address');window.location='index.php';</script>";
}

?>