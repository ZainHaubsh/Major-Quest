document.addEventListener("DOMContentLoaded", () => {
  const forgotPasswordLink = document.getElementById("forgot-password");
  const signUpLink = document.getElementById("sign-up");

  forgotPasswordLink.addEventListener("click", (e) => {
    e.preventDefault();
    alert("Password recovery not implemented yet!");
  });
});
document.addEventListener("DOMContentLoaded", () => {
  const signupForm = document.getElementById("signup-form");

  signupForm.addEventListener("submit", (e) => {
    e.preventDefault();

    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm-password").value;

    if (password !== confirmPassword) {
      alert("Passwords do not match! Please try again.");
      return;
    }

    alert("Sign-Up Successful!");
    // Add logic to handle form submission (e.g., save user details, redirect)
  });
});
