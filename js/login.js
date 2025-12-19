function login() {
    let email = $("#email").val().trim();
    let password = $("#password").val().trim();

    if(email === "" || password === ""){
        $("#msg").text("Please fill all fields").css("color","red");
        return;
    }

    $.ajax({
        url: "php/login.php",
        type: "POST",
        data: { email: email, password: password },
        dataType: "json",
        success: function(response) {
            if(response.status === "success"){
                localStorage.setItem("loginToken", response.token);
                window.location.href = "profile.html";
            }else{
                $("#msg").text(response.message || "Invalid email or password").css("color","red");
            }
        },
        error: function(xhr, status, error) {
            $("#msg").text("Server error. Please try again.").css("color","red");
            console.error("Error:", error);
        }
    });
}




