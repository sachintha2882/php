function validateRegisterForm(){

    let name = document.forms["registerForm"]["name"].value;
    let email = document.forms["registerForm"]["email"].value;
    let password = document.forms["registerForm"]["password"].value;

    if(name == ""){
        alert("Name is required");
        return false;
    }

    if(email == ""){
        alert("Email is required");
        return false;
    }

    if(password.length < 6){
        alert("Password must be at least 6 characters");
        return false;
    }

    return true;
}