const token = localStorage.getItem("token");

$.ajax({
  url: "../backend/profile_get.php",
  headers: { Authorization: token },
  success: data => {
    $("#age").val(data.age);
    $("#dob").val(data.dob);
    $("#contact").val(data.contact);
  }
});
