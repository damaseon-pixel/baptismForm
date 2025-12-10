<?php
// Configuration
$adminEmail = "frnathanael@imnz.nz";
$uploadDir = "uploads/";
$csvFile = "submissions/baptism_registrations.csv";

// Create directories if they don't exist
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}
if (!file_exists(dirname($csvFile))) {
    mkdir(dirname($csvFile), 0755, true);
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize and collect form data
    $formData = array(
        'submission_date' => date('Y-m-d H:i:s'),
        'name_to_be_given' => htmlspecialchars($_POST['name_to_be_given']),
        'registered_name' => htmlspecialchars($_POST['registered_name']),
        'birth_cert_number' => htmlspecialchars($_POST['birth_cert_number']),
        'date_of_birth' => htmlspecialchars($_POST['date_of_birth']),
        'baptism_date' => htmlspecialchars($_POST['baptism_date']),
        'church' => htmlspecialchars($_POST['church']),
        'officiating_clergy' => htmlspecialchars($_POST['officiating_clergy']),
        'father_name' => htmlspecialchars($_POST['father_name']),
        'father_surname' => htmlspecialchars($_POST['father_surname']),
        'father_religion' => htmlspecialchars($_POST['father_religion']),
        'father_birth_place' => htmlspecialchars($_POST['father_birth_place']),
        'father_residence' => htmlspecialchars($_POST['father_residence']),
        'father_id_type' => htmlspecialchars($_POST['father_id_type']),
        'father_id_number' => htmlspecialchars($_POST['father_id_number']),
        'mother_name' => htmlspecialchars($_POST['mother_name']),
        'mother_surname' => htmlspecialchars($_POST['mother_surname']),
        'mother_religion' => htmlspecialchars($_POST['mother_religion']),
        'mother_birth_place' => htmlspecialchars($_POST['mother_birth_place']),
        'mother_residence' => htmlspecialchars($_POST['mother_residence']),
        'mother_id_type' => htmlspecialchars($_POST['mother_id_type']),
        'mother_id_number' => htmlspecialchars($_POST['mother_id_number']),
        'godparent_name' => htmlspecialchars($_POST['godparent_name']),
        'godparent_surname' => htmlspecialchars($_POST['godparent_surname']),
        'godparent_baptism_cert_number' => htmlspecialchars($_POST['godparent_baptism_cert_number']),
        'godparent_baptism_cert_issued_by' => htmlspecialchars($_POST['godparent_baptism_cert_issued_by']),
        'godparent_baptism_cert_date' => htmlspecialchars($_POST['godparent_baptism_cert_date']),
        'godparent_residence' => htmlspecialchars($_POST['godparent_residence']),
        'postal_address' => htmlspecialchars($_POST['postal_address']),
        'city_country' => htmlspecialchars($_POST['city_country']),
        'phone' => htmlspecialchars($_POST['phone']),
        'email' => htmlspecialchars($_POST['email'])
    );
    
    // Handle file uploads
    $uploadedFiles = array();
    $fileFields = array(
        'birth_certificate' => 'Birth Certificate',
        'father_id' => 'Father\'s ID',
        'mother_id' => 'Mother\'s ID',
        'godparent_baptism_cert' => 'Godparent\'s Baptism Certificate',
        'payment_receipt' => 'Payment Receipt'
    );
    
    foreach ($fileFields as $fieldName => $displayName) {
        if (isset($_FILES[$fieldName]) && $_FILES[$fieldName]['error'] == 0) {
            $timestamp = time();
            $originalName = basename($_FILES[$fieldName]['name']);
            $extension = pathinfo($originalName, PATHINFO_EXTENSION);
            $newFileName = $fieldName . '_' . $timestamp . '_' . uniqid() . '.' . $extension;
            $targetPath = $uploadDir . $newFileName;
            
            if (move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetPath)) {
                $uploadedFiles[$fieldName] = $newFileName;
                $formData[$fieldName . '_filename'] = $newFileName;
            }
        }
    }
    
    // Save to CSV
    $isNewFile = !file_exists($csvFile);
    $csvHandle = fopen($csvFile, 'a');
    
    if ($isNewFile) {
        // Write header row
        fputcsv($csvHandle, array_keys($formData));
    }
    
    // Write data row
    fputcsv($csvHandle, $formData);
    fclose($csvHandle);
    
    // Prepare email
    $subject = "New Baptism Registration - " . $formData['name_to_be_given'];
    
    // Create HTML email body
    $emailBody = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 800px; margin: 0 auto; padding: 20px; }
            h2 { color: #667eea; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
            .section { margin-bottom: 30px; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th { background: #667eea; color: white; padding: 12px; text-align: left; }
            td { padding: 10px; border-bottom: 1px solid #ddd; }
            tr:nth-child(even) { background: #f9f9f9; }
            .label { font-weight: bold; width: 40%; }
            .files { background: #f0f2ff; padding: 15px; border-radius: 5px; margin-top: 15px; }
            .file-item { margin: 5px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1 style='color: #667eea;'>✝ New Baptism Registration</h1>
            <p><strong>Submitted on:</strong> " . $formData['submission_date'] . "</p>
            
            <div class='section'>
                <h2>A. Person Being Baptized</h2>
                <table>
                    <tr><td class='label'>Name to be given:</td><td>" . $formData['name_to_be_given'] . "</td></tr>
                    <tr><td class='label'>Registered name:</td><td>" . $formData['registered_name'] . "</td></tr>
                    <tr><td class='label'>Birth certificate number:</td><td>" . $formData['birth_cert_number'] . "</td></tr>
                    <tr><td class='label'>Date of birth:</td><td>" . $formData['date_of_birth'] . "</td></tr>
                    <tr><td class='label'>Date of baptism:</td><td>" . $formData['baptism_date'] . "</td></tr>
                    <tr><td class='label'>Church:</td><td>" . $formData['church'] . "</td></tr>
                    <tr><td class='label'>Officiating clergy:</td><td>" . $formData['officiating_clergy'] . "</td></tr>
                </table>
            </div>
            
            <div class='section'>
                <h2>B. Father's Details</h2>
                <table>
                    <tr><td class='label'>Name:</td><td>" . $formData['father_name'] . "</td></tr>
                    <tr><td class='label'>Surname:</td><td>" . $formData['father_surname'] . "</td></tr>
                    <tr><td class='label'>Religion:</td><td>" . $formData['father_religion'] . "</td></tr>
                    <tr><td class='label'>Place of birth:</td><td>" . $formData['father_birth_place'] . "</td></tr>
                    <tr><td class='label'>Place of residence:</td><td>" . $formData['father_residence'] . "</td></tr>
                    <tr><td class='label'>ID type:</td><td>" . $formData['father_id_type'] . "</td></tr>
                    <tr><td class='label'>ID number:</td><td>" . $formData['father_id_number'] . "</td></tr>
                </table>
            </div>
            
            <div class='section'>
                <h2>C. Mother's Details</h2>
                <table>
                    <tr><td class='label'>Name:</td><td>" . $formData['mother_name'] . "</td></tr>
                    <tr><td class='label'>Surname:</td><td>" . $formData['mother_surname'] . "</td></tr>
                    <tr><td class='label'>Religion:</td><td>" . $formData['mother_religion'] . "</td></tr>
                    <tr><td class='label'>Place of birth:</td><td>" . $formData['mother_birth_place'] . "</td></tr>
                    <tr><td class='label'>Place of residence:</td><td>" . $formData['mother_residence'] . "</td></tr>
                    <tr><td class='label'>ID type:</td><td>" . $formData['mother_id_type'] . "</td></tr>
                    <tr><td class='label'>ID number:</td><td>" . $formData['mother_id_number'] . "</td></tr>
                </table>
            </div>
            
            <div class='section'>
                <h2>D. Godparent's Details</h2>
                <table>
                    <tr><td class='label'>Name:</td><td>" . $formData['godparent_name'] . "</td></tr>
                    <tr><td class='label'>Surname:</td><td>" . $formData['godparent_surname'] . "</td></tr>
                    <tr><td class='label'>Baptism CERT number:</td><td>" . $formData['godparent_baptism_cert_number'] . "</td></tr>
                    <tr><td class='label'>Baptism CERT issued by:</td><td>" . $formData['godparent_baptism_cert_issued_by'] . "</td></tr>
                    <tr><td class='label'>Baptism CERT date:</td><td>" . $formData['godparent_baptism_cert_date'] . "</td></tr>
                    <tr><td class='label'>Place of residence:</td><td>" . $formData['godparent_residence'] . "</td></tr>
                </table>
            </div>
            
            <div class='section'>
                <h2>E. Contact Details</h2>
                <table>
                    <tr><td class='label'>Postal address:</td><td>" . $formData['postal_address'] . "</td></tr>
                    <tr><td class='label'>City, Country:</td><td>" . $formData['city_country'] . "</td></tr>
                    <tr><td class='label'>Phone:</td><td>" . $formData['phone'] . "</td></tr>
                    <tr><td class='label'>Email:</td><td>" . $formData['email'] . "</td></tr>
                </table>
            </div>
            
            <div class='files'>
                <h2>Uploaded Documents</h2>
                <p><strong>Files have been uploaded to the server in the 'uploads' folder:</strong></p>";
    
    foreach ($uploadedFiles as $fieldName => $fileName) {
        $emailBody .= "<div class='file-item'>• " . $fileFields[$fieldName] . ": " . $fileName . "</div>";
    }
    
    $emailBody .= "
            </div>
            
            <p style='margin-top: 30px; padding-top: 20px; border-top: 2px solid #ddd; color: #666;'>
                <em>This is an automated message from the Baptism Registration System.</em>
            </p>
        </div>
    </body>
    </html>";
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Baptism Registration <noreply@" . $_SERVER['HTTP_HOST'] . ">" . "\r\n";
    $headers .= "Reply-To: " . $formData['email'] . "\r\n";
    
    // Send email
    $emailSent = mail($adminEmail, $subject, $emailBody, $headers);
    
    // Redirect back with success message
    if ($emailSent) {
        header("Location: index.html?success=1");
    } else {
        header("Location: index.html?error=email");
    }
    exit();
    
} else {
    // If accessed directly, redirect to form
    header("Location: index.html");
    exit();
}
?>