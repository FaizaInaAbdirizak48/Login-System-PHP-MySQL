
// =====================================
// LOGIN AJAX + REMEMBER USERNAME COOKIE
// =====================================

// Read cookie
function getCookie(name) {

    const cookies = document.cookie.split("; ");

    for (let cookie of cookies) {

        const parts = cookie.split("=");

        if (parts[0] === name) {
            return decodeURIComponent(parts.slice(1).join("="));
        }
    }

    return "";
}

// Create cookie for 30 days
function setUsernameCookie(username) {

    document.cookie =
        "rememberedUsername=" +
        encodeURIComponent(username) +
        "; max-age=2592000; path=/Login_System; SameSite=Lax";
}

// Delete cookie
function deleteUsernameCookie() {

    document.cookie =
        "rememberedUsername=; max-age=0; path=/Login_System; SameSite=Lax";
}


// =====================================
// LOGIN FORM
// =====================================

const loginForm = document.getElementById("loginForm");

if (loginForm) {

    const usernameInput = document.getElementById("username");
    const rememberCheckbox = document.getElementById("rememberUsername");

    const savedUsername = getCookie("rememberedUsername");

    // Automatically fill remembered username
    if (savedUsername) {
        usernameInput.value = savedUsername;
        rememberCheckbox.checked = true;
    }

    loginForm.addEventListener("submit", async function(event) {

        event.preventDefault();

        const username = usernameInput.value.trim();
        const password = document.getElementById("password").value;

        const message = document.getElementById("message");
        const button = document.getElementById("loginButton");

        const formData = new FormData();

        formData.append("action", "login");
        formData.append("username", username);
        formData.append("password", password);

        try {

            button.disabled = true;
            button.textContent = "Logging in...";

            message.textContent = "";

            const response = await fetch("auth_action.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            message.textContent = result.message;

            if (result.success) {

                message.style.color = "green";

                // Save or remove username cookie
                if (rememberCheckbox.checked) {
                    setUsernameCookie(username);
                } else {
                    deleteUsernameCookie();
                }

                setTimeout(function() {
                    window.location.href = "dashboard.php";
                }, 1000);

            } else {

                message.style.color = "red";
            }

        } catch (error) {

            message.textContent = "Server error. Please try again.";
            message.style.color = "red";

            console.error(error);

        } finally {

            button.disabled = false;
            button.textContent = "Login";
        }

    });

}
