let registerMode = false;


// ========================================
// LOGIN / REGISTER TOGGLE
// ========================================

function toggleForm() {

    const title = document.getElementById("title");
    const nameBox = document.getElementById("nameBox");
    const confirmBox = document.getElementById("confirmBox");

    const btn = document.getElementById("btn");
    const switchText = document.getElementById("switch");

    const name = document.getElementById("name");
    const confirmPassword =
        document.getElementById("confirmPassword");


    registerMode = !registerMode;


    // ====================================
    // REGISTER
    // ====================================

    if (registerMode) {

        title.innerHTML = "Register";

        nameBox.style.display = "block";

        confirmBox.style.display = "block";


        name.required = true;

        confirmPassword.required = true;


        btn.innerHTML = "Register";

        btn.name = "register";


        switchText.innerHTML =
            "Already have an account? Login";


    }

    // ====================================
    // LOGIN
    // ====================================

    else {

        title.innerHTML = "Login";

        nameBox.style.display = "none";

        confirmBox.style.display = "none";


        name.required = false;

        confirmPassword.required = false;


        btn.innerHTML = "Login";

        btn.name = "login";


        switchText.innerHTML =
            "Create Account";
    }
}
