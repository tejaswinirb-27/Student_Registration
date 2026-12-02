
$(document).ready(function() {

    $("#myForm").submit(function(event) {

        let name = $("#name").val();
        let email = $("#email").val();

        if (name == "" || email == "") {

            alert("Please fill all required fields");

            event.preventDefault();

        } else {

            alert("Registration submitted successfully!");

        }

    });

});
