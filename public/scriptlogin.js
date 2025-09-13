// Decode JWT token
function decodeJwtResponse(token) {
  let base64Url = token.split(".")[1];
  let base64 = base64Url.replace(/-/g, "+").replace(/_/g, "/");
  let jsonPayload = decodeURIComponent(
    atob(base64)
      .split("")
      .map(function (c) {
        return "%" + ("00" + c.charCodeAt(0).toString(16)).slice(-2);
      })
      .join("")
  );
  return JSON.parse(jsonPayload);
}

// Google login callback
function handleCredentialResponse(response) {
  const data = decodeJwtResponse(response.credential);
  const email = data.email;
  const picture = data.picture;
  const name = data.name;

  // Show user info
  document.getElementById("userInfo").style.display = "inline-flex";
  document.getElementById("userPic").src = picture;
  document.getElementById("userName").textContent = name;
  document.getElementById("userEmail").textContent = email;

  // Hide Google button
  document.getElementById("googleBtn").style.display = "none";

  // Show spinner + redirect after 2 sec
  document.getElementById("loadingSpinner").style.display = "block";
  setTimeout(() => {
    window.location.href = "/maindashboard";
  }, 2000);
}

// Handle email/password login
document.getElementById("loginForm").addEventListener("submit", function (e) {
  e.preventDefault();
  const email = document.getElementById("email").value;
  const password = document.getElementById("password").value;

  if (email && password) {
    window.location.href = "/maindashboard";
  } else {
    alert("Please enter valid credentials!");
  }
});
