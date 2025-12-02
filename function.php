<?php include("connection/config.php"); ?>

<?php

////////////////////////////////////////////////////////////// destination //////////////////////////////////////////////////

if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'destptourenquiry') {
   $airpackageidenq = $_POST['airpackageid'];
   $airpackagenmenq = $_POST['airpackagenm'];
   $cid = $_POST['cid'];
   $name = $_POST['tob_name'];
   $email = $_POST['tob_email'];
   $phone = $_POST['tob_phone'];
   $mess = $_POST['mess'];
   $mess = mysqli_real_escape_string($mysqli, htmlentities($_REQUEST['mess']));
   $price = $_POST['price'];
   $enqdt = date('d-m-Y');

   $destination_sql = $mysqli->query("SELECT * FROM `nationalpcat` where `id`='$cid'");
   $destination_sql_row = mysqli_fetch_array($destination_sql);
   $cnm = $destination_sql_row['name'];

   $bookingenqury = $mysqli->query("INSERT INTO `tourenquiry` (`nationalcatid`,`package_id`,`package_name`,`name`,`email`,`phone`,`message`,`enq_date`,`price`,`status`) VALUES ('$cid','$airpackageidenq','$airpackagenmenq','$name','$email','$phone','$mess','$enqdt','$price','0')");

   if ($bookingenqury) {
      echo 'destsuccessenq';
      // $to = "";
      //                $from=$email;
      //                $subject="Destination Enquery";
      //                $body = "Category:$cnm \r\n</br> Package_Name: $airpackagenmenq \r\n</br> Name: $name \r\n</br> Email: $email \r\n</br> Phone:$phone \r\n</br> Message:$message \r\n</br> Enq Date:$enqdt";

      //                $headers = "MIME-Version: 1.0" . "\r\n";
      //                $headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
      //                $headers .= "From:".$from."";

      //                if(mail($to, $subject, $body, $headers))
      //                {
      //                    echo 'npsuccessenq';
      //                }
      //                else {
      //                    echo 'fail';
      //                }

   } else {
      echo "fail";
   }
}

///////////////////////////////////////////////////////////////////////////////////////////////////////

//////////////////////////////////////////////////// safari /////////////////////////////////////////////

if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'safaptourenquiry') {
   $airpackageidenq = $_POST['airpackageid'];
   $airpackagenmenq = $_POST['airpackagenm'];
   $cid = $_POST['cid'];
   $name = $_POST['tob_name'];
   $email = $_POST['tob_email'];
   $phone = $_POST['tob_phone'];
   $mess = $_POST['mess'];
   $mess = mysqli_real_escape_string($mysqli, htmlentities($_REQUEST['mess']));
   $price = $_POST['price'];
   $enqdt = date('d-m-Y');

   $destination_sql = $mysqli->query("SELECT * FROM `safaricatparent` where `id`='$cid'");
   $destination_sql_row = mysqli_fetch_array($destination_sql);
   $cnm = $destination_sql_row['name'];

   $bookingenqury = $mysqli->query("INSERT INTO `safarienquiry` (`nationalcatid`,`package_id`,`package_name`,`name`,`email`,`phone`,`message`,`enq_date`,`price`,`status`) VALUES ('$cid','$airpackageidenq','$airpackagenmenq','$name','$email','$phone','$mess','$enqdt','$price','0')");

   if ($bookingenqury) {
      echo 'safsuccessenq';
      // $to = "";
      //                $from=$email;
      //                $subject="Destination Enquery";
      //                $body = "Category:$cnm \r\n</br> Package_Name: $airpackagenmenq \r\n</br> Name: $name \r\n</br> Email: $email \r\n</br> Phone:$phone \r\n</br> Message:$message \r\n</br> Enq Date:$enqdt";

      //                $headers = "MIME-Version: 1.0" . "\r\n";
      //                $headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
      //                $headers .= "From:".$from."";

      //                if(mail($to, $subject, $body, $headers))
      //                {
      //                    echo 'npsuccessenq';
      //                }
      //                else {
      //                    echo 'fail';
      //                }

   } else {
      echo "fail";
   }
}

/////////////////////////////////////////////////////////////////////////////////////////////////////


///////////////////////////////////////////////// trekking ///////////////////////////////////////

