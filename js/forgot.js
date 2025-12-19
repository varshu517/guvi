function forgot(){
    let email = $("#email").val().trim();

    if(email === ""){
        $("#msg").text("Please enter email").css("color","red");
        return;
    }

    $.ajax({
        url: "php/forgot.php",
        type: "POST",
        data: { email: email },
        success: function(res){
            res = res.trim();

            if(res === "exists"){
                window.location.href = "resetpassword.html?email=" + email;
            }else{
                $("#msg").text("Email not registered").css("color","red");
            }
        }
    });
}
