<?php
function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: registration.html");
    exit;
}
$required = ["fullname", "email", "phone", "dob", "gender", "course", "address"];
foreach ($required as $field) {
    if (!isset($_POST[$field]) || trim($_POST[$field]) === "") {
        http_response_code(400);
        exit("Please complete all required fields and submit the form again.");
    }
}
$name = clean($_POST["fullname"]);
$emailRaw = trim($_POST["email"]);
if (!filter_var($emailRaw, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit("Please enter a valid email address.");
}
$email = clean($emailRaw);
$phone = clean($_POST["phone"]);
$dob = clean($_POST["dob"]);
$gender = clean($_POST["gender"]);
$course = clean($_POST["course"]);
$address = nl2br(clean($_POST["address"]));
$reason = isset($_POST["reason"]) && trim($_POST["reason"]) !== "" ? nl2br(clean($_POST["reason"])) : "Not provided";
if (!isset($_POST["declaration"])) {
    http_response_code(400);
    exit("Please accept the declaration before submitting.");
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Registration Successful</title><link rel="stylesheet" href="assets/style.css"></head>
<body><header class="site-header"><a class="brand" href="index.html">DM<span>.</span></a><nav><a href="index.html">Home</a><a href="resume.html">Resume</a><a href="biodata.html">Bio-data</a><a href="registration.html">Registration</a></nav></header>
<main class="page-wrap narrow"><section class="page-heading"><p class="eyebrow">FORM SUBMISSION</p><h1>Registration Successful</h1><p>Your information has been received for this demonstration.</p></section>
<section class="result-card"><div class="success-mark">✓</div><h2>Submitted Details</h2><dl class="details result-details">
<dt>Full Name</dt><dd><?= $name ?></dd><dt>Email</dt><dd><?= $email ?></dd><dt>Mobile</dt><dd><?= $phone ?></dd><dt>Date of Birth</dt><dd><?= $dob ?></dd><dt>Gender</dt><dd><?= $gender ?></dd><dt>Course / Department</dt><dd><?= $course ?></dd><dt>Address</dt><dd><?= $address ?></dd><dt>Reason</dt><dd><?= $reason ?></dd>
</dl><a class="button" href="registration.html">Back to Form</a></section></main><footer>© <?= date("Y") ?> Divith M</footer></body></html>