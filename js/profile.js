// Login केलेल्या user ची माहिती घेणे

let user = JSON.parse(localStorage.getItem("loginUser"));



// जर user login असेल

if(user){


    document.getElementById("username").innerText = user.name;


    document.getElementById("email").innerText = user.email;



}

else{


    alert("Please Login First");


    window.location.href="login.html";


}




// Logout Function

function logout(){


    localStorage.removeItem("isLoggedIn");

    localStorage.removeItem("loginUser");


    window.location.href="login.html";


}