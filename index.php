<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="GRCIcon.png" type="image/png">
    <link rel="stylesheet" href="styles.css">
    <title>Payroll Calculator</title>
</head>
<body>
    <div class="navigationbar">
        <div class="logo">
            <img src="Images/Navigationlogo.png" class="navlogo" alt="Logo">
            <h1>Payroll Calculator</h1>
        </div>
        <div class="pages">
            <a href="index.php" class="formpage active-tab" id="formTab">FORM</a>
            <a href="records.html" class="recordspage" id="recordsTab">RECORDS</a>
        </div>
    </div>

    <div class="form">
        <form class="payroll-form" id="payrollForm" autocomplete="off">
            <h2>Payroll Computation</h2>
            <div class="input-group">
                <label for="surname">Surname</label>
                <input type="text" id="surname" name="surname" placeholder="e.g. Dela Cruz" required>
                <span class="warning" id="surnameWarning"></span>
            </div>
            <div class="input-group">
                <label for="firstname">Firstname</label>
                <input type="text" id="firstname" name="firstname" placeholder="e.g. Juan" required>
                <span class="warning" id="firstnameWarning"></span>
            </div>
            <div class="input-group">
                <label for="middlename">Middlename</label>
                <input type="text" id="middlename" name="middlename" placeholder="e.g. Santos (optional)">
                <span class="warning" id="middlenameWarning"></span>
            </div>
            <div class="input-group">
                <label for="rate">Daily Rate (₱)</label>
                <input type="number" id="rate" name="rate" min="0" placeholder="e.g. 500.00" required>
            </div>
            <div class="input-group">
                <label for="daysWorked">Days Worked</label>
                <input type="number" id="daysWorked" name="daysWorked" min="0" placeholder="e.g. 22" required>
            </div>
            <button type="button" class="compute-btn" id="computeBtn">Compute Payroll</button>

            <div class="instructions">
                <p><b>Information</b></p>
                <ul>
                    <li>Gross Pay = Rate x Days Worked</li>
                    <li>SSS Deduction = 5% of Gross Pay</li>
                    <li>Pag-ibig Deduction = 3% of Gross Pay</li>
                    <li>Philhealth Deduction = 2% of Gross Pay</li>
                    <li>Tax Deduction = 5% of Gross Pay</li>
                    <li>Total Deduction = SSS + Pag-ibig + Philhealth + Tax</li>
                    <li>Net Pay = Gross Pay - Total Deduction</li>
                </ul>
            </div>
            <button type="button" class="computeAnother" onclick="window.location.href='records.html'">See Records</button>
        </form>

        <div id="resultSection" style="display:none; margin-top:20px;">
            <h3 style="text-align:center; color:maroon;">Computation Result</h3>
            <div style="max-width:600px; margin:0 auto; padding:15px; background:#f9f9f9; border-radius:8px;">
                <p><strong>Name:</strong> <span id="resultName"></span></p>
                <p><strong>Daily Rate:</strong> ₱<span id="resultRate"></span></p>
                <p><strong>Days Worked:</strong> <span id="resultDays"></span></p>
                <p><strong>Gross Pay:</strong> ₱<span id="resultGross"></span></p>
                <p><strong>Deductions:</strong></p>
                <ul style="list-style:none; padding-left:20px;">
                    <li>SSS (5%): ₱<span id="resultSSS"></span></li>
                    <li>Pag-ibig (3%): ₱<span id="resultPagibig"></span></li>
                    <li>PhilHealth (2%): ₱<span id="resultPhilhealth"></span></li>
                    <li>Tax (5%): ₱<span id="resultTax"></span></li>
                </ul>
                <p><strong>Total Deductions:</strong> ₱<span id="resultTotalDeduction"></span></p>
                <p style="font-size:1.2em;"><strong>Net Pay:</strong> ₱<span id="resultNet"></span></p>
            </div>
            <div style="text-align:center; margin-top:15px;">
                <button class="compute-btn" onclick="newComputation()">Compute Another</button>
                <button class="compute-btn" onclick="window.location.href='records.html'" style="margin-left:10px;">See Records</button>
            </div>
        </div>

        <!-- Clarification Modal -->
        <div id="clarificationModal" class="modal-bg" style="display:none;">
            <div class="modal-content">
                <p>I confirm that my information are correct.</p>
                <div style="display:flex; gap:10px; margin-top:15px;">
                    <button id="confirmBtn" class="compute-btn" style="flex:1;">Proceed</button>
                    <button id="backBtn" class="compute-btn" style="flex:1; background:#ccc; color:#222;">Back</button>
                </div>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
    <script>
        function isAlpha(str) {
            return /^[A-Za-z\s\-\.']+$/.test(str);
        }

        function validateNameInput(inputId, warningId, required = true) {
            const value = document.getElementById(inputId).value.trim();
            const warning = document.getElementById(warningId);
            if (!value && !required) {
                warning.textContent = "";
                return true;
            }
            if (!isAlpha(value)) {
                warning.textContent = "Invalid character";
                return false;
            } else {
                warning.textContent = "";
                return true;
            }
        }

        document.getElementById('surname').addEventListener('input', function() {
            validateNameInput('surname', 'surnameWarning');
        });
        document.getElementById('firstname').addEventListener('input', function() {
            validateNameInput('firstname', 'firstnameWarning');
        });
        document.getElementById('middlename').addEventListener('input', function() {
            validateNameInput('middlename', 'middlenameWarning', false);
        });

        document.getElementById('computeBtn').addEventListener('click', function() {
            // Validate name fields
            const validSurname = validateNameInput('surname', 'surnameWarning');
            const validFirstname = validateNameInput('firstname', 'firstnameWarning');
            const validMiddlename = validateNameInput('middlename', 'middlenameWarning', false);
            if (!validSurname || !validFirstname || !validMiddlename) {
                return;
            }
            // Validate other fields
            const rate = document.getElementById('rate').value;
            const days = document.getElementById('daysWorked').value;
            if (!rate || !days) {
                alert("Please fill in all fields.");
                return;
            }
            // Show clarification modal
            document.getElementById('clarificationModal').style.display = 'flex';
        });

        document.getElementById('backBtn').addEventListener('click', function() {
            document.getElementById('clarificationModal').style.display = 'none';
        });

        document.getElementById('confirmBtn').addEventListener('click', async function() {
            // Hide the confirmation modal first
            document.getElementById('clarificationModal').style.display = 'none';
            
            // Prepare values
            const surname = document.getElementById('surname').value.trim();
            const firstname = document.getElementById('firstname').value.trim();
            let middlename = document.getElementById('middlename').value.trim();
            let middleParam = "";
            if (middlename.length > 0) {
                middleParam = middlename[0].toUpperCase() + ".";
            }
            const rate = document.getElementById('rate').value;
            const days = document.getElementById('daysWorked').value;

            // Send to server to save record
            try {
                const resp = await fetch('record.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ surname, firstname, middlename: middleParam, rate, daysWorked: days })
                });
                const data = await resp.json();
                if (data.success) {
                    // Hide form, show results
                    document.querySelector('.payroll-form').style.display = 'none';
                    document.getElementById('resultSection').style.display = 'block';
                    
                    // Calculate values
                    const gross = rate * days;
                    const sss = gross * 0.05;
                    const pagibig = gross * 0.03;
                    const philhealth = gross * 0.02;
                    const tax = gross * 0.05;
                    const totalDeduction = sss + pagibig + philhealth + tax;
                    const net = gross - totalDeduction;

                    // Update result display
                    document.getElementById('resultName').textContent = `${surname}, ${firstname} ${middleParam}`;
                    document.getElementById('resultRate').textContent = Number(rate).toFixed(2);
                    document.getElementById('resultDays').textContent = days;
                    document.getElementById('resultGross').textContent = gross.toFixed(2);
                    document.getElementById('resultSSS').textContent = sss.toFixed(2);
                    document.getElementById('resultPagibig').textContent = pagibig.toFixed(2);
                    document.getElementById('resultPhilhealth').textContent = philhealth.toFixed(2);
                    document.getElementById('resultTax').textContent = tax.toFixed(2);
                    document.getElementById('resultTotalDeduction').textContent = totalDeduction.toFixed(2);
                    document.getElementById('resultNet').textContent = net.toFixed(2);
                } else {
                    alert('Failed to save record: ' + (data.message || 'unknown'));
                }
            } catch (err) {
                alert('Network or server error when saving record.');
                console.error(err);
            }
        });

        function newComputation() {
            document.querySelector('.payroll-form').style.display = 'block';
            document.getElementById('resultSection').style.display = 'none';
            document.getElementById('payrollForm').reset();
            document.getElementById('clarificationModal').style.display = 'none';
        }
    </script>
</body>
</html>