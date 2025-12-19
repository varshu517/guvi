$(document).ready(function () {

    const token = localStorage.getItem("loginToken");

    if (!token) {
        window.location.href = "login.html";
        return;
    }

    // Load profile data
    $.ajax({
        url: "php/getProfile.php",
        type: "POST",
        data: { token: token },
        dataType: "json",
        success: function (response) {
            if(response.status === "success"){
                $("#name").val(response.name || "");
                $("#email").val(response.email || "");
                $("#age").val(response.age || "");
                $("#dob").val(response.dob || "");
                $("#contact").val(response.contact || "");
            } else {
                $("#message").text(response.message || "Failed to load profile").css("color", "red");
            }
        },
        error: function(xhr, status, error) {
            $("#message").text("Error loading profile. Please try again.").css("color", "red");
            console.error("Error:", error);
        }
    });

    // Update profile
    $("#updateBtn").click(function () {
        const name = $("#name").val().trim();
        const age = $("#age").val().trim();
        const dob = $("#dob").val().trim();
        const contact = $("#contact").val().trim();

        $.ajax({
            url: "php/updateProfile.php",
            type: "POST",
            data: {
                token: token,
                name: name,
                age: age,
                dob: dob,
                contact: contact
            },
            dataType: "json",
            success: function (response) {
                if(response.status === "success"){
                    $("#message").text("Profile updated successfully!").css("color", "green");
                } else {
                    $("#message").text(response.message || "Update failed").css("color", "red");
                }
            },
            error: function(xhr, status, error) {
                $("#message").text("Error updating profile. Please try again.").css("color", "red");
                console.error("Error:", error);
            }
        });
    });

    // Logout
    $("#logoutBtn").click(function () {
        $.ajax({
            url: "php/logout.php",
            type: "POST",
            data: { token: token },
            dataType: "json",
            success: function (response) {
                localStorage.removeItem("loginToken");
                window.location.href = "login.html";
            },
            error: function() {
                localStorage.removeItem("loginToken");
                window.location.href = "login.html";
            }
        });
    });

});
