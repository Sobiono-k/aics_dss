<?php
// submit_public_form.php
$conn = new mysqli("sql113.infinityfree.com", "if0_41990841", "pUW7qUXr1552EZ", "if0_41990841_aics_dss");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Assign POST data to variables to satisfy bind_param reference requirements
    $code = "AICS-" . date("Ymd") . "-" . strtoupper(substr(uniqid(), -4));
    $fname = $_POST['fname'] ?? '';
    $mname = $_POST['mname'] ?? '';
    $lname = $_POST['lname'] ?? '';
    $dob   = $_POST['dob'] ?? '';
    $sex   = $_POST['sex'] ?? '';
    $civil = $_POST['civil_status'] ?? '';
    $brgy  = $_POST['barangay'] ?? '';
    $med   = $_POST['medical_cause'] ?? '';
    $type  = $_POST['assistance_type'] ?? '';
    $cat   = $_POST['client_category'] ?? 'Not Specified';
    $sub   = $_POST['client_subcategory'] ?? 'Not Specified';

    // 2. Prepare the statement
    $stmt = $conn->prepare("INSERT INTO pending_applications 
        (application_code, fname, mname, lname, birth_date, sex, civil_status, 
         barangay, medical_cause, assistance_type, client_category, client_subcategory)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // 3. Bind variables (all passed by reference)
    $stmt->bind_param("ssssssssssss", $code, $fname, $mname, $lname, $dob, $sex, $civil, $brgy, $med, $type, $cat, $sub);
    
    // 4. Execute and notify
    if ($stmt->execute()) {
        echo "<div style='text-align:center; padding:50px; font-family:sans-serif;'>";
        echo "<h1>Matagumpay na na-submit!</h1>";
        echo "<p>Narito ang inyong Reference Code:</p>";
        echo "<h2 style='font-size:3em; color:#003893; margin:20px 0;'>$code</h2>";
        echo "<p>Dalhin ang code na ito sa DSWD counter para sa inyong appointment.</p>";
        echo "<br><button onclick='window.print()' style='padding:10px 20px;'>I-print ang Code</button>";
        echo "</div>";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
}
$conn->close();
?>