$(document).ready(function () {

    // Form Validation

    $("#registrationForm").submit(function (event) {

        let name = $("input[name='fullname']").val().trim();

        let email = $("input[name='email']").val().trim();

        let phone = $("input[name='phone']").val().trim();

        let address = $("textarea[name='address']").val().trim();

        let terms = $("#terms").is(":checked");

        // Name Validation

        if (name.length < 3) {
            alert("Please enter a valid full name.");
            event.preventDefault();
            return;
        }

        // Email Validation

        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            event.preventDefault();
            return;
        }

        // Mobile Number Validation

        let phonePattern = /^[0-9]{10}$/;

        if (!phonePattern.test(phone)) {
            alert("Please enter a valid 10-digit mobile number.");
            event.preventDefault();
            return;
        }

        // Address Validation

        if (address.length < 5) {
            alert("Please enter a valid address.");
            event.preventDefault();
            return;
        }

        // Terms Validation

        if (!terms) {
            alert("Please accept the terms and conditions.");
            event.preventDefault();
            return;
        }

        alert("Your application is being submitted!");

    });

});