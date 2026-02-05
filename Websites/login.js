document.addEventListener("DOMContentLoaded", () => {

    // password show and not show
    const eyeButton = document.querySelector(".eye-icon");
    let openOrClose = false;
    const password = document.getElementById("password");

    eyeButton.addEventListener('click', function() {
        if (!openOrClose) { // open
            openOrClose = true;
            password.type = 'text';
            eyeButton.classList.add("eye-open");
            eyeButton.classList.remove("eye-close");
        } else if (openOrClose) { // close
            openOrClose = false;
            password.type = 'password';
            eyeButton.classList.remove("eye-open");
            eyeButton.classList.add("eye-close");
        }
    })

    
});