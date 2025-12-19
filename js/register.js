$("#registerBtn").click(function (e) {
  e.preventDefault();

  var name = $("#name").val().trim();
  var email = $("#email").val().trim();
  var password = $("#password").val().trim();

  if (name === "" || email === "" || password === "") {
    alert("Please fill all details");
    return;
  }

  $.ajax({
    url: "php/register.php",
    type: "POST",
    data: {
      name: name,
      email: email,
      password: password,
    },
    success: function (response) {
      response = response.trim(); 
      console.log("SERVER RESPONSE:", response);

      if (response === "exist") {
        alert("Email already exists. Please login.");
      } else if (response === "success") {
        alert("Registration Successful!");
        window.location.href = "login.html";
      } else if (response === "empty") {
        alert("Please fill all details");
      } else {
        alert("Something went wrong!");
        console.log(response);
      }
    },
    error: function () {
      alert("Server error!");
    },
  });
});
