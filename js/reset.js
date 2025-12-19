function reset(){
    let pass = $("#password").val();
    let confirm = $("#confirm").val();
    let email = new URLSearchParams(window.location.search).get("email");

    if(pass === "" || confirm === ""){
        $("#msg").text("All fields required").css("color","red");
        return;
    }

    if(pass !== confirm){
        $("#msg").text("Passwords do not match").css("color","red");
        return;
    }

    $.ajax({
        url: "php/reset.php",
        type: "POST",
        data: { email: email, password: pass },
        success: function(res){
            res = res.trim();
            if(res === "success"){
                alert("Password reset successful!");
                window.location.href = "login.html";
            }
        }
    });
}

