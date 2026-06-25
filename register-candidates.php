
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// ONLY check login, but DO NOT redirect to non-existing folders

//echo "REGISTER PAGE OPEN";
//exit();



?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Placement Portal</title>

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">

  <link rel="stylesheet" href="css/AdminLTE.min.css">
  <link rel="stylesheet" href="css/_all-skins.min.css">
  <link rel="stylesheet" href="css/custom.css">
</head>

<body class="hold-transition skin-green sidebar-mini">

<?php include 'uploads/register_page_header.php'; ?>

<div class="wrapper">
  <div class="content-wrapper" style="margin-left: 0px;">

    <section class="content-header">
      <div class="container">

        <div class="row latest-job margin-top-50 margin-bottom-20 bg-white">

          <h3 class="text-center margin-bottom-20">Create Your Profile</h3>

          <form method="post" id="registerCandidates" action="adduser.php" enctype="multipart/form-data">

            <!-- LEFT SIDE -->
            <div class="col-md-6">

              <input class="form-control input-lg" type="text" name="fname" placeholder="First Name *" required><br>
              <input class="form-control input-lg" type="text" name="lname" placeholder="Last Name *" required><br>
              <input class="form-control input-lg" type="text" name="email" placeholder="Email *" required><br>

              <textarea class="form-control input-lg" name="aboutme" placeholder="About yourself *" required></textarea><br>

              <input class="form-control input-lg" type="date" id="dob" name="dob"><br>
              <input class="form-control input-lg" type="text" id="age" name="age" readonly><br>

              <input class="form-control input-lg" type="text" name="qualification" placeholder="Qualification"><br>
              <input class="form-control input-lg" type="text" name="stream" placeholder="Stream"><br>

              <button class="btn btn-success btn-block">Register</button>

              <?php if (isset($_SESSION['registerError'])) { ?>
                <p style="color:red;">Email Already Exists</p>
              <?php unset($_SESSION['registerError']); } ?>

              <?php if (isset($_SESSION['uploadError'])) { ?>
                <p style="color:red;"><?php echo $_SESSION['uploadError']; ?></p>
              <?php unset($_SESSION['uploadError']); } ?>

            </div>

            <!-- RIGHT SIDE -->
            <div class="col-md-6">

              <input class="form-control input-lg" type="password" id="password" name="password" placeholder="Password *" required><br>
              <input class="form-control input-lg" type="password" id="cpassword" name="cpassword" placeholder="Confirm Password *" required><br>

              <div id="passwordError" style="display:none;color:red;">
                Password Mismatch
              </div><br>

              <input class="form-control input-lg" type="text" name="contactno" placeholder="Phone"><br>
              <textarea class="form-control input-lg" name="address" placeholder="Address"></textarea><br>
              <input class="form-control input-lg" type="text" name="city" placeholder="City"><br>
              <input class="form-control input-lg" type="text" name="state" placeholder="State"><br>

              <textarea class="form-control input-lg" name="skills" placeholder="Skills"></textarea><br>

              <input class="form-control input-lg" type="text" name="designation" placeholder="Designation"><br>

              <label>Resume (PDF only)</label>
              <input type="file" name="resume" class="form-control" required>

            </div>

          </form>

        </div>

      </div>
    </section>

  </div>
</div>

<!-- JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>


<script>
$('#dob').on('change', function () {

    let today = new Date();
    let birth = new Date($(this).val());

    let age = today.getFullYear() - birth.getFullYear();

    let m = today.getMonth() - birth.getMonth();

    if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) {
        age--;
    }

    $('#age').val(age);
});

//$("#registerCandidates").on("submit", function(e){
    //if ($('#password').val() != $('#cpassword').val()) {
       // e.preventDefault();
        //$('#passwordError').show();
   // }
//});
</script>

</body>
</html>