if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'trekkptourenquiry') {
   $airpackageidenq = $_POST['airpackageid'];
   $airpackagenmenq = $_POST['airpackagenm'];
   $cid = $_POST['cid'];
   $name = $_POST['tob_name'];
   $email = $_POST['tob_email'];
   $phone = $_POST['tob_phone'];
   $mess = $_POST['mess'];
   $mess = mysqli_real_escape_string($mysqli, htmlentities($_REQUEST['mess']));
   $price = $_POST['price'];
   $enqdt = date('d-m-Y');

   $destination_sql = $mysqli->query("SELECT * FROM `trekkdestination` where `id`='$cid'");
   $destination_sql_row = mysqli_fetch_array($destination_sql);
   $cnm = $destination_sql_row['name'];

   $bookingenqury = $mysqli->query("INSERT INTO `trekkenquiry` (`nationalcatid`,`package_id`,`package_name`,`name`,`email`,`phone`,`message`,`enq_date`,`price`,`status`) VALUES ('$cid','$airpackageidenq','$airpackagenmenq','$name','$email','$phone','$mess','$enqdt','$price','0')");

   if ($bookingenqury) {
      echo 'trekksuccessenq';
      // $to = "";
      //                $from=$email;
      //                $subject="Destination Enquery";
      //                $body = "Category:$cnm \r\n</br> Package_Name: $airpackagenmenq \r\n</br> Name: $name \r\n</br> Email: $email \r\n</br> Phone:$phone \r\n</br> Message:$message \r\n</br> Enq Date:$enqdt";

      //                $headers = "MIME-Version: 1.0" . "\r\n";
      //                $headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
      //                $headers .= "From:".$from."";

      //                if(mail($to, $subject, $body, $headers))
      //                {
      //                    echo 'npsuccessenq';
      //                }
      //                else {
      //                    echo 'fail';
      //                }

   } else {
      echo "fail";
   }
}

/////////////////////////////////////////////beach////////////////////////////////////////////////////////

if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'bikiptourenquiry') {
   $airpackageidenq = $_POST['airpackageid'];
   $airpackagenmenq = $_POST['airpackagenm'];
   $cid = $_POST['cid'];
   $name = $_POST['tob_name'];
   $email = $_POST['tob_email'];
   $phone = $_POST['tob_phone'];
   $mess = $_POST['mess'];
   $mess = mysqli_real_escape_string($mysqli, htmlentities($_REQUEST['mess']));
   $price = $_POST['price'];
   $enqdt = date('d-m-Y');

   $destination_sql = $mysqli->query("SELECT * FROM `bikingdestination` where `id`='$cid'");
   $destination_sql_row = mysqli_fetch_array($destination_sql);
   $cnm = $destination_sql_row['name'];

   $bookingenqury = $mysqli->query("INSERT INTO `bikingenquiry` (`nationalcatid`,`package_id`,`package_name`,`name`,`email`,`phone`,`message`,`enq_date`,`price`,`status`) VALUES ('$cid','$airpackageidenq','$airpackagenmenq','$name','$email','$phone','$mess','$enqdt','$price','0')");

   if ($bookingenqury) {
      echo 'bikinsuccessenq';
      // $to = "";
      //                $from=$email;
      //                $subject="Destination Enquery";
      //                $body = "Category:$cnm \r\n</br> Package_Name: $airpackagenmenq \r\n</br> Name: $name \r\n</br> Email: $email \r\n</br> Phone:$phone \r\n</br> Message:$message \r\n</br> Enq Date:$enqdt";

      //                $headers = "MIME-Version: 1.0" . "\r\n";
      //                $headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
      //                $headers .= "From:".$from."";

      //                if(mail($to, $subject, $body, $headers))
      //                {
      //                    echo 'npsuccessenq';
      //                }
      //                else {
      //                    echo 'fail';
      //                }

   } else {
      echo "fail";
   }
}





//////////////////////////////////// day trip //////////////////////////////////////

