<!DOCTYPE html>
<html>
<head>
  <title>Registration</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #000435;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .registration-container {
      background-color: #020307;
      padding: 20px;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(255, 255, 255, 255);
      width: 400px ;
      height: 80% auto;
    }

    .registration-container h2 {
      margin-bottom: 20px;
      text-align: center;
      color: white;
    }

    .registration-container input[type="text"], .registration-container input[type="email"],
    .registration-container input[type="password"], .registration-container input[type="date"] {
      width: 100%;
      padding: 10px;
      background-color: transparent;
      color: gray;
      font-size: 16px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }

    .registration-container select {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      background-color: transparent;
      color: gray;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }

    .registration-container .btn {
      width: 100%;
      font-size: 20px;
      margin-bottom: 15px;
      background-color: transparent;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 4px;
      box-shadow: 0 2px 5px rgba(255, 255, 255, 255);
      cursor: pointer;
    }

    .registration-container .btn:hover {
      background-color: gray;
    }

    .formerror {
      color: red;
      font-size: 12px;
    }
  </style>
</head>
<body>
  <div class="registration-container">
    <h2>Registration</h2>
    <form method="post" name="myForm" action="registerprocess.php" onsubmit="return validateForm()">
      <div class="formdesign" id="name">
        <input type="text" name="name"  placeholder="Name" >
        <b><span class="formerror"></span></b>
      </div>
      <div class="formdesign" id="address">
        <input type="text" name="address"  placeholder="Address" >
        <b><span class="formerror"></span></b>
      </div>
      <div class="formdesign" id="contact">
        <input type="text" name="contact"  placeholder="Contact" >
        <b><span class="formerror"></span></b>
      </div>
      <div class="formdesign" id="dob">
        <input type="date" name="dob" >
        <b><span class="formerror"></span></b>
      </div>
      <div class="formdesign" id="gender">
        <select name="gender" >
          <option value="#">Select Gender</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
        </select>
        <b><span class="formerror"></span></b>
      </div>
      <div class="formdesign" id="email">
        <input type="email" name="email"  placeholder="Email" >
        <b><span class="formerror"></span></b>
      </div>
      <div class="formdesign" id="pass">
        <input type="password" name="password"  placeholder="Password" >
        <b><span class="formerror"></span></b>
      </div>
      <div class="formdesign" id="cpass">
        <input type="password" name="confirmPassword"  placeholder="Confirm Password" >
        <b><span class="formerror"></span></b>
      </div>
      <input type="submit" class="btn" value="Signup" name="Submit">
    </form>
  </div>
</body>
<script>
function clearErrors(){

errors = document.getElementsByClassName('formerror');
for(let item of errors)
{
    item.innerHTML = "";
}


}
function seterror(id, error){
//sets error inside tag of id 
element = document.getElementById(id);
element.getElementsByClassName('formerror')[0].innerHTML = error;

}

function validateForm(){
var returnval = true;
clearErrors();

//perform validation and if validation fails, set the value of returnval to false
var name = document.forms['myForm']["name"].value;
if (name.length<5){
    seterror("name", "*Length of name is too short");
    returnval = false;
}

if (name.length == 0){
    seterror("name", "*Invalid Name");
    returnval = false;
}
var address = document.forms['myForm']["address"].value;
if (address.length == 0){
    seterror("address", "*Invalid Address");
    returnval = false;
}
var dob = document.forms['myForm']["dob"].value;
if (dob.length == 0){
    seterror("dob", "*Invalid DOB");
    returnval = false;
}
var email = document.forms['myForm']["email"].value;
if (email.length>30){
    seterror("email", "*Email length is too long");
    returnval = false;
}

if (email.length == 0){
    seterror("email", "*Invalid Email");
    returnval = false;
}


var phone = document.forms['myForm']["contact"].value;
if (phone.length != 10){
    seterror("contact", "*Phone number should be of 10 digits!");
    returnval = false;
}

var password = document.forms['myForm']["password"].value;
if (password.length < 8){
    seterror("pass", "*Password should be atleast 8 characters long!");
    returnval = false;
}

var cpassword = document.forms['myForm']["confirmPassword"].value;
if (cpassword != password){
    seterror("cpass", "*Password and Confirm password should match!");
    returnval = false;
}

return returnval;
}
</script>
</html>
