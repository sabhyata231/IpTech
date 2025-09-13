
      // Decode JWT token to get user info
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

      // Callback after Google login
      function handleCredentialResponse(response) {
        const data = decodeJwtResponse(response.credential);
        const email = data.email;
        const picture = data.picture;
        const name = data.name;

        // Show profile info
        document.getElementById("userInfo").style.display = "inline-flex";
        document.getElementById("userPic").src = picture;
        document.getElementById("userEmail").textContent = email;

        // Optional: change button text
        let googleBtn = document.getElementById("googleBtn");
        googleBtn.innerHTML = `<div style="display:flex; align-items:center; gap:8px;">
    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" style="width:20px; height:20px;">
    Continue as ${name}
  </div>`;

        // ✅ Redirect to dashboard
        window.location.href = "/maindashboard";
      }

      // Handle email/password login
      document
        .getElementById("loginForm")
        .addEventListener("submit", function (e) {
          e.preventDefault(); // stop form refresh

          // You can add validation or API check here
          const email = document.getElementById("email").value;
          const password = document.getElementById("password").value;

          if (email && password) {
            // ✅ Redirect to dashboard
            window.location.href = "/maindashboard";
          } else {
            alert("Please enter valid credentials!");
          }
        });