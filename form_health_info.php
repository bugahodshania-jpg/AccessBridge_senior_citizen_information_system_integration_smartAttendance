

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Senior Health Info</title>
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
  <h1 style="color: white; font-weight: 600;" class="mb-4 text-center">Senior Health Information Form</h1>

  <form action="save_health_info.php" method="POST">
    <input type="hidden" name="senior_id" value="1">

    <!-- Basic Health Info -->
    <div class="card mb-4">
      <div  style="font-weight: 700;" class="card-header">Basic Health Details</div>
      <div class="card-body row g-3">
        <div class="col-md-6">
          <label class="form-label">Height</label>
          <input type="number" name="height_cm" class="form-control" placeholder="cm" step="0.1" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Weight</label>
          <input type="number" name="weight_kg" class="form-control" placeholder="kg" step="0.1" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Blood Type</label>
          <select name="blood_type" class="form-select">
            <option value="">Select Blood Type</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
          </select>          

        </div>
        <div class="col-md-6">
          <label class="form-label">Checkup Frequency</label>
          <select name="checkup_schedule" class="form-select">
            <option value="">Select</option>
            <option>Monthly</option>
            <option>Quarterly</option>
            <option>Yearly</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Last Checkup Date</label>
          <input type="date" name="recent_checkup_date" class="form-control">
        </div>
      </div>
    </div>

    <!-- Health Conditions -->
    <div class="card mb-4">
      <div style="font-weight: 700;" class="card-header">Health Conditions</div>
      <div class="card-body row g-3">
        <div class="mb-3">
          <label for="disabilities" class="form-label">Disabilities</label>
          <select class="form-select" id="disabilities" name="disabilities">
              <option value="" disabled selected>Select a disability</option>
              <option value="Hearing Impairment">Hearing Impairment</option>
              <option value="Vision Impairment">Vision Impairment</option>
              <option value="Mobility Impairment">Mobility Impairment</option>
              <option value="Cognitive Impairment">Cognitive Impairment</option>
              <option value="Speech Impairment">Speech Impairment</option>
              <option value="Other">Other</option>
          </select>
        </div>      
        <div class="col-md-6">
          <label class="form-label">Allergies</label>
          <input type="text" name="allergies" class="form-control" placeholder="e.g. Pollen, Peanuts">
        </div>
        <div class="col-md-6">
          <label class="form-label">Chronic Conditions</label>
          <input type="text" name="chronic_conditions" class="form-control" placeholder="e.g. Diabetes, Hypertension">
        </div>
        <div class="col-md-6">
          <label class="form-label">Past Illnesses</label>
          <textarea class="form-control" name="past_illnesses" rows="2" placeholder="e.g. Hypertension, Diabetes, Pneumonia, Tuberculosis, Stroke"></textarea>


        </div>
        <div class="col-md-6">
          <label class="form-label">Surgical History</label>
          <textarea class="form-control" name="surgical_history" rows="2" placeholder="e.g. Appendix Removal, Knee Surgery, Heart Bypass, Gallbladder Removal"></textarea>
        </div>
        <div class="col-md-12">
          <label class="form-label">Other Notes / Remarks</label>
          <textarea name="health_remarks" class="form-control" rows="2"></textarea>
        </div>
      </div>
    </div>

    <!-- Monitoring and Assistance -->
    <div class="card mb-4">
      <div style="font-weight: 700;" class="card-header">Monitoring & Assistance</div>
      <div class="card-body row g-3">
        <div class="col-md-6">
          <label class="form-label">Needs BP Monitoring?</label>
          <select class="form-select" name="bp_monitoring_needed">
            <option value="NO">No</option>
            <option value="YES">Yes</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Needs Glucose Monitoring?</label>
          <select class="form-select" name="glucose_monitoring_needed">
            <option value="NO">No</option>
            <option value="YES">Yes</option>
          </select>
        </div>
        <div class="col-md-12">
          <label class="form-label">Mobility Support</label>
          <select name="mobility_assistance" class="form-select">
            <option value="">Select Mobility Assistance</option>
            <option value="None">None</option>
            <option value="Cane">Cane</option>
            <option value="Walker">Walker</option>
            <option value="Wheelchair">Wheelchair</option>
            <option value="Crutches">Crutches</option>
            <option value="Other">Other</option>
          </select>          

        </div>
      </div>
    </div>

    <!-- Medication -->
    
    <div class="card mb-4">
      <div style="font-weight: 700;" class="card-header">Medication (Optional)</div>
      <div class="card-body row g-3">

        <div class="col-md-3">
          <label class="form-label">OSCA ID</label>
          <input type="text" name="osca_id_number" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Medication Name</label>
          <input type="text" class="form-control" name="medication_name" placeholder="e.g. Metformin, Lisinopril, Atorvastatin, Amlodipine, Omeprazole">
        </div>
        <div class="col-md-3">
          <label class="form-label">Dosage</label>
          <input type="text" name="dosage" class="form-control" placeholder="e.g. 10mg">
        </div>
        <div class="col-md-3">
          <label class="form-label">Frequency</label>
          <input type="text" name="frequency" class="form-control" placeholder="e.g. 2x/day">
        </div>
        <div class="col-md-6">
          <label class="form-label">Doctor</label>
          <input type="text" name="prescribing_doctor" class="form-control">
        </div>
        <div class="col-md-3">
          <label class="form-label">Start Date</label>
          <input type="date" name="start_date" class="form-control">
        </div>
        <div class="col-md-3">
          <label class="form-label">End Date</label>
          <input type="date" name="end_date" class="form-control">
        </div>
        <div class="col-md-12">
          <label class="form-label">Notes</label>
          <textarea name="notes" class="form-control" rows="2"></textarea>
        </div>
      </div>
    </div>

    <!-- Submit -->
    <div class="text-end">
      <button style="background-color: rgb(235, 235, 248); border-color:  rgb(229, 229, 238); color: black;" type="submit" class="btn btn-success px-4">Save Info</button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
