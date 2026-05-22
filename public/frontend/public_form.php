<!DOCTYPE html>
<html lang="fil">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DSWD AICS Online Intake Form</title>

<style>
:root{
    --navy:#003893;
    --gold:#c8a94a;
    --bg:#f4f6f9;
}

body{
    font-family:Segoe UI, sans-serif;
    background:var(--bg);
    margin:0;
    padding:20px;
}

.container{
    max-width:900px;
    margin:auto;
    background:#fff;
    border-radius:12px;
    box-shadow:0 4px 20px rgba(0,0,0,0.1);
    padding:30px;
}

h2{
    color:var(--navy);
    border-bottom:3px solid var(--gold);
    padding-bottom:10px;
}

fieldset{
    border:1px solid #ddd;
    border-radius:10px;
    padding:20px;
    margin-top:20px;
}

legend{
    font-weight:700;
    color:var(--navy);
}

label{
    font-size:13px;
    font-weight:600;
    margin-top:10px;
    display:block;
    color:#333;
}

input{
    width:100%;
    padding:10px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:6px;
    outline:none;
}

input:focus{
    border-color:var(--navy);
}

.row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px;
}

button{
    margin-top:20px;
    width:100%;
    padding:15px;
    background:var(--navy);
    color:white;
    font-weight:700;
    border:none;
    border-radius:8px;
    cursor:pointer;
}


.check-group {
    margin-top: 8px;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    background: #fafafa;
}

.check-group label {
    display: block;
    font-weight: normal;
    margin: 6px 0;
}


button:hover{
    background:#002a6d;
}

@media(max-width:768px){
    .row{grid-template-columns:1fr;}
}
</style>
</head>

<body>

<div class="container">

<h2>DSWD AICS Intake Form</h2>

<form action="submit_public_form.php" method="POST">

<!-- PERSONAL INFO -->
<fieldset>
<legend>Patient's Personal Information</legend>

<div class="row">
<div>
<label>First Name *</label>
<input type="text" name="fname" required>
</div>

<div>
<label>Last Name *</label>
<input type="text" name="lname" required>
</div>
</div>

<label>Middle Name</label>
<input type="text" name="mname">

<div class="row">
<div>
<label>Birthdate *</label>
<input type="date" id="dob" name="dob" required>
</div>

<div>
<label>Age</label>
<input type="text" id="age" name="age" readonly>
</div>
</div>

<div class="row">
<div>
<label>Sex *</label>
<input list="sexList" name="sex" required>
<datalist id="sexList">
<option value="Male">
<option value="Female">
</datalist>
</div>

<div>
<label>Civil Status *</label>
<input list="civilList" name="civil_status" required>
<datalist id="civilList">
<option value="Single">
<option value="Married">
<option value="Widowed">
</datalist>
</div>
</div>

</fieldset>

<!-- CONTACT -->
<fieldset>
<legend>Contact Information</legend>

<div class="row">
<div>
<label>Cellphone Number *</label>
<input type="text" name="cp_number" placeholder="09XXXXXXXXX" required>
</div>

<div>
<label>Email</label>
<input type="email" name="email">
</div>
</div>

<label>Complete Address *</label>
<input type="text" name="complete_address" required>

<label>Barangay *</label>
<input list="barangayList" name="barangay" required>

<datalist id="barangayList">
<option value="Batasan Hills">
<option value="Commonwealth">
<option value="Holy Spirit">
<option value="Payatas">
<option value="Bagong Silangan">
<option value="Fairview">
<option value="Novaliches Proper">
<option value="Tandang Sora">
<option value="Culiat">
<option value="Project 6">
<option value="Kamuning">
<option value="Diliman">
<option value="UP Village">
<option value="San Antonio">
<option value="Bagong Pag-asa">
</datalist>

</fieldset>

<!-- ASSISTANCE -->
<fieldset>
    <legend>Assistance Details</legend>

    <!-- CLIENT CATEGORY -->
    <label>Client Category / Sector</label>
    <input type="text" name="client_category" list="categoryList" required>
    <datalist id="categoryList">
        <option value="Family Heads and Other Needy Adult">
        <option value="Persons with Disabilities">
        <option value="Senior Citizens">
        <option value="Men/Women in Specially Difficult Circumstances">
    </datalist>

    <!-- CLIENT SUBCATEGORY -->
<label>Client Subcategory</label>

