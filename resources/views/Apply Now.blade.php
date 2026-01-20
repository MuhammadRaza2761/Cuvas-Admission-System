<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply Now - CUVAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
        }
        header {
            background-color: #800000;
            color: white;
            padding: 40px 0;
            text-align: center;
        }
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            margin-top: 30px;
            margin-bottom: 30px;
        }
        h1, h3 {
            color: #800000;
        }
        .form-label {
            font-weight: 500;
        }
        .btn-maroon {
            background-color: #800000;
            color: white;
            font-weight: bold;
        }
        .form-control:focus, .form-check-input:focus {
    border-color: #800000;
    box-shadow: 0 0 5px rgba(128, 0, 0, 0.5);
}
        .btn-maroon:hover {
            background-color: #a52a2a;
        }
        footer {
            background-color: #343a40;
            color: #ccc;
            text-align: center;
            padding: 20px;
        }
    select.form-control {
        appearance: auto; /* Browser default dropdown arrow visible karega */
        -webkit-appearance: auto;
        -moz-appearance: auto;
    }
    select.form-control {
        appearance: auto;
        -webkit-appearance: auto;
        -moz-appearance: auto;
    }
    @media (max-width: 768px) {
    .form-control {
        margin-bottom: 15px;
    }
}
.btn-maroon {
    background-color: #800000;
    color: white;
    font-weight: bold;
    transition: background-color 0.3s ease;
}
.btn-maroon:hover {
    background-color: #a52a2a;
}
select.form-control {
    appearance: auto;
    -webkit-appearance: auto;
    -moz-appearance: auto;
}

    </style>
</head>
<body>

<header>
    <div class="container">
        <h2>CUVAS Admission Application</h2>
        <p class="lead">Start your academic journey with us!</p>
    </div>
</header>

<div class="container form-container">
    <form method="POST" action="{{ url('apply-submit') }}" enctype="multipart/form-data">
        @csrf

        <!-- Personal Information -->
        <h3>Personal Information</h3>
        <div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">First Name</label>
        <input type="text" name="first_name" class="form-control" placeholder="" required maxlength="32" pattern="[A-Za-z\s]+" title="Only alphabets allowed">
        <small class="text-danger" id="first_name_error" style="display:none;">Only alphabets allowed (Max 32 letters)</small>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Last Name</label>
        <input type="text" name="last_name" class="form-control" placeholder="" required maxlength="32" pattern="[A-Za-z\s]+" title="Only alphabets allowed">
        <small class="text-danger" id="last_name_error" style="display:none;">Only alphabets allowed (Max 32 letters)</small>
    </div>
</div>


        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control" required maxlength="11" title="Enter phone number in the format: 1234-5678901">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Date of Birth</label>
            <input type="date" name="dob" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-control" required>
                <option disabled selected>Select gender</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">CNIC / B-form</label>
            <input type="text" name="cnic" class="form-control" placeholder="e.g. 12345-1234567-1" required maxlength="13" title="Format: 12345-1234567-1">
        </div>

        <div class="mb-3">
            <label class="form-label">Home Address</label>
            <textarea name="address" class="form-control" rows="2" required></textarea>
        </div>

        <!-- Academic Background -->
        <h3>Academic Background</h3>
        <div class="mb-3">
            <label class="form-label">Last Attended School/College/University</label>
            <input type="text" name="last_institute" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Highest Qualification</label>
            <input type="text" name="qualification" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Marks Obtained / Total Marks</label>
            <input type="text" name="marks" class="form-control" placeholder="e.g. 850/1100" required>
        </div>

        <!-- Program Selection -->
        <h3>Program Selection</h3>
        <div class="mb-3">
            <label class="form-label">Choose Desired Program</label>
            <select name="program" class="form-control" required>
                <option disabled selected>Select a Program</option>
        <option>Doctor of Veterinary Medicine</option>
        <option>BS Applied Microbiology</option>
        <option>BS Medical Laboratory Technology</option>
        <option>BS Food Science & Technology</option>
        <option>BS Zoology</option>
        <option>BS Biochemistry</option>
        <option>BS Biological Sciences</option>
        <option>BS Zoology 5th Semester Intake</option>
        <option>BS Computer Science</option>
        <option>Bachelor of Business Administration (4 years)</option>
        <option>Bachelor of Business Administration (2 years)</option>
        <option>BS Animal Sciences</option>
        <option>BS Poultry Science</option>
        <option>BS Chemistry</option>
        <option>BS Biotechnology</option>
            </select>
        </div>

        <!-- Uploads -->
        <h3>Documents Upload</h3>
        <div class="mb-3">
            <label class="form-label">Upload CNIC/B-form (PDF or Image)</label>
            <input type="file" name="cnic_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Upload Academic Transcript</label>
            <input type="file" name="transcript" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Upload Recent Passport-size Photo</label>
            <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png" required>
        </div>

        <!-- Statement -->
        <h3>Personal Statement</h3>
        <div class="mb-3">
            <label class="form-label">Why do you want to join CUVAS?</label>
            <textarea name="statement" class="form-control" rows="4" placeholder="Write briefly..." required></textarea>
        </div>

        <!-- Declaration -->
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="declaration" required>
            <label class="form-check-label" for="declaration">
                I confirm that the information provided is accurate and complete to the best of my knowledge.
            </label>
        </div>

        <!-- Submit -->
        <div class="d-grid">
            <button type="submit" class="btn btn-maroon btn-lg">Submit Application</button>
        </div>
    </form>
</div>

<footer>
    <p>&copy; {{ date('Y') }} CUVAS Admission System. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelector('form').reset();
document.addEventListener('DOMContentLoaded', function () {
    // Alphabet only fields
    const alphaInputs = document.querySelectorAll('input[name="first_name"], input[name="last_name"], input[name="last_institute"], input[name="qualification"]');

    // Number only fields
    const numberInputs = document.querySelectorAll('input[name="phone"], input[name="cnic"]');

    // Marks field (numbers and slash allowed)
    const marksInput = document.querySelector('input[name="marks"]');

    // Allow only alphabets and spaces
    alphaInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^A-Za-z\s]/g, '');
        });
    });

    // Allow only numbers
    numberInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });

    // Allow numbers and slash for marks
    if (marksInput) {
        marksInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9\/]/g, '');
        });
    }
});
</script>


</body>
</html>
