<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Details</title>
<style>
body{
    font-family: Arial, sans-serif;
    background-color: #e0e0e0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.container{
    background-color: gray;
    padding: 20px;
    box-shadow: 0 0 10px gray;
    border-radius: 10px;
    width: 55%;
}
table{
    border-collapse: collapse;
    width: 100%;
}
th,td{
    border:1px solid #ddd;
    padding:10px;
    text-align:left;
}
th{
    background-color: red;
    color:white;
}
h1{
    text-align:center;
    color:green;
}
img{
    display:block;
    margin:auto;
    border-radius:50%;
    width:120px;
    height:120px;
    margin-bottom:15px;
    border:3px solid royalblue;
}
</style>
</head>
<body>
<?php 
class Student{
    public $student_Name = "Ram";
    public $student_age = "22";
    public $student_Degree = "BE";
    public $student_Department = "Computer Science and Engineering";
    public $student_Email = "rx@gmail.com";
    public $student_City = "Bodi";
    public $student_Phone = "9867755776";
    public $student_Height = "170 cm";
    public $student_Weight = "65 kg";
    public $student_College = "NSCET College of Engineering";
}
$student_details = new Student();
?>
<div class="container">
    <h1>Student Details</h1>
    <table>
        <tr><th>Field</th><th>Information</th></tr>
        <tr><td>Name</td><td><?php echo $student_details->student_Name; ?></td></tr>
        <tr><td>Age</td><td><?php echo $student_details->student_age; ?></td></tr>
        <tr><td>Degree</td><td><?php echo $student_details->student_Degree; ?></td></tr>
        <tr><td>Department</td><td><?php echo $student_details->student_Department; ?></td></tr>
        <tr><td>Email</td><td><?php echo $student_details->student_Email; ?></td></tr>
        <tr><td>City</td><td><?php echo $student_details->student_City; ?></td></tr>
        <tr><td>Phone</td><td><?php echo $student_details->student_Phone; ?></td></tr>
        <tr><td>Height</td><td><?php echo $student_details->student_Height; ?></td></tr>
        <tr><td>Weight</td><td><?php echo $student_details->student_Weight; ?></td></tr>
        <tr><td>College</td><td><?php echo $student_details->student_College; ?></td></tr>
    </table>
</div>
</body>
</html>
