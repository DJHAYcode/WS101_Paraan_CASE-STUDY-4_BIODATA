<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata</title>
    <link rel="stylesheet" href="style.css">
    <style>
        
    </style>
</head>
<body>
    <div class="biodata-container">
        <h1 class="form-title">BIODATA</h1>

        <form id="biodataForm" action="biodata.php" method="post" enctype="multipart/form-data">
            
            <div class="section">
                <div class="section-title">PERSONAL DATA</div>

                <div class="personal-data-container">
                    
                    <div class="personal-left">
                        <div class="name-row">
                            <div class="form-group">
                                <label for="firstname">First Name</label>
                                <input type="text" id="firstname" name="firstname">
                                <div class="error-message"></div>
                            </div>
                            <div class="form-group">
                                <label for="middlename">Middle Name</label>
                                <input type="text" id="middlename" name="middlename">
                                <div class="error-message"></div>
                            </div>
                            <div class="form-group">
                                <label for="lastname">Last Name</label>
                                <input type="text" id="lastname" name="lastname">
                                <div class="error-message"></div>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="birthdate">Date of Birth</label>
                                <input type="date" id="birthdate" name="birthdate">
                                <div class="error-message"></div>
                            </div>
                            <div class="form-group">
                                <label for="birthplace">Place of Birth</label>
                                <input type="text" id="birthplace" name="birthplace">
                                <div class="error-message"></div>
                            </div>
                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select id="gender" name="gender">
                                    <option value="">Select</option>
                                    <option>Male</option>
                                    <option>Female</option>
                                </select>
                                <div class="error-message"></div>
                            </div>
                            <div class="form-group">
                                <label for="nationality">Nationality</label>
                                <input type="text" id="nationality" name="nationality">
                                <div class="error-message"></div>
                            </div>
                            <div class="form-group">
                                <label for="civil_status">Civil Status</label>
                                <select id="civil_status" name="civil_status">
                                    <option value="">Select</option>
                                    <option>Single</option>
                                    <option>Married</option>
                                    <option>Divorced</option>
                                    <option>Widowed</option>
                                </select>
                                <div class="error-message"></div>
                            </div>
                            <div class="form-group">
                                <label for="religion">Religion</label>
                                <input type="text" id="religion" name="religion">
                                <div class="error-message"></div>
                            </div>
                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" id="address" name="address">
                                <div class="error-message"></div>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email">
                                <div class="error-message"></div>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="text" id="phone" name="phone">
                                <div class="error-message"></div>
                            </div>
                        </div>

                        <div class="emergency-row">
                            <div class="form-group">
                                <label for="emergency_contact">Emergency Contact Person</label>
                                <input type="text" id="emergency_contact" name="emergency_contact">
                                <div class="error-message"></div>
                            </div>
                            <div class="form-group">
                                <label for="emergency_relation">Relationship</label>
                                <input type="text" id="emergency_relation" name="emergency_relation">
                                <div class="error-message"></div>
                            </div>
                            <div class="form-group">
                                <label for="emergency_phone">Contact Number</label>
                                <input type="text" id="emergency_phone" name="emergency_phone">
                                <div class="error-message"></div>
                            </div>
                        </div>
                    </div>
      
                   <div class="personal-right">
                        <label for="profile_image" class="image-box" id="imageLabel">
                            <span id="imageText">Upload Photo</span>
                            <img id="preview" src="" alt="Preview">
                        </label>
                        <input type="file" id="profile_image" name="profile_image" accept="image/*" style="display:none;">
                        
                        <div class="error-message" id="photoError"></div>
                    </div>

                </div>
            </div>

            <div class="section">
                <div class="section-title">EDUCATIONAL BACKGROUND</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="elementary">Elementary School</label>
                        <input type="text" id="elementary" name="elementary">
                        <div class="error-message"></div>
                    </div>
                    <div class="form-group">
                        <label for="elementary_year">Year Graduated</label>
                        <input type="text" id="elementary_year" name="elementary_year">
                        <div class="error-message"></div>
                    </div>
                    <div class="form-group">
                        <label for="highschool">High School</label>
                        <input type="text" id="highschool" name="highschool">
                        <div class="error-message"></div>
                    </div>
                    <div class="form-group">
                        <label for="highschool_year">Year Graduated</label>
                        <input type="text" id="highschool_year" name="highschool_year">
                        <div class="error-message"></div>
                    </div>
                </div>
            </div>

            <div class="submit-btn">
                <button type="submit">Submit Biodata</button>
            </div>
        </form>
    </div>

     <script src="script.js"></script>

</body>
</html>

