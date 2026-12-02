function adminLogin(){


let email = document.getElementById("adminEmail").value;

let password = document.getElementById("adminPassword").value;



if(email === "admin@gmail.com" && password === "admin123"){


    alert("Admin Login Successful");


    window.location.href="admin-dashboard.html";


}

else{


    alert("Wrong Admin Email or Password");


}


}