if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'daytripssptourenquiry') {
   $airpackageidenq = $_POST['airpackageid'];
   $airpackagenmenq = $_POST['airpackagenm'];
   $name = $_POST['tob_name'];
   $email = $_POST['tob_email'];
   $phone = $_POST['tob_phone'];
   $mess = $_POST['mess'];
   $mess = mysqli_real_escape_string($mysqli, htmlentities($_REQUEST['mess']));
   $price = $_POST['price'];
   $enqdt = date('d-m-Y');

   $bookingenqury = $mysqli->query("INSERT INTO `daytripsenquiry` (`package_id`,`package_name`,`name`,`email`,`phone`,`message`,`enq_date`,`price`,`status`) VALUES ('$airpackageidenq','$airpackagenmenq','$name','$email','$phone','$mess','$enqdt','$price','0')");

   if ($bookingenqury) {
      echo 'daytripssuccessenq';
      // $to = "";
      //                $from=$email;
      //                $subject="Destination Enquery";
      //                $body = "Category:$cnm \r\n</br> Package_Name: $airpackagenmenq \r\n</br> Name: $name \r\n</br> Email: $email \r\n</br> Phone:$phone \r\n</br> Message:$message \r\n</br> Enq Date:$enqdt";

      //                $headers = "MIME-Version: 1.0" . "\r\n";
      //                $headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
      //                $headers .= "From:".$from."";

      //                if(mail($to, $subject, $body, $headers))
      //                {
      //                    echo 'npsuccessenq';
      //                }
      //                else {
      //                    echo 'fail';
      //                }

   } else {
      echo "fail";
   }
}

////////////////////////////////////////////////////////////////////////////////////////


///////////////////////////////////////contact//////////////////////////////////////

if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'contact_submit') {
   $fname = $_POST['name'];
   $fname = mysqli_real_escape_string($mysqli, htmlentities($_REQUEST['name']));
   $emails = $_POST['email'];
   $phoneno = $_POST['phoneno'];
   $esubject = $_POST['esubject'];
   $message = $_POST['message'];
   $message = mysqli_real_escape_string($mysqli, htmlentities($_REQUEST['message']));
   $cdatedt = date('d-m-Y');
   $contactsub = $mysqli->query("INSERT INTO `contact` (`name`,`email`,`cno`,`message`,`subject`,`date_time`,`status`) VALUES ('$fname','$emails','$phoneno','$esubject','$message','$cdatedt','0')");

   if ($contactsub) {
      echo 'successenq';
   } else {
      echo "fail";
   }
}

/////////////////////////////////////// blog /////////////////////////////////////

if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'blogcomments') {
   $blogidds = $_POST['blogidds'];
   $fname = $_POST['fname'];
   $emailids = $_POST['emailids'];
   $blogmessage = $_POST['blogmessage'];
   $blogmessage = mysqli_real_escape_string($mysqli, htmlentities($_REQUEST['blogmessage']));
   $cdatedt = date('d-m-Y');
   $blogs_tab_sql = $mysqli->query("SELECT * FROM `blogs_tab` where `id`='$blogidds'");
   $blogs_tab_row = mysqli_fetch_array($blogs_tab_sql);
   $blog_t = $blogs_tab_row['blog_title'];

   $contactsub = $mysqli->query("INSERT INTO `reviewform` (`blogid`,`blog_title`,`fname`,`emails`,`comment`,`commentdate`,`status`) VALUES ('$blogidds','$blog_t','$fname','$emailids','$blogmessage','$cdatedt','1')");

   if ($contactsub) {
      echo 'blogsuccessenq';
   } else {
      echo "blogfail";
   }
}

//////////////////////////////////////////////Make My Trips //////////////////////////////////////////////////

