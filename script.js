$(document).ready(function () {
    function clearErrors() {
        $(".error").text("");
    }

    $("#registrationForm").on("submit", function (e) {
        clearErrors();
        let valid = true;

        const firstName = $("#first_name").val().trim();
        const lastName = $("#last_name").val().trim();
        const email = $("#email").val().trim();
        const phone = $("#phone").val().trim();
        const dob = $("#dob").val();
        const course = $("#course").val();
        const gender = $("input[name='gender']:checked").val();
        const terms = $("#terms").is(":checked");

        if (!firstName) {
            $("#err_first_name").text("First name is required");
            valid = false;
        }

        if (!lastName) {
            $("#err_last_name").text("Last name is required");
            valid = false;
        }

        if (!email) {
            $("#err_email").text("Email is required");
            valid = false;
        } else {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                $("#err_email").text("Enter a valid email address");
                valid = false;
            }
        }

        if (!phone) {
            $("#err_phone").text("Phone number is required");
            valid = false;
        } else {
            const phonePattern = /^[0-9]{10}$/;
            if (!phonePattern.test(phone)) {
                $("#err_phone").text("Enter a 10-digit mobile number");
                valid = false;
            }
        }

        if (!dob) {
            $("#err_dob").text("Date of birth is required");
            valid = false;
        }

        if (!course) {
            $("#err_course").text("Please select a course");
            valid = false;
        }

        if (!gender) {
            $("#err_gender").text("Please select your gender");
            valid = false;
        }

        if (!terms) {
            $("#err_terms").text("You must agree to continue");
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
        }
    });
});
