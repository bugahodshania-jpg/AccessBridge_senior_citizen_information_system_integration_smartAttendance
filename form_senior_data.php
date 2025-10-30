<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Senior Citizen Data Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        background: url("back2.png") no-repeat center center fixed; 
        background-size: cover; 
    }
    .form-label {
      font-weight: 700;
    }
</style>
</head>
<body class="bg-light">
  <div class="container my-5">
    <h1 style="color: white; font-weight: 600;" class="mb-4 text-center" class="mb-4">Senior Citizen Data</h1>
    <a style href="form_health_info.php">!Proceed to health Related Registration form</a><br><br>

    <form action="save_senior_data.php" method="POST" enctype="multipart/form-data">
      <!-- Hidden user_id -->
      <input type="hidden" name="user_id" value="1"> <!-- Example user_id, replace with dynamic data -->

      <!-- Senior Data Info -->
      <div class="card mb-4">
        <div class="card-header">Personal Information</div>
        <div class="card-body row g-3">
          <div class="col-md-4">
            <label class="form-label">First Name</label>
            <input type="text" class="form-control" name="first_name" placeholder="e.g. Juan" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Middle Name</label>
            <input type="text" class="form-control" name="middle_name" placeholder="e.g. Carlos">
          </div>
          <div class="col-md-4">
            <label class="form-label">Last Name</label>
            <input type="text" class="form-control" name="last_name" placeholder="e.g. dela Cruz" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Name Extension</label>
            <select class="form-select" name="name_ext">
              <option value="">Select</option>
              <option value="Jr.">Jr.</option>
              <option value="Sr.">Sr.</option>
              <option value="II">II</option>
              <option value="III">III</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Birth Date</label>
            <input type="date" class="form-control" name="birth_date" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Sex</label>
            <select class="form-select" name="sex" required>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Civil Status</label>
            <select class="form-select" name="civil_status">
              <option value="">Select</option>
              <option value="Single">Single</option>
              <option value="Married">Married</option>
              <option value="Widowed">Widowed</option>
              <option value="Divorced">Divorced</option>
              <option value="Separated">Separated</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Nationality</label>
            <input type="text" class="form-control" name="nationality" placeholder="e.g. Filipino">
          </div>
          <div class="col-md-12">
            <label class="form-label">Address</label>
            <textarea class="form-control" name="address" rows="3" placeholder="e.g. 123 Street Name, Barangay, City" required></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label">Phone Number</label>
            <input type="tel" class="form-control" name="phone_number" placeholder="e.g. 09123456789">
          </div>
          <div class="col-md-6">
            <label class="form-label">Guardian Contact</label>
            <input type="tel" class="form-control" name="guardian_contact" placeholder="e.g. 09123456789">
          </div>
          <div class="col-md-12">
            <label class="form-label">Profile Picture</label>
            <input type="file" class="form-control" name="profile_picture">
          </div>
          <div class="col-md-6">
            <label class="form-label">OSCA ID Number</label>
            <input type="text" class="form-control" name="osca_id_number" placeholder="e.g. OSCA1234567">
          </div>
          <div class="col-md-6">
            <label class="form-label">RFID</label>
            <input type="text" class="form-control" name="rfid" placeholder="e.g. RFID123456" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Barangay</label>
            <input type="text" class="form-control" name="barangay" placeholder="e.g. Barangay 123">
          </div>
          <div class="col-md-4">
            <label class="form-label">Date Registered</label>
            <input type="date" class="form-control" name="date_registered" value="<?php echo date('Y-m-d'); ?>" disabled>
          </div>
        </div>
      </div>
      
      <!-- Submit button -->
      <div class="text-end">
        <button style="background-color: rgb(12, 12, 19); border-color:  rgb(12, 12, 19)" type="submit" class="btn btn-primary">Save Senior Data</button>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
</body>
</html>
