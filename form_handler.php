<?php
// ====== SETTINGS ======
$to       = "vxlinfo@gmail.com";         // Your email
$csv_file = "all_submissions.csv";       // Master Excel/CSV file
$date     = date("Y-m-d H:i:s");

// ====== GET FORM DATA ======
$form_type     = isset($_POST['form_type']) ? trim($_POST['form_type']) : 'General Form';
$course        = isset($_POST['course']) ? trim($_POST['course']) : '';
$name          = isset($_POST['name']) ? trim($_POST['name']) : '';
$email         = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone         = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$qualification = isset($_POST['qualification']) ? trim($_POST['qualification']) : '';
$subjectF      = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message       = isset($_POST['message']) ? trim($_POST['message']) : '';

// ====== SAVE TO SINGLE CSV ======
$header_needed = !file_exists($csv_file);
$fp = fopen($csv_file, 'a');
if ($header_needed) {
    fputcsv($fp, ['Date & Time', 'Form Type', 'Course / Interest Area', 'Full Name', 'Email', 'Phone', 'Qualification', 'Subject', 'Message']);
}
fputcsv($fp, [$date, $form_type, $course, $name, $email, $phone, $qualification, $subjectF, $message]);
fclose($fp);

// ====== SEND EMAIL NOTIFICATION ======
$email_subject = "New Submission from $form_type - VXLIT SOLUTIONS";
$email_body = "Date & Time: $date\n".
              "Form Type: $form_type\n".
              "Course / Interest Area: $course\n".
              "Name: $name\n".
              "Email: $email\n".
              "Phone: $phone\n".
              "Qualification: $qualification\n".
              "Subject: $subjectF\n".
              "Message: $message\n";

$headers = "From: noreply@yourdomain.com\r\nReply-To: $email\r\n";
mail($to, $email_subject, $email_body, $headers);

// ====== REDIRECT TO THANK YOU PAGE ======
header("Location: thankyou.html");
exit();
?>