if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'make_my_submit') {

   $name = $_REQUEST['name'];
   $name = mysqli_real_escape_string($mysqli, $name);
   $confirm_email = $_REQUEST['confirm_email'];
   $confirm_email = mysqli_real_escape_string($mysqli, $confirm_email);
   $number = $_REQUEST['number'];
   $number = mysqli_real_escape_string($mysqli, $number);
   $nationality = $_REQUEST['nationality'];
   $nationality = mysqli_real_escape_string($mysqli, $nationality);
   $destnm = $_REQUEST['destnm'];
   $destnm = mysqli_real_escape_string($mysqli, $destnm);

   $adults = $_REQUEST['adults'];
   $adults = mysqli_real_escape_string($mysqli, $adults);
   $childs = $_REQUEST['childs'];
   $childs = mysqli_real_escape_string($mysqli, $childs);
   $book_date = $_REQUEST['book_date'];
   $book_date = mysqli_real_escape_string($mysqli, $book_date);
   $return_date = $_REQUEST['return_date'];
   $return_date = mysqli_real_escape_string($mysqli, $return_date);
   $message = $_REQUEST['message'];
   $message = mysqli_real_escape_string($mysqli, $message);
   $date = date("j F, Y");
   // echo "INSERT INTO `makemytrip` (`name`,`email`,`phone`,`nationality`,`country`,`noadults`,`noofchilds`,`book_date`,`return_date`,`message`,`crnt_date`) VALUES ('$name','$confirm_email','$number','$nationality','$destnm','$adults','$childs','$estimatedt','$book_date','$return_date','$message','$date')";
   $booking = $mysqli->query("INSERT INTO `makemytrip` (`name`,`email`,`phone`,`nationality`,`country`,`noadults`,`noofchilds`,`book_date`,`return_date`,`message`,`crnt_date`) VALUES ('$name','$confirm_email','$number','$nationality','$destnm','$adults','$childs','$book_date','$return_date','$message','$date')");
   if ($booking) {
      echo 'success';
      // $to = "";
      //             $from=$confirm_email;
      //             $subject=" Make my Trip Enquiry";
      //             $body = " Name: $name \r\n<br/>  Phone_No: $number \r\n<br/> Email: $confirm_email \r\n<br/> Nationality: $nationality \r\n<br/> Destination Countery: $country \r\n<br/> Start Date: $book_date \r\n<br/> Return Date: $return_date\r\n<br/> Message: $message  \r\n<br/> Date of Equiry: $date";

      //             $headers = "MIME-Version: 1.0" . "\r\n";
      //             $headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
      //             $headers .= "From:".$from."";

      //             if(mail($to, $subject, $body, $headers))
      //             {
      //                echo 'success';
      //            }
      //            else {
      //                echo 'fail';
      //            }

   } else {
      echo 'fail';
   }
}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////

if (isset($_POST['searchpack'])) {
   $tourtype = $_POST['tourtype'];
   $category = $_POST['category'];
   $packagenameid = $_POST['packagenameid'];
   if ($tourtype != "" && $category != "" && $packagenameid != "") {
      if ($tourtype == "1") {
         header("location:national_packdetails.php?npid=$packagenameid");
      } else if ($tourtype == "2") {
         header("location:tour_p_details.php?tid=$packagenameid");
      } else {
         header("location:index.php");
      }
      //header("location:desttourpackage-details.php?destid=$destid&packid=$destpack");
   } else {
    alert("Something Wrong Input");
      header("location:index.php");
   }
}
?>
<?php
if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'check_tourtype') {
   $tourtype = $_REQUEST['tourtype'];
?>
<?php
   if ($tourtype == "1") {
   ?>
<option value="">Select Category</option>
<?php
      $qry = $mysqli->query("select * from `nationalpcat`");
      while ($fetch_qry = mysqli_fetch_array($qry)) { ?>
<option value="<?= $fetch_qry['id']; ?>"><?= $fetch_qry['name']; ?></option>
<?php
      }
   } else if ($tourtype == "2") { ?>
<option value="">Select Category</option>
<?php
      $qry = $mysqli->query("select * from `destination`");
      while ($fetch_qry = mysqli_fetch_array($qry)) { ?>
<option value="<?= $fetch_qry['id']; ?>"><?= $fetch_qry['name']; ?></option>
<?php
      }
   } else {
      ?>
<option value="">Please Select Tour Type</option>
<?php
   }
}
?>
<?php
if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'check_package') {
   $tourtype = $_REQUEST['tourtype'];
   $category = $_REQUEST['category'];
?>
<?php
   if ($tourtype == "1") {
   ?>
<option value="">Select Package</option>
<?php
      $qry = $mysqli->query("select * from `airpackage` where `nparkcatid`='$category'");
      while ($fetch_qry = mysqli_fetch_array($qry)) { ?>
<option value="<?= $fetch_qry['id']; ?>"><?= $fetch_qry['name']; ?></option>
<?php
      }
   } else if ($tourtype == "2") { ?>
<option value="">Select Package</option>
<?php
      $qry = $mysqli->query("select * from `package` where `categoryid`='$category'");
      while ($fetch_qry = mysqli_fetch_array($qry)) { ?>
<option value="<?= $fetch_qry['id']; ?>"><?= $fetch_qry['name']; ?></option>
<?php
      }
   } else {
      ?>
<option value="">Please Select Package</option>
<?php
   }
}
?>