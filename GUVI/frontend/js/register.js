$("#registerBtn").click(() => {
  $.ajax({
    url: "../backend/register.php",
    type: "POST",
    contentType: "application/json",
    data: JSON.stringify({
      name: $("#name").val(),
      email: $("#email").val(),
      password: $("#password").val()
    }),
    success: () => {
      window.location = "login.html";
    }
  });
});
