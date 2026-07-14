<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="css/style.css">
    <title>Responsive Regisration Form </title> 
</head>
<style>
    .btn
    {
        width: 150px;
        height: 30px;
        margin-top: 30px;
        margin-left: 350px;
        background-color: #4CAF50;
        font-weight: bold;
        color: white;
        border: none;
    }
</style>
<body>
    <div class="container">
        <header>Registration</header>

        <form action="Registration_save.php" method="POST">
            <div class="form first">
                <div class="details personal">
                    <span class="title">Personal Details</span>

                    <div class="fields">
                        <div class="input-field">
                            <label>Full Name</label>
                            <input type="text" name="fname" placeholder="Enter your name" required>
                        </div>

                        <div class="input-field">
                            <label>Mobile No</label>
                            <input type="number" name="mobile_no" placeholder="Enter Mobile Number" required>
                        </div>

                        <div class="input-field">
                            <label>Email</label>
                            <input type="text" name="email" placeholder="Enter your email" required>
                        </div>

                        <div class="input-field">
                            <label>Birth Date</label>
                            <input type="date" name="date_birth" placeholder="Enter Birth Day" required>
                        </div>

                        <div class="input-field">
                            <label>Gender</label>
                            <select name="gender" required>
                                <option disabled selected>Select gender</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Others</option>
                            </select>
                        </div>

                        <div class="input-field">
                            <label>Aadhar No</label>
                            <input type="text" name="aadhar_no" placeholder="Enter your Aadhar No" required>
                        </div>
                    </div>
                </div>

                <div class="details ID">
                   

                    <div class="fields">
                        <div class="input-field">
                            <label>PAN NO</label>
                            <input type="number" name="pan" placeholder="Enter PAN NO" required>
                        </div>

                        <div class="input-field">
                            <label>Address</label>
                            <input type="text" name="address" placeholder="Enter Address" required>
                        </div>

                        <div class="input-field">
                            <label>Qualification</label>
                            <input type="text" name="qualification" placeholder="Enter Qualification" required>
                        </div>

                        <div class="input-field">
                            <label>Salary</label>
                            <input type="number" name="salary" placeholder="Salary" required>
                        </div>

                        <div class="input-field">
                            <label>Account No</label>
                            <input type="number" name="account_no" placeholder="Enter your Account No" required>
                        </div>

                        <div class="input-field">
                            <label>Join Date</label>
                            <input type="date" name="join_date" placeholder="Enter Join Date" required>
                        </div>
                    </div>

                        <input type="submit" class="btn" name="btn" value="Registar">
                   
                </div> 
            </div>

           
        </form>
    </div>

    <script src="script.js"></script>
</body>
</html>