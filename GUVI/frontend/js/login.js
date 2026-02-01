$("#loginBtn").click(() => {
  $.ajax({
    url: "../backend/login.php",
    type: "POST",
    contentType: "application/json",
    data: JSON.stringify({
      email: $("#email").val(),
      password: $("#password").val()
    }),
    success: res => {
      localStorage.setItem("token", res.token);
      window.location = "profile.html";
    }
  });
});
