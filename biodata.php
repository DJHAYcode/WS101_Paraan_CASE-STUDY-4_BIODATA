<?php
function formatDate($date) {
    return !empty($date) ? date("F d, Y", strtotime($date)) : "";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Biodata - Display</title>
    <link rel="stylesheet" href="style.css">
    <style>
        
        .display-value {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            background: #f9f9f9;
            min-height: 32px;
            display: flex;
            align-items: center;
            
            
        }
        .photo-box {
            width: 170px;
            height: 180px;
            border: 2px dashed #888;
            border-radius: 8px;
            background-color: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            
        }
        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }
           
    </style>
</head>
<body>
    <div class="biodata-container">
        <h1 class="form-title">BIODATA</h1>

        <div class="section">
            <div class="section-title">PERSONAL DATA</div>

            <div class="personal-data-container">
                <div class="personal-left">
                    
                  
                    <div class="name-row">
                        <div class="form-group">
                            <label>First Name</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['firstname']) ?></div>
                        </div>
                        <div class="form-group">
                            <label>Middle Name</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['middlename']) ?></div>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['lastname']) ?></div>
                        </div>
                    </div>

                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Date of Birth</label>
                            <div class="display-value"><?= formatDate($_POST['birthdate']) ?></div>
                        </div>
                        <div class="form-group">
                            <label>Place of Birth</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['birthplace']) ?></div>
                        </div>
                        <div class="form-group">
                            <label>Gender</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['gender']) ?></div>
                        </div>
                        <div class="form-group">
                            <label>Nationality</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['nationality']) ?></div>
                        </div>
                        <div class="form-group">
                            <label>Civil Status</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['civil_status']) ?></div>
                        </div>
                        <div class="form-group">
                            <label>Religion</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['religion']) ?></div>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['address']) ?></div>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['email']) ?></div>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['phone']) ?></div>
                        </div>
                    </div>

                    
                    <div class="emergency-row">
                        <div class="form-group">
                            <label>Emergency Contact Person</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['emergency_contact']) ?></div>
                        </div>
                        <div class="form-group">
                            <label>Relationship</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['emergency_relation']) ?></div>
                        </div>
                        <div class="form-group">
                            <label>Contact Number</label>
                            <div class="display-value"><?= htmlspecialchars($_POST['emergency_phone']) ?></div>
                        </div>
                    </div>
                </div>

               
                <div class="personal-right">
                    <div class="photo-box">
                        <?php if (!empty($_FILES['profile_image']['name'])): ?>
                            <?php
                                $targetDir = "uploads/";
                                if (!is_dir($targetDir)) mkdir($targetDir);
                                $targetFile = $targetDir . basename($_FILES["profile_image"]["name"]);
                                move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFile);
                            ?>
                            <img src="<?= $targetFile ?>" alt="Profile Photo">
                        <?php else: ?>
                            <span>No photo uploaded</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="section">
            <div class="section-title">EDUCATIONAL BACKGROUND</div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Elementary School</label>
                    <div class="display-value"><?= htmlspecialchars($_POST['elementary']) ?></div>
                </div>
                <div class="form-group">
                    <label>Year Graduated</label>
                    <div class="display-value"><?= htmlspecialchars($_POST['elementary_year']) ?></div>
                </div>
                <div class="form-group">
                    <label>High School</label>
                    <div class="display-value"><?= htmlspecialchars($_POST['highschool']) ?></div>
                </div>
                <div class="form-group">
                    <label>Year Graduated</label>
                    <div class="display-value"><?= htmlspecialchars($_POST['highschool_year']) ?></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