<div class="check-group">

    <label><input type="checkbox" name="client_subcategory[]" value="Individuals with Cancer"> Individuals with Cancer</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Dialysis Patients"> Dialysis Patients</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Chronic Illness / Geriatric Conditions"> Chronic Illness / Geriatric Conditions</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Tuberculosis Patients"> Tuberculosis Patients</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Rare Disease / Disability caused by Rare Disease"> Rare Disease / Disability caused by Rare Disease</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Physical Disability / Orthopedically Handicapped"> Physical Disability / Orthopedically Handicapped</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Visual Disability / Visually Impaired"> Visual Disability / Visually Impaired</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Hearing/Speech Impaired"> Hearing/Speech Impaired</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Psychosocial/Mental/Learning Disability"> Psychosocial/Mental/Learning Disability</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Intellectual Disability / Mentally Challenged"> Intellectual Disability / Mentally Challenged</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Non-apparent Speech and Language Impairment"> Non-apparent Speech and Language Impairment</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Victims of Disaster"> Victims of Disaster</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Internally Displaced Family"> Internally Displaced Family</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Person of Concerns - Asylum Seeker / Refugee / Stateless Persons"> Person of Concerns - Asylum Seeker / Refugee / Stateless Persons</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Physically-abused/maltreated/battered"> Physically-abused / maltreated / battered</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Victims of involuntary prostitution"> Victims of involuntary prostitution</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Recovering Person who used Drugs"> Recovering Person who used Drugs</label>

    <label><input type="checkbox" name="client_subcategory[]" value="Wounded in Action (WIA)"> Wounded in Action (WIA)</label>

    <!-- OTHERS -->
    <label>
        <input type="checkbox" id="subcat_other"> Others (specify)
    </label>

    <input type="text"
           name="client_subcategory_other"
           id="subcat_other_input"
           placeholder="Please specify..."
           style="display:none; margin-top:8px;">

</div>

    <!-- MEDICAL CAUSE (CHECKBOX) -->
    <label style="margin-top:15px;">Medical Cause</label>

    <div class="check-group">
        <label><input type="checkbox" name="medical_cause[]" value="Medical Checkup"> Medical Checkup</label>
        <label><input type="checkbox" name="medical_cause[]" value="Emergency Treatment"> Emergency Treatment</label>
        <label><input type="checkbox" name="medical_cause[]" value="Maternity Care"> Maternity Care</label>
        <label><input type="checkbox" name="medical_cause[]" value="Chemotherapy"> Chemotherapy</label>
        <label><input type="checkbox" name="medical_cause[]" value="Surgery"> Surgery</label>
        <label><input type="checkbox" name="medical_cause[]" value="Hospitalization"> Hospitalization</label>
        <label><input type="checkbox" name="medical_cause[]" value="Laboratory Tests"> Laboratory Tests</label>
        <label><input type="checkbox" name="medical_cause[]" value="Accident Injury"> Accident Injury</label>
        <label><input type="checkbox" name="medical_cause[]" value="Dialysis"> Dialysis</label>
        <label>
            <input type="checkbox" id="medical_other"> Others
        </label>

        <input type="text" name="medical_cause_other" id="medical_other_input"
               placeholder="Please specify..." style="display:none; margin-top:8px;">
    </div>


    <!-- TYPE OF ASSISTANCE (CHECKBOX) -->
    <label style="margin-top:15px;">Type of Assistance Requested</label>

    <div class="check-group">
        <label><input type="checkbox" name="assistance_type[]" value="Medical Assistance"> Medical Assistance</label>
        <label><input type="checkbox" name="assistance_type[]" value="Cash Guarantee"> Cash Guarantee</label>
        <label><input type="checkbox" name="assistance_type[]" value="Surgery Financial Support"> Surgery Financial Support</label>
        <label><input type="checkbox" name="assistance_type[]" value="Laboratory Assistance"> Laboratory Assistance</label>
        <label><input type="checkbox" name="assistance_type[]" value="Dialysis Assistance"> Dialysis Assistance</label>
        <label><input type="checkbox" name="assistance_type[]" value="Medicine Assistance"> Medicine Assistance</label>
        <label>
            <input type="checkbox" id="assist_other"> Others
        </label>

        <input type="text" name="assistance_type_other" id="assist_other_input"
               placeholder="Please specify..." style="display:none; margin-top:8px;">
    </div>

</fieldset>

<button type="submit">Submit Application</button>

</form>
</div>

<script>
// AUTO AGE CALCULATOR
document.getElementById("dob").addEventListener("change", function(){
    const birth = new Date(this.value);
    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();

    const m = today.getMonth() - birth.getMonth();
    if(m < 0 || (m === 0 && today.getDate() < birth.getDate())){
        age--;
    }

    document.getElementById("age").value = age;
});

// Medical "Others"
document.getElementById("medical_other").addEventListener("change", function () {
    document.getElementById("medical_other_input").style.display =
        this.checked ? "block" : "none";
});

// Assistance "Others"
document.getElementById("assist_other").addEventListener("change", function () {
    document.getElementById("assist_other_input").style.display =
        this.checked ? "block" : "none";
});

document.getElementById("subcat_other").addEventListener("change", function () {
    document.getElementById("subcat_other_input").style.display =
        this.checked ? "block" : "none";
});

</script>

</body>
</html>