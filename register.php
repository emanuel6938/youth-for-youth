<?php
require_once __DIR__.'/config/config.php'; require_once __DIR__.'/config/database.php'; require_once __DIR__.'/includes/functions.php';
$pageTitle='Join Youth For Youth'; $errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $name=trim($_POST['full_name']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??'');
    $county=trim($_POST['county']??''); $constituency=trim($_POST['constituency']??''); $gender=trim($_POST['gender']??'');
    $interest=trim($_POST['interest']??''); $message=trim($_POST['message']??''); $consent=isset($_POST['consent']);
    if ($name==='' || mb_strlen($name)>120) $errors[]='Enter your full name (maximum 120 characters).';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>190) $errors[]='Enter a valid email address.';
    if ($phone==='' || strlen($phone)>30) $errors[]='Enter a valid phone number.';
    if ($county==='' || strlen($county)>100) $errors[]='Enter your county.';
    if (!in_array($gender,['Female','Male','Prefer not to say','Other'],true)) $errors[]='Choose an option for gender.';
    if (!$consent) $errors[]='Please confirm that you have read the privacy notice.';
    if (!$errors) {
        try {
            $stmt=$pdo->prepare('INSERT INTO members (full_name,email,phone,county,constituency,gender,interest,message) VALUES (?,?,?,?,?,?,?,?)');
            $stmt->execute([$name,$email,$phone,$county,$constituency,$gender,$interest,$message]);
            flash('success','Thank you for registering! Your details have been received.'); header('Location: register.php'); exit;
        } catch (PDOException $e) { $errors[] = $e->getCode()==='23000' ? 'This email address is already registered.' : 'Registration could not be saved. Please try again later.'; }
    }
}
require __DIR__.'/includes/header.php';
?>
<main class="page-hero"><div class="container narrow"><p class="eyebrow dark">Become a Member</p><h1>Join Youth For Youth.</h1><p class="lead">Register your interest and become part of a community working for positive change.</p></div></main>
<section class="section"><div class="container form-wrap">
<?php if ($errors): ?><div class="notice error"><strong>Please correct the following:</strong><ul><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="form-card"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="form-grid"><label>Full name *<input name="full_name" maxlength="120" required value="<?= e($_POST['full_name']??'') ?>"></label>
<label>Email address *<input type="email" name="email" maxlength="190" required value="<?= e($_POST['email']??'') ?>"></label>
<label>Phone number *<input name="phone" maxlength="30" required placeholder="e.g. 07XXXXXXXX" value="<?= e($_POST['phone']??'') ?>"></label>
<label>County *<input name="county" maxlength="100" required value="<?= e($_POST['county']??'') ?>"></label>
<label>Constituency (optional)<input name="constituency" maxlength="100" value="<?= e($_POST['constituency']??'') ?>"></label>
<label>Gender *<select name="gender" required><option value="">Select</option><?php foreach(['Female','Male','Other','Prefer not to say'] as $g): ?><option <?= (($_POST['gender']??'')===$g)?'selected':'' ?>><?= e($g) ?></option><?php endforeach; ?></select></label>
<label class="full">Area of interest<select name="interest"><option value="">Choose an area</option><?php foreach(['Education & Digital Skills','Entrepreneurship & Innovation','Youth Leadership','Community Action','Mentorship & Networking','Wellbeing & Inclusion'] as $v): ?><option <?= (($_POST['interest']??'')===$v)?'selected':'' ?>><?= e($v) ?></option><?php endforeach; ?></select></label>
<label class="full">Tell us briefly about your interests (optional)<textarea name="message" rows="4" maxlength="1500"><?= e($_POST['message']??'') ?></textarea></label></div>
<label class="consent"><input type="checkbox" name="consent" value="1" required> I have read the <a href="privacy.php" target="_blank">privacy notice</a> and agree that Youth For Youth may use these details to respond to my registration.</label>
<button class="btn btn-gold" type="submit">Submit Registration</button><p class="small-muted">We do not request your national ID number on this registration form.</p>
</form></div></section><?php require __DIR__.'/includes/footer.php'; ?>
