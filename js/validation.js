function validateForm() {
    const name = document.getElementById("name").value;
    const address = document.getElementById("address").value;
    const contact = document.getElementById("contact").value;
    const dob = document.getElementById("dob").value;
    const gender = document.getElementById("gender").value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    const cpassword = document.getElementById("confirmPassword").value;
    const subject = document.getElementById("subject").value;
    const agree = document.getElementById("agree").checked;
    const nameError = document.getElementById("name-error");
    const addressError = document.getElementById("address-error");
    const contactError = document.getElementById("contact-error");
    const dobError = document.getElementById("dob-error");
    const genderError = document.getElementById("gender-error");
    const emailError = document.getElementById("email-error");
    const passwordError = document.getElementById("pass-error");
    const cpasswordError = document.getElementById("cpass-error");

    const currentDate = new Date();
    
    let isValid = true;

    if (name === "" || /\d/.test(name)) {
        nameError.innerHTML =
            "**Please enter your name properly.**";
        isValid = false;
    }

    if (address === "") {
        addressError.innerHTML =
            "**Please enter your address.**";
        isValid = false;
    }

    if (contact !== 10) {
        contactError.innerHTML =
            "**Please enter 10 digit contact.**";
        isValid = false;
    }
    if (dob >currentDate) {
        dobError.innerHTML =
            "**Please enter your date of birth.**";
        isValid = false;
    }

    const minAgeDate = new Date();
    minAgeDate.setFullYear(minAgeDate.getFullYear() - 18);
    if (dob > minAgeDate) {
        dobError.innerHTML =
            "**You must be 18 years old or above**";
        return false;
    }

    if (gender=== "") {
        addressError.innerHTML =
            "**Please choose your gender.**";
        isValid = false;
    }


    if (email === "" || !email.includes("@")) {
        emailError.innerHTML =
            "**Please enter a valid email address.**";
        isValid = false;
    }

    if (password === "" || password.length <= 8) {
        passwordError.innerHTML =
            "**Please enter a password with at least 8 characters.**";
        isValid = false;
    }

    if (password !== cpassword) {
        subjectError.innerHTML =
            "**Password doesn't match.**";
        isValid = false;
    }

    return isValid;
}
