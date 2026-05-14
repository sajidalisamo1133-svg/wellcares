 let drawer = document.getElementById("authDrawer");
let overlay = document.getElementById("overlay");

document.getElementById("userIcon").onclick = () => {
  drawer.classList.add("active");
  overlay.classList.add("active");
};

document.getElementById("closeBtn").onclick = closeDrawer;
overlay.onclick = closeDrawer;

function closeDrawer(){
  drawer.classList.remove("active");
  overlay.classList.remove("active");
}

function showForm(type){
  let login = document.getElementById("login");
  let signup = document.getElementById("signup");
  let btns = document.querySelectorAll(".tabs button");

  btns.forEach(b => b.classList.remove("active"));

  if(type === "login"){
    login.classList.add("active");
    signup.classList.remove("active");
    btns[0].classList.add("active");
  } else {
    signup.classList.add("active");
    login.classList.remove("active");
    btns[1].classList.add("active");
  }
}