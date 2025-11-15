<!DOCTYPE html>
<html>
<head>
  <title>Registration</title>
  <style>
    body{
        padding:10px 50px
    }
    .formdesign{
        font-size: 20px;
    }
    .formdesign input,.formdesign select{
        width: 50% ;
        padding: 12px;
        border: 1px solid;
        border-radius: 4px;
        font-size: 15px;
    }
    .formerror {
      color: red;
      font-size: 12px;
    }
  </style>
</head>
<body>
    <form method="post" name="myForm" onsubmit="return validateform()">
      <div class="formdesign" id="name">
        <input type="text" name="name"  placeholder="Name"><b><span class="formerror"></span></b>
      </div>
      <div class="formdesign" id="address">
        <input type="text" name="address" placeholder="Address" >
        <b><span class="formerror" ></span></b>
      </div>
      <div class="formdesign" id="contact">
        <input type="text" name="contact" placeholder="Contact">
        <b><span class="formerror" ></span></b>
      </div>
      <div class="formdesign" id="dob">
        <input type="date" name="dob" >
        <b><span class="formerror" ></span></b>
      </div>
      <div class="formdesign" id="gender">
        <select name="gender" >
          <option value="#">Select Gender</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
        </select>
        <b><span class="formerror" ></span></b>
      </div>
      <div class="formdesign" id="email">
        <input type="email" name="email"  placeholder="Email" >
        <b><span class="formerror" ></span></b>
      </div>
      <div class="formdesign" id="pass">
        <input type="password" name="password"  placeholder="Password" >
        <b><span class="formerror" ></span></b>
      </div>
      <div class="formdesign" id="cpass">
        <input type="password" name="confirmPassword"placeholder="Confirm Password" >
        <b><span class="formerror" ></span></b>
      </div>
      <input type="submit" class="btn" value="Submit" name="Submit">
    </form>
</body>
<script>
    function seterror(id,error){
        element=document.getElementById(id);
        element.getElementsByClassName("formerror")[0].innerHTML=error;

    }

    function validateform(){
      var returnval = true;

      var name = document.forms['myForm']['name'].value;
      if (name.length < 5) {
        seterror('name', '*Name must be at least 5 characters long');
        returnval = false;
      }




        return returnval;
      }


    
</script>
</html